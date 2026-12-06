<?php
// Le Thu Phuong | 23070512 | Homework 10 | 2026-12-06
// Validate and insert a new contact using PDO.
require_once __DIR__ . '/common.php';
require_once __DIR__ . '/form.php';
$data = ['name'=>'','email'=>'','phone'=>'','group_name'=>'General','notes'=>''];
$errors = [];
try {
    $pdo = db();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verify_csrf();
        $data = contact_input();
        $errors = validate_contact($pdo, $data);
        if (!$errors) {
            try {
                $stmt = $pdo->prepare('INSERT INTO contacts (name,email,phone,group_name,notes) VALUES (:name,:email,:phone,:group_name,:notes)');
                $stmt->execute($data);
                flash('Contact added successfully!');
                redirect();
            } catch (PDOException $ex) {
                if (!is_duplicate($ex)) throw $ex;
                $errors['email'] = 'This email is already in your contacts.';
            }
        }
    }
} catch (PDOException $ex) { database_error($ex); }
render_contact_form($data, $errors);
