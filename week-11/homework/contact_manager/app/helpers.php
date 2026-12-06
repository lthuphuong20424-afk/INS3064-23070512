<?php
// Le Thu Phuong | 23070512 | Homework 11 | 2026-12-06
// Shared request, session and presentation helpers. No database queries.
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
    $_SESSION['contact_mvc_flash'] = ['message' => $message, 'type' => $type];
}
function csrf_token(): string {
    if (empty($_SESSION['contact_mvc_csrf'])) {
        $_SESSION['contact_mvc_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['contact_mvc_csrf'];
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
function initials(string $name): string {
    $words = preg_split('/\s+/u', trim($name), -1, PREG_SPLIT_NO_EMPTY) ?: ['?'];
    $first = preg_match('/^./u', $words[0], $m) ? $m[0] : '?';
    $last = count($words) > 1 && preg_match('/^./u', $words[count($words)-1], $m) ? $m[0] : '';
    return strtoupper($first . $last);
}
function group_class(string $group): string {
    return in_array($group, GROUPS, true) ? strtolower($group) : 'general';
}
function field_error(array $errors, string $key): void {
    if (isset($errors[$key])) echo '<small class="field-error" id="err-' . e($key) . '">' . e($errors[$key]) . '</small>';
}
function field_attrs(array $errors, string $key): string {
    return isset($errors[$key]) ? ' aria-invalid="true" aria-describedby="err-' . e($key) . '"' : '';
}
