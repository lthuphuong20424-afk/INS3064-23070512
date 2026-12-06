<?php
/*
 * Student: Le Thu Phuong
 * Student ID: 23070512
 * Assignment: Homework 09 - Robust Calculator
 * Date: 2026-12-06
 */
error_reporting(E_ALL);
ini_set('display_errors', '0');
date_default_timezone_set('Asia/Ho_Chi_Minh');
session_start();

class DivisionByZeroException extends Exception {}
class InvalidOperatorException extends Exception {}
class InvalidInputException extends Exception {}

// Escape submitted data before rendering it in HTML.
function e($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function field(string $name): string {
    $value = $_POST[$name] ?? '';
    return is_string($value) ? trim($value) : '';
}

function parseNumber(string $value): int|float {
    if ($value === '' || !is_numeric($value)) {
        throw new InvalidInputException('Enter a valid number in both number fields.');
    }
    $number = $value + 0;
    if (!is_finite((float) $number)) {
        throw new OverflowException('A number exceeds the supported numeric range. Try a smaller value.');
    }
    return $number;
}

function calculate(int|float $a, string $op, int|float $b): int|float {
    if (!in_array($op, ['+', '-', '*', '/', '%', '**'], true)) {
        throw new InvalidOperatorException('Choose a supported operator from the list.');
    }
    if (($op === '/' || $op === '%') && $b == 0) {
        throw new DivisionByZeroException('The second number must not be zero for division or modulo.');
    }
    if ($op === '**' && $a == 0 && $b < 0) {
        throw new DivisionByZeroException('Zero cannot be raised to a negative power.');
    }
    switch ($op) {
        case '+': $result = $a + $b; break;
        case '-': $result = $a - $b; break;
        case '*': $result = $a * $b; break;
        case '/': $result = $a / $b; break;
        // Use integer modulo for integers, floating remainder for decimals.
        case '%': $result = is_int($a) && is_int($b) ? $a % $b : fmod($a, $b); break;
        case '**': $result = $a ** $b; break;
    }
    // PHP promotes overflowing integer arithmetic to float. Reject that promotion
    // when an integer result was expected, as well as non-finite float results.
    $integerExpected = is_int($a) && is_int($b) &&
        (in_array($op, ['+', '-', '*'], true) || ($op === '**' && $b >= 0));
    if (!is_finite((float) $result) || ($integerExpected && !is_int($result))) {
        throw new OverflowException('The result is outside the supported numeric range. Try smaller numbers or exponents.');
    }
    return $result;
}

// Keep log entries on a single line, even for malformed submitted values.
function logField(string $value): string {
    $value = str_replace(['\\', '"'], ['\\\\', '\\"'], $value);
    return substr(preg_replace('/[\x00-\x1F\x7F]/', ' ', $value) ?? '', 0, 1000);
}

function logError(Throwable $error, string $expression): bool {
    $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    $line = '[' . date('Y-m-d H:i:s') . '] ' . get_class($error) . ': ' .
        logField($error->getMessage()) . ' | Input: "' . logField($expression) .
        '" | IP: ' . logField($ip) . PHP_EOL;
    // The accompanying .htaccess denies HTTP access to this file on Apache.
    // Fall back to the server error log if the application directory is not writable.
    if (@file_put_contents(__DIR__ . '/calculator_errors.log', $line, FILE_APPEND | LOCK_EX) === false) {
        error_log($line);
        return false;
    }
    return true;
}

function formatResult(int|float $result, string $op): string {
    if ($op === '/') {
        return number_format($result, 4, '.', '');
    }
    // The assignment specifies integer display for non-division operations.
    // Avoid converting exact PHP integers to floats and losing precision.
    return is_int($result) ? (string) $result : number_format($result, 0, '.', '');
}

if (!isset($_SESSION['hw09_calculator'])) {
    $_SESSION['hw09_calculator'] = [
        'history' => [], 'a' => '', 'b' => '', 'op' => '+', 'notice' => null
    ];
}
$state = &$_SESSION['hw09_calculator'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (field('action') === 'clear') {
        $state['history'] = [];
        $state['notice'] = ['type' => 'warning', 'title' => 'History cleared',
            'message' => 'All saved calculations in this session have been removed.'];
    } else {
        $state['a'] = field('a');
        $state['b'] = field('b');
        $state['op'] = field('op');
        $expression = $state['a'] . ' ' . $state['op'] . ' ' . $state['b'];
        $notice = null;
        try {
            $a = parseNumber($state['a']);
            $b = parseNumber($state['b']);
            $result = calculate($a, $state['op'], $b);
            $formatted = formatResult($result, $state['op']);
            $rounded = $state['op'] !== '/' && is_float($result) && floor($result) !== $result;
            $message = $rounded ? 'Non-division results are rounded to an integer for display, as required. Unrounded value: ' . (string) $result : 'Calculation saved to your session history.';
            array_unshift($state['history'], [
                'expression' => $expression, 'result' => $formatted, 'timestamp' => date('Y-m-d H:i:s')
            ]);
            $notice = ['type' => 'success', 'title' => 'Calculation complete', 'message' => $message,
                'expression' => $expression, 'result' => $formatted, 'rounded' => $rounded];
        } catch (InvalidInputException $ex) {
            $notice = ['type' => 'error', 'title' => 'Invalid input', 'message' => $ex->getMessage()];
        } catch (InvalidOperatorException $ex) {
            $notice = ['type' => 'error', 'title' => 'Unsupported operator', 'message' => $ex->getMessage()];
        } catch (DivisionByZeroException $ex) {
            $notice = ['type' => 'error', 'title' => 'Division by zero', 'message' => $ex->getMessage()];
        } catch (OverflowException $ex) {
            $notice = ['type' => 'error', 'title' => 'Numeric overflow', 'message' => $ex->getMessage()];
        } catch (Throwable $ex) {
            $notice = ['type' => 'error', 'title' => 'Unexpected error',
                'message' => 'Something went wrong. Check your inputs and try again.'];
        }
        // All caught exceptions share the same logging path.
        if (isset($ex) && !logError($ex, $expression)) {
            $notice['log_warning'] = 'The local log is unavailable. Check the folder write permissions.';
        }
        $state['notice'] = $notice;
    }
    // POST/Redirect/GET prevents duplicate calculations on browser refresh.
    header('Location: calculator.php', true, 303);
    exit;
}

$notice = $state['notice'];
$operators = ['+' => '+  Addition', '-' => '−  Subtraction', '*' => '×  Multiplication', '/' => '÷  Division', '%' => '%  Modulo', '**' => '**  Power'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Numeral — Robust Calculator</title>
<style>
:root{--ink:#182b36;--muted:#596d77;--paper:#f4f2ec;--line:#deded5;--white:#fffefa;--accent:#f6bc77;--green:#176448;--red:#9b3029;--yellow:#795411}
*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:15px/1.55 system-ui,-apple-system,"Segoe UI",sans-serif}button,input,select{font:inherit}button{cursor:pointer}a{color:inherit}header{border-bottom:1px solid var(--line)}.top{max-width:1220px;margin:auto;display:flex;align-items:center;justify-content:space-between;gap:15px;padding:19px 28px}.brand{display:flex;align-items:center;gap:11px;font-size:23px;font-weight:800;letter-spacing:-1.3px}.mark{display:grid;place-items:center;background:var(--ink);color:var(--accent);width:40px;height:40px;border-radius:12px;font-size:24px;line-height:1}.meta{font-size:12px;color:var(--muted);font-weight:650;letter-spacing:.05em}.wrap{max-width:1220px;margin:auto;padding:34px 28px 28px}.hero{display:flex;align-items:end;justify-content:space-between;gap:22px;margin-bottom:24px}.eyebrow{font-size:11px;font-weight:800;letter-spacing:.17em;text-transform:uppercase;color:#576c72;margin:0 0 7px}h1{font-family:Georgia,serif;font-weight:400;font-size:clamp(38px,5.5vw,64px);letter-spacing:-.055em;line-height:1.02;margin:0 0 10px}.hero p:not(.eyebrow){margin:0;color:var(--muted);max-width:610px}.hero-tag{display:flex;align-items:center;gap:9px;white-space:nowrap;font-size:12px;font-weight:700;border:1px solid var(--line);padding:10px 15px;border-radius:100px}.dot{width:8px;height:8px;border-radius:50%;background:#258263}.workspace{display:grid;grid-template-columns:1.12fr .88fr;gap:18px;align-items:stretch}.panel{background:var(--white);border:1px solid var(--line);border-radius:20px;padding:25px;min-width:0}.panel-head{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:22px}.panel-head h2{margin:0;font-size:20px;letter-spacing:-.035em}.step{font-size:11px;letter-spacing:.12em;color:var(--muted);font-weight:800}.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:15px}.field{min-width:0}.field.operator{grid-column:1/-1}.field label{display:block;font-size:12px;font-weight:750;margin-bottom:7px}.field input,.field select{width:100%;min-width:0;border:1px solid #ccd2ce;background:#f8f8f3;color:var(--ink);border-radius:11px;padding:13px 14px;font-size:16px;outline:none}.field input:focus,.field select:focus{border-color:#42776b;box-shadow:0 0 0 3px #bde0d4}.hint{font-size:12px;color:var(--muted);margin:13px 0 18px}.primary{width:100%;border:0;background:var(--ink);color:white;border-radius:11px;padding:14px 18px;font-weight:750;display:flex;justify-content:space-between;align-items:center}.primary:hover{background:#2e4654}.screen{background:var(--ink);color:#f8f7ee;border-color:var(--ink);position:relative;overflow:hidden;display:flex;flex-direction:column;justify-content:space-between;min-height:340px}.screen:before{content:"";position:absolute;inset:0;background:radial-gradient(ellipse at 95% 10%,#37545a,transparent 55%);pointer-events:none}.screen>*{position:relative}.screen .step,.screen .eyebrow{color:#b3c8c5}.screen .panel-head{margin-bottom:18px}.screen .panel-head h2{font-size:16px}.display{min-width:0;padding:14px 0 23px;overflow-wrap:anywhere}.expression{color:#c1d1d0;font:16px ui-monospace,Consolas,monospace;margin:0 0 10px}.value{font-family:Georgia,serif;font-size:clamp(31px,5vw,62px);line-height:1.12;letter-spacing:-.04em;margin:0;color:var(--accent);overflow-wrap:anywhere}.empty{font-size:clamp(26px,4vw,43px)}.screen-foot{border-top:1px solid #47616a;padding-top:14px;display:flex;justify-content:space-between;gap:12px;color:#c1d1d0;font-size:12px}.notice{border:1px solid;border-radius:12px;padding:12px 14px;margin-top:16px;overflow-wrap:anywhere}.notice strong{display:block;font-size:13px}.notice p{margin:4px 0 0;font-size:13px}.success{background:#e7f4eb;border-color:#b6d9c5;color:var(--green)}.error{background:#fcebe7;border-color:#ecc1b9;color:var(--red)}.warning{background:#fff3d6;border-color:#ead5a0;color:var(--yellow)}.log-warning{display:block;margin-top:6px}.history{margin-top:18px}.history .panel-head{margin-bottom:14px}.history-title{display:flex;align-items:center;gap:10px}.count{font-size:12px;font-weight:700;background:#eeeae0;padding:3px 9px;border-radius:100px}.secondary{border:1px solid #cdd3cd;background:transparent;color:var(--ink);border-radius:9px;padding:9px 13px;font-size:12px;font-weight:750}.secondary:hover{background:#eeeae0}.table-wrap{overflow-x:auto}table{border-collapse:collapse;width:100%;text-align:left;font-size:13px}th{font-size:11px;text-transform:uppercase;letter-spacing:.08em;color:var(--muted);padding:10px 8px;border-bottom:1px solid var(--line)}td{padding:12px 8px;border-bottom:1px solid #ecebe4;overflow-wrap:anywhere}td:first-child,td:nth-child(2){font-family:ui-monospace,Consolas,monospace}td:nth-child(2){color:var(--green);font-weight:750}td:last-child{white-space:nowrap;color:var(--muted)}.empty-row{text-align:center;color:var(--muted);padding:30px 10px;font-family:inherit!important}.footer{display:flex;justify-content:space-between;gap:12px;color:var(--muted);font-size:12px;padding:22px 0 0}.tagline{font-weight:650}.sr{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0)}button:focus-visible{outline:3px solid #739b87;outline-offset:3px}@media(max-width:780px){.workspace{grid-template-columns:1fr}.hero{align-items:start;flex-direction:column}.screen{min-height:260px}.top,.wrap{padding-left:18px;padding-right:18px}.panel{padding:19px}.meta{font-size:10px}.footer{flex-direction:column}.hero-tag{display:none}}@media(max-width:370px){.form-grid{grid-template-columns:1fr}.panel-head h2{font-size:18px}.secondary{padding:8px}.brand{font-size:20px}}
</style>
</head>
<body>
<header><div class="top"><div class="brand"><span class="mark" aria-hidden="true">∑</span> numeral.</div><div class="meta">INS3064 / LAB 09</div></div></header>
<main class="wrap">
<section class="hero"><div><p class="eyebrow">Exception handling / PHP</p><h1>Make every number count.</h1><p>A robust calculator with clear feedback, safe error handling and a record of every successful calculation.</p></div><div class="hero-tag"><span class="dot"></span> Session history active</div></section>
<section class="workspace" aria-label="Calculator workspace">
<div class="panel">
<div class="panel-head"><h2>New calculation</h2><span class="step">01 / INPUT</span></div>
<form method="post" action="calculator.php" novalidate>
<div class="form-grid">
<div class="field"><label for="a">First number</label><input id="a" name="a" type="text" inputmode="decimal" placeholder="e.g. 10" value="<?= e($state['a']) ?>" required></div>
<div class="field"><label for="b">Second number</label><input id="b" name="b" type="text" inputmode="decimal" placeholder="e.g. 3" value="<?= e($state['b']) ?>" required></div>
<div class="field operator"><label for="op">Arithmetic operator</label><select id="op" name="op" required>
<?php if (!array_key_exists($state['op'], $operators)): ?><option value="<?= e($state['op']) ?>" selected>Invalid operator: <?= e($state['op']) ?></option><?php endif; ?>
<?php foreach ($operators as $symbol => $label): ?><option value="<?= e($symbol) ?>" <?= $state['op'] === $symbol ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
</select></div></div>
<p class="hint">Six operators supported. Division uses four decimal places; other operations display whole numbers.</p>
<button class="primary" type="submit" name="action" value="calculate">Calculate <span aria-hidden="true">↗</span></button>
</form>
<?php if ($notice): ?>
<div class="notice <?= e($notice['type']) ?>" role="<?= $notice['type'] === 'error' ? 'alert' : 'status' ?>"><strong><?= e($notice['title']) ?></strong><p><?= e($notice['message']) ?></p><?php if (isset($notice['log_warning'])): ?><p class="log-warning"><?= e($notice['log_warning']) ?></p><?php endif; ?></div>
<?php endif; ?>
</div>
<div class="panel screen"><div class="panel-head"><h2>Result display</h2><span class="step">02 / OUTPUT</span></div>
<div class="display" aria-live="polite">
<?php if ($notice && $notice['type'] === 'success'): ?>
<p class="expression"><?= e($notice['expression']) ?> =</p><p class="value"><?= e($notice['result']) ?></p>
<?php else: ?><p class="expression"><?= $notice && $notice['type'] === 'error' ? 'Input needs attention' : 'Your result will appear here' ?></p><p class="value empty">—</p><?php endif; ?>
</div><div class="screen-foot"><span>PHP calculation engine</span><span>Validated server-side</span></div></div>
</section>
<section class="panel history"><div class="panel-head"><div class="history-title"><h2>Calculation history</h2><span class="count"><?= count($state['history']) ?></span></div><form method="post" action="calculator.php"><button class="secondary" type="submit" name="action" value="clear">Clear History</button></form></div>
<div class="table-wrap"><table><thead><tr><th scope="col">Expression</th><th scope="col">Result</th><th scope="col">Timestamp</th></tr></thead><tbody>
<?php if (!$state['history']): ?><tr><td class="empty-row" colspan="3">No calculations yet. Your successful results will appear here.</td></tr><?php endif; ?>
<?php foreach ($state['history'] as $record): ?><tr><td><?= e($record['expression']) ?></td><td><?= e($record['result']) ?></td><td><?= e($record['timestamp']) ?></td></tr><?php endforeach; ?>
</tbody></table></div></section>
<footer class="footer"><span class="tagline">Le Thu Phuong · 23070512</span><span>Homework 09 · Robust Calculator · INS3064</span></footer>
</main>
</body>
</html>
