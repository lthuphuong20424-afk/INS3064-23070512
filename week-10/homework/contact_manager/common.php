<?php
// Le Thu Phuong | 23070512 | Homework 10 | 2026-12-06
// Shared session, validation, database helpers and page layout.
session_start();
require_once __DIR__ . '/config.php';
const GROUPS = ['Family', 'Friends', 'Work', 'Other', 'General'];

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function text_input(array $source, string $key, string $default = ''): string {
    return isset($source[$key]) && is_string($source[$key]) ? trim($source[$key]) : $default;
}
function length_of(string $value): int {
    $count = preg_match_all('/./us', $value);
    return $count === false ? PHP_INT_MAX : $count;
}
function redirect(string $target = 'index.php'): void {
    header('Location: ' . $target, true, 303);
    exit;
}
function flash(string $message, string $type = 'success'): void {
    $_SESSION['contact_flash'] = ['message' => $message, 'type' => $type];
}
function csrf_token(): string {
    if (empty($_SESSION['contact_csrf'])) {
        $_SESSION['contact_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['contact_csrf'];
}
function csrf_field(): void {
    echo '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}
function verify_csrf(): void {
    if (!hash_equals(csrf_token(), text_input($_POST, 'csrf'))) {
        flash('Your form expired. Please try again.', 'error');
        redirect();
    }
}
function contact_id(): ?int {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return is_int($id) ? $id : null;
}
function find_contact(PDO $pdo, ?int $id): ?array {
    if ($id === null) return null;
    $stmt = $pdo->prepare('SELECT id, name, email, phone, group_name, notes, created_at, updated_at FROM contacts WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();
    return $row === false ? null : $row;
}
function contact_input(): array {
    return ['name' => text_input($_POST, 'name'), 'email' => text_input($_POST, 'email'),
        'phone' => text_input($_POST, 'phone'), 'group_name' => text_input($_POST, 'group_name'),
        'notes' => text_input($_POST, 'notes')];
}
function validate_contact(PDO $pdo, array $data, ?int $id = null): array {
    $errors = [];
    if ($data['name'] === '' || length_of($data['name']) > 100) $errors['name'] = 'Enter a name of 1–100 characters.';
    if (length_of($data['email']) > 150 || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address (up to 150 characters).';
    } else {
        $sql = 'SELECT id FROM contacts WHERE email = :email';
        $params = ['email' => $data['email']];
        if ($id !== null) { $sql .= ' AND id <> :id'; $params['id'] = $id; }
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        if ($stmt->fetch()) $errors['email'] = 'This email is already in your contacts.';
    }
    if (length_of($data['phone']) > 20 || ($data['phone'] !== '' && !preg_match('/^[0-9+().\-\s]+$/D', $data['phone']))) {
        $errors['phone'] = 'Use up to 20 characters: digits, spaces, +, -, parentheses or dots.';
    }
    if (!in_array($data['group_name'], GROUPS, true)) $errors['group_name'] = 'Choose a valid group.';
    if (length_of($data['notes']) > 2000) $errors['notes'] = 'Notes must contain at most 2,000 characters.';
    return $errors;
}
function is_duplicate(PDOException $ex): bool {
    return (int)($ex->errorInfo[1] ?? 0) === 1062;
}
function initials(string $name): string {
    $words = preg_split('/\s+/u', trim($name), -1, PREG_SPLIT_NO_EMPTY) ?: ['?'];
    $first = preg_match('/^./u', $words[0], $m) ? $m[0] : '?';
    $last = count($words) > 1 && preg_match('/^./u', $words[count($words)-1], $m) ? $m[0] : '';
    return strtoupper($first . $last);
}
function group_class(string $group): string {
    return in_array($group, GROUPS, true) ? strtolower($group) : 'general';
}
function page_start(string $title, string $active = 'list'): void {
    $message = $_SESSION['contact_flash'] ?? null;
    unset($_SESSION['contact_flash']);
    ?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($title) ?> | Circle</title><link rel="stylesheet" href="style.css"></head>
<body><div class="shell"><aside class="sidebar"><a class="brand" href="index.php"><span class="brand-icon">◎</span><span>circle<span class="brand-dot">.</span><small>CONTACT MANAGER</small></span></a>
<div class="nav-label">WORKSPACE</div><nav aria-label="Main navigation"><a class="nav-link <?= $active === 'list' ? 'active' : '' ?>" href="index.php"><span>▤</span> All contacts</a><a class="nav-link <?= $active === 'add' ? 'active' : '' ?>" href="add.php"><span>＋</span> Add contact</a></nav>
<div class="side-note"><span class="side-tag">INS3064 / 10</span><p>Good connections<br>start here.</p><small>A little space for the people who matter.</small></div><div class="profile"><span class="profile-avatar">LP</span><div><strong>Le Thu Phuong</strong><small>23070512 · Student</small></div></div></aside>
<main class="main"><header class="topbar"><span>Workspace <b>/</b> <?= e($title) ?></span><span class="local"><i></i> Local workspace</span></header>
<?php if (is_array($message)): ?><div role="status" class="flash <?= e(in_array($message['type'], ['success','error','warning'], true) ? $message['type'] : 'warning') ?>"><?= e($message['message']) ?></div><?php endif; ?>
<?php }
function page_end(): void { ?>
<footer class="footer"><span>Circle. — a personal contact workspace</span><span>INS3064 · Homework 10</span></footer></main></div></body></html>
<?php }
function not_found(): void {
    http_response_code(404);
    page_start('Contact not found');
    echo '<section class="panel empty"><div class="empty-icon">?</div><h1>Contact not found</h1><p>This contact may have been deleted or the ID is invalid.</p><a class="btn primary" href="index.php">Back to contacts</a></section>';
    page_end(); exit;
}
function database_error(PDOException $ex): void {
    error_log('Contact Manager database error: ' . $ex->getMessage());
    http_response_code(503);
    page_start('Database unavailable');
    echo '<section class="panel empty"><h1>Unable to access contacts</h1><p>Start MySQL in XAMPP, import setup.sql, and check config.php.</p><a class="btn primary" href="index.php">Try again</a></section>';
    page_end(); exit;
}
function field_error(array $errors, string $key): void {
    if (isset($errors[$key])) echo '<small class="field-error" id="err-' . e($key) . '">' . e($errors[$key]) . '</small>';
}
function field_attrs(array $errors, string $key): string {
    return isset($errors[$key]) ? ' aria-invalid="true" aria-describedby="err-' . e($key) . '"' : '';
}
