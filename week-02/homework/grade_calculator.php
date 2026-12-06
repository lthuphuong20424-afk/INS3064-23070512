<?php
// Homework 02 - Grade Calculator | Le Thu Phuong - 23070512
// Sample grading rules: 0-100, equal subject weights, passing score 60.
$subjects = ['Web Development', 'Database', 'Programming'];
$students = [
    ['id'=>'ST01', 'name'=>'Le Thu Phuong', 'scores'=>[92, 88, 90]],
    ['id'=>'ST02', 'name'=>'Sample Student 02', 'scores'=>[85, 82, 88]],
    ['id'=>'ST03', 'name'=>'Sample Student 03', 'scores'=>[76, 72, 80]],
    ['id'=>'ST04', 'name'=>'Sample Student 04', 'scores'=>[65, 68, 62]],
    ['id'=>'ST05', 'name'=>'Sample Student 05', 'scores'=>[48, 55, 52]]
];
function averageScore($scores) {
    return array_sum($scores) / count($scores);
}
function letterGrade($score) {
    if ($score >= 90) return 'A';
    elseif ($score >= 80) return 'B';
    elseif ($score >= 70) return 'C';
    elseif ($score >= 60) return 'D';
    else return 'F';
}
function escape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
$errors = [];
$input = [];
foreach ($students as $i => $student) {
    foreach ($student['scores'] as $j => $score) $input[$i][$j] = (string)$score;
}
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    // Validate every score before calculating results.
    foreach ($students as $i => $student) {
        foreach ($subjects as $j => $subject) {
            $raw = $_POST['scores'][$i][$j] ?? '';
            $value = is_scalar($raw) ? trim((string)$raw) : '';
            $input[$i][$j] = $value;
            if ($value === '' || !is_numeric($value) || !is_finite((float)$value) || (float)$value < 0 || (float)$value > 100) {
                $errors[] = $student['id'] . ' / ' . $subject . ': enter a number from 0 to 100.';
            } else {
                $students[$i]['scores'][$j] = (float)$value;
            }
        }
    }
}
$distribution = ['A'=>0,'B'=>0,'C'=>0,'D'=>0,'F'=>0];
$averages = [];
$passed = 0;
$classAverage = $highest = $lowest = $passRate = 0;
if (!$errors) {
    foreach ($students as $i => $student) {
        $avg = averageScore($student['scores']);
        $grade = letterGrade($avg);
        $students[$i]['average'] = $avg;
        $students[$i]['grade'] = $grade;
        $averages[] = $avg;
        $distribution[$grade]++;
        if ($avg >= 60) $passed++;
    }
    $classAverage = averageScore($averages);
    $highest = max($averages);
    $lowest = min($averages);
    $passRate = $passed / count($students) * 100;
}
$calculated = !$errors && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GradeLab | Student Performance</title>
<style>
*{box-sizing:border-box} :root{--ink:#152522;--muted:#64736e;--green:#164b3a;--lime:#d9f29f;--paper:#f3f4ef;--line:#e3e7df;--white:#fff} body{margin:0;background:var(--paper);font-family:Arial,Helvetica,sans-serif;color:var(--ink);font-size:14px} a{color:inherit;text-decoration:none} .layout{display:grid;grid-template-columns:225px minmax(0,1fr);min-height:100vh}.sidebar{background:#142d26;color:#e9f0e9;padding:34px 24px;display:flex;flex-direction:column;gap:36px}.brand{display:flex;align-items:center;gap:12px;font-size:22px;font-weight:800;letter-spacing:-1px}.brand-mark{display:grid;place-items:center;width:38px;height:38px;border-radius:12px;background:var(--lime);color:var(--green);font-size:25px}.side-label{font-size:10px;letter-spacing:2px;color:#9fb4a9;margin:0 0 12px}.nav{display:grid;gap:8px}.nav a{padding:13px 12px;border-radius:9px;color:#b6cbc0;font-size:13px}.nav a.active{background:#2b4a3e;color:#fff;font-weight:bold}.nav a:hover{background:#36594b}.side-bottom{margin-top:auto;border-top:1px solid #385248;padding-top:22px;font-size:12px;color:#b6cbc0;line-height:1.8}.side-bottom strong{color:white}.main{padding:30px 36px 24px;max-width:1560px;width:100%;margin:auto}.top{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:26px}.crumb{font-size:12px;color:var(--muted)}.pill{display:inline-flex;align-items:center;gap:7px;border:1px solid var(--line);background:white;border-radius:40px;padding:9px 13px;font-size:11px;font-weight:bold}.dot{width:8px;height:8px;background:#45926a;border-radius:50%}.hero{background:var(--green);color:white;border-radius:22px;padding:29px 32px;display:flex;justify-content:space-between;align-items:center;gap:20px;overflow:hidden;position:relative}.hero:after{content:'';position:absolute;width:280px;height:280px;border:1px solid #ffffff25;border-radius:50%;right:-80px;top:-120px;box-shadow:0 0 0 32px #ffffff0b,0 0 0 64px #ffffff0b;pointer-events:none}.eyebrow{font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#c7dfac;font-weight:700}.hero h1{font-size:clamp(30px,4vw,48px);letter-spacing:-2px;margin:9px 0;font-weight:750;line-height:1.05}.hero p{color:#d6e8dd;margin:0;line-height:1.6}.hero-stat{position:relative;z-index:1;min-width:130px;text-align:right}.hero-stat b{display:block;color:var(--lime);font-size:44px;letter-spacing:-2px}.hero-stat span{font-size:12px;color:#d6e8dd}.metrics{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin:18px 0}.metric,.panel{background:white;border:1px solid var(--line);border-radius:16px}.metric{padding:18px 20px}.metric label{color:var(--muted);font-size:12px}.metric b{display:block;font-size:29px;letter-spacing:-1px;margin:10px 0 4px}.metric small{color:var(--muted);font-size:11px}.section-grid{display:grid;grid-template-columns:minmax(0,2.3fr) minmax(220px,1fr);gap:16px;align-items:start}.panel{padding:20px;min-width:0}.heading{display:flex;justify-content:space-between;gap:10px;align-items:center;margin-bottom:14px}.heading h2{font-size:19px;letter-spacing:-.5px;margin:0 0 4px}.heading p{font-size:12px;color:var(--muted);margin:0}.table-wrap{overflow-x:auto}table{border-collapse:collapse;width:100%;min-width:565px;text-align:left}th{font-size:10px;text-transform:uppercase;letter-spacing:.6px;color:var(--muted);padding:12px 7px;background:#f7f8f5}td{padding:13px 7px;border-bottom:1px solid #edf0eb;vertical-align:middle}td:first-child{min-width:142px}.student{font-size:12px;font-weight:bold;display:block}.id{font-size:10px;color:var(--muted);margin-top:4px;display:block}input{width:54px;padding:9px 5px;border:1px solid #dce3db;border-radius:7px;text-align:center;font:inherit;color:var(--ink);background:#fbfcfa}input:focus{outline:2px solid #7cae8d;outline-offset:1px}.avg{font-weight:bold;font-variant-numeric:tabular-nums}.grade{display:inline-flex;align-items:center;justify-content:center;border-radius:7px;width:27px;height:27px;font-size:12px;font-weight:bold;background:#edf0f3}.grade-A,.grade-B{background:#e4f2d7;color:#285b30}.grade-C,.grade-D{background:#fff0cf;color:#865b11}.grade-F{background:#fbe4e1;color:#a23e34}.status{font-size:11px;font-weight:700;color:#287345}.fail{color:#a23e34}.actions{display:flex;justify-content:flex-end;align-items:center;gap:10px;margin-top:16px;flex-wrap:wrap}.button{border:0;border-radius:9px;background:var(--green);color:white;font-weight:bold;padding:12px 18px;font:inherit;cursor:pointer}.button:hover{background:#22664f}.reset{font-size:12px;color:var(--muted);padding:10px}.distribution{display:grid;gap:15px;margin:22px 0}.bar-row{display:grid;grid-template-columns:17px 1fr 20px;gap:9px;align-items:center;font-size:12px}.track{height:10px;background:#eef1eb;border-radius:20px;overflow:hidden}.fill{height:100%;border-radius:20px;background:#4b8b67}.bar-row:last-child .fill{background:#d9877d}.rules{border-top:1px solid var(--line);padding-top:16px}.rules h3{font-size:12px;margin:0 0 10px}.rule{display:flex;justify-content:space-between;padding:6px 0;font-size:12px;color:var(--muted)}.note{font-size:11px;line-height:1.6;color:var(--muted);margin:13px 0 0}.alert{padding:12px 16px;margin:0 0 16px;border-radius:10px;background:#fce6e2;color:#9a342b;font-size:13px}.alert ul{margin:6px 0 0;padding-left:19px}.success{background:#e3f1da;color:#285b30}.footer{margin-top:20px;color:var(--muted);font-size:11px;display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap}@media(max-width:1200px){.section-grid{grid-template-columns:1fr}.sidebar{width:auto}.main{padding:24px}.distribution{grid-template-columns:1fr 1fr;column-gap:25px}}@media(max-width:760px){.layout{display:block}.sidebar{padding:15px 18px;flex-direction:row;align-items:center;justify-content:space-between;gap:8px}.sidebar .nav,.sidebar .side-label,.side-bottom{display:none}.main{padding:16px}.top{margin-bottom:16px}.hero{padding:23px 18px}.hero-stat{min-width:75px}.hero-stat b{font-size:32px}.metrics{grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}.metric{padding:14px}.metric b{font-size:24px}.panel{padding:15px}.distribution{grid-template-columns:1fr}.pill{padding:7px 9px}.hero h1{letter-spacing:-1px}.hero p{font-size:12px}}
</style>
</head>
<body><div class="layout">
<aside class="sidebar"><div class="brand"><div class="brand-mark">G.</div> GradeLab</div><div><p class="side-label">WORKSPACE</p><nav class="nav"><a class="active" href="#overview">01 &nbsp; Overview</a><a href="#students">02 &nbsp; Student scores</a><a href="#distribution">03 &nbsp; Grade distribution</a></nav></div><div class="side-bottom"><strong>Le Thu Phuong</strong><br>Student ID · 23070512<br>INS3064 / Homework 02</div></aside>
<main class="main" id="overview"><div class="top"><span class="crumb">Academics / Week 02 / Grade calculator</span><span class="pill"><span class="dot"></span> PHP workspace</span></div>
<section class="hero"><div><div class="eyebrow">Academic performance · 02</div><h1>Every score tells a story.</h1><p>Calculate grades, review student performance and explore the class results.</p></div><div class="hero-stat"><b><?= $errors ? '—' : number_format($classAverage,1) ?></b><span>Class average / 100</span></div></section>
<section class="metrics" aria-label="Class statistics"><div class="metric"><label>Total students</label><b><?= count($students) ?></b><small>Sample classroom</small></div><div class="metric"><label>Highest average</label><b><?= $errors ? '—' : number_format($highest,2) ?></b><small>Out of 100</small></div><div class="metric"><label>Lowest average</label><b><?= $errors ? '—' : number_format($lowest,2) ?></b><small>Out of 100</small></div><div class="metric"><label>Pass rate</label><b><?= $errors ? '—' : number_format($passRate,0).'%' ?></b><small><?= $errors ? 'Correct invalid scores' : $passed.' of '.count($students).' students' ?></small></div></section>
<?php if ($errors): ?><div class="alert" role="alert"><strong>Please correct the following scores.</strong><ul><?php foreach($errors as $error): ?><li><?= escape($error) ?></li><?php endforeach; ?></ul>Results are hidden until all scores are valid.</div><?php elseif ($calculated): ?><div class="alert success" role="status">Scores calculated successfully.</div><?php endif; ?>
<div class="section-grid"><section class="panel" id="students"><div class="heading"><div><h2>Student scores</h2><p>Edit any score, then calculate the results.</p></div><span class="pill">0–100 scale</span></div>
<form method="post" action="grade_calculator.php#students"><div class="table-wrap"><table><thead><tr><th>Student</th><?php foreach($subjects as $subject): ?><th><?= escape($subject) ?></th><?php endforeach; ?><th>Avg.</th><th>Grade</th><th>Status</th></tr></thead><tbody>
<?php foreach($students as $i=>$student): ?><tr><td><span class="student"><?= escape($student['name']) ?></span><span class="id"><?= escape($student['id']) ?></span></td><?php foreach($subjects as $j=>$subject): ?><td><input type="number" name="scores[<?= $i ?>][<?= $j ?>]" min="0" max="100" step="any" required aria-label="<?= escape($student['name'].' '.$subject) ?>" value="<?= escape($input[$i][$j]) ?>"></td><?php endforeach; ?>
<?php if (!$errors): ?><td class="avg"><?= number_format($student['average'],2) ?></td><td><span class="grade grade-<?= $student['grade'] ?>"><?= $student['grade'] ?></span></td><td class="status <?= $student['grade']==='F'?'fail':'' ?>"><?= $student['grade']==='F'?'Fail':'Pass' ?></td><?php else: ?><td>—</td><td>—</td><td>—</td><?php endif; ?></tr><?php endforeach; ?>
</tbody></table></div><div class="actions"><a class="reset" href="grade_calculator.php">Reset sample data</a><button class="button" type="submit">Calculate results &rarr;</button></div></form><p class="note">Sample data only. All subjects have equal weight. Results are calculated from unrounded averages; displayed values are rounded.</p></section>
<section class="panel" id="distribution"><div class="heading"><div><h2>Grade distribution</h2><p>Students by letter grade</p></div></div><div class="distribution"><?php foreach($distribution as $grade=>$number): ?><div class="bar-row"><strong><?= $grade ?></strong><div class="track"><div class="fill" style="width:<?= $errors ? 0 : $number/count($students)*100 ?>%"></div></div><span><?= $errors?'—':$number ?></span></div><?php endforeach; ?></div><div class="rules"><h3>Sample grading scale</h3><?php foreach(['A'=>'90–100','B'=>'80–<90','C'=>'70–<80','D'=>'60–<70','F'=>'0–<60'] as $grade=>$range): ?><div class="rule"><strong><?= $grade ?></strong><span><?= escape($range) ?></span></div><?php endforeach; ?><p class="note">Passing threshold: 60. Verify these sample rules against the official assignment.</p></div></section></div>
<footer class="footer"><span>GradeLab · INS3064 · Homework 02</span><span>PHP arrays, loops, conditions & functions</span></footer></main></div></body></html>
