<?php
// Le Thu Phuong | 23070512 | Homework 10 | 2026-12-06
// Load a contact, validate changes and save them using PDO.
require_once __DIR__ . '/common.php';
require_once __DIR__ . '/form.php';
$id = contact_id();
$errors = [];
try {
    $pdo = db();
    $contact = find_contact($pdo, $id);
    if (!$contact) not_found();
    $data = [];
    foreach (['name','email','phone','group_name','notes'] as $key) $data[$key] = (string)($contact[$key] ?? '');
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verify_csrf();
        $data = contact_input();
        $errors = validate_contact($pdo, $data, $id);
        if (!$errors) {
            try {
                $stmt = $pdo->prepare('UPDATE contacts SET name=:name,email=:email,phone=:phone,group_name=:group_name,notes=:notes WHERE id=:id');
                $stmt->execute($data + ['id'=>$id]);
                // Zero affected rows can also mean unchanged values.
                if ($stmt->rowCount() === 0 && !find_contact($pdo, $id)) not_found();
                flash('Contact updated successfully!');
                redirect();
            } catch (PDOException $ex) {
                if (!is_duplicate($ex)) throw $ex;
                $errors['email'] = 'This email is already in your contacts.';
            }
        }
    }
} catch (PDOException $ex) { database_error($ex); }
render_contact_form($data, $errors, true, $id);
