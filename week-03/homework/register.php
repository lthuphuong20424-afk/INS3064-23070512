<?php
session_start();

// Read text fields safely and escape values only when rendering HTML.
function field($name) {
    return isset($_POST[$name]) && is_string($_POST[$name]) ? trim($_POST[$name]) : '';
}
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function errorText($errors, $name) {
    if (isset($errors[$name])) {
        echo '<span class="error" id="error-' . e($name) . '">' . e($errors[$name]) . '</span>';
    }
}

$previous = $_SESSION['homework03'] ?? [];
$values = [
    'name' => $previous['name'] ?? '',
    'email' => $previous['email'] ?? '',
    'age' => $previous['age'] ?? '',
    'gender' => $previous['gender'] ?? ''
];
$genders = ['Male', 'Female', 'Other'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $value) {
        $values[$key] = field($key);
    }
    // Do not trim, redisplay or store passwords in this survey application.
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
    $confirm = isset($_POST['confirm_password']) && is_string($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
    $passwordLength = function_exists('mb_strlen') ? mb_strlen($password, 'UTF-8') : strlen($password);
    $age = filter_var($values['age'], FILTER_VALIDATE_INT);

    if ($values['name'] === '') $errors['name'] = 'Please enter your full name.';
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Please enter a valid email address.';
    if ($passwordLength < 6) $errors['password'] = 'Use at least 6 characters.';
    if ($confirm === '' || $confirm !== $password) $errors['confirm_password'] = 'Passwords must match.';
    if ($age === false || $age < 10 || $age > 100) $errors['age'] = 'Enter a whole number between 10 and 100.';
    if (!in_array($values['gender'], $genders, true)) $errors['gender'] = 'Please select your gender.';

    if (!$errors) {
        // A new successful registration replaces any previous survey data.
        session_regenerate_id(true);
        $_SESSION['homework03'] = [
            'name' => $values['name'],
            'email' => $values['email'],
            'age' => $age,
            'gender' => $values['gender'],
            'password_validated' => true
        ];
        header('Location: survey.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration | Campus Connect</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="shell">
    <aside class="sidebar">
        <a class="brand" href="register.php"><span class="mark">C<span>.</span></span> campus<span class="brand-light">connect</span></a>
        <div class="side-content"><p class="eyebrow">THE STUDENT EXPERIENCE / 03</p><h2>Good things<br>start with<br><em>hello.</em></h2><p class="side-copy">Tell us a little about yourself. Build a profile that reflects who you are and what you love to learn.</p></div>
        <div class="side-art" aria-hidden="true"><i></i><i></i><i></i><b>✳</b></div>
        <div class="side-bottom"><span>INS3064 · WEB DEVELOPMENT</span><span>01 / 03</span></div>
    </aside>
    <main class="workspace">
        <header class="topline"><span>STUDENT ONBOARDING</span><span class="pill"><span class="dot"></span> Step 1 of 3</span></header>
        <nav class="steps" aria-label="Progress"><span class="step active" aria-current="step"><b>01</b> Register</span><span class="step"><b>02</b> Survey</span><span class="step"><b>03</b> Summary</span></nav>
        <div class="intro"><p class="eyebrow">01 — YOUR DETAILS</p><h1>Create your profile<span>.</span></h1><p>Let's get to know you. All fields are required.</p></div>
        <?php if ($errors): ?><div class="alert" role="alert">Please review the highlighted fields and enter your passwords again.</div><?php endif; ?>
        <form method="post" action="register.php" class="form-card">
            <div class="form-grid">
                <div class="field full"><label for="name">Full name</label><input id="name" name="name" type="text" placeholder="e.g. Le Thu Phuong" autocomplete="name" required value="<?= e($values['name']) ?>" <?= isset($errors['name']) ? 'aria-invalid="true" aria-describedby="error-name"' : '' ?>><?php errorText($errors, 'name'); ?></div>
                <div class="field full"><label for="email">Email address</label><input id="email" name="email" type="email" placeholder="you@example.com" autocomplete="email" required value="<?= e($values['email']) ?>" <?= isset($errors['email']) ? 'aria-invalid="true" aria-describedby="error-email"' : '' ?>><?php errorText($errors, 'email'); ?></div>
                <div class="field"><label for="password">Password</label><input id="password" name="password" type="password" placeholder="At least 6 characters" autocomplete="new-password" required minlength="6" <?= isset($errors['password']) ? 'aria-invalid="true" aria-describedby="error-password"' : '' ?>><?php errorText($errors, 'password'); ?></div>
                <div class="field"><label for="confirm_password">Confirm password</label><input id="confirm_password" name="confirm_password" type="password" placeholder="Repeat password" autocomplete="new-password" required <?= isset($errors['confirm_password']) ? 'aria-invalid="true" aria-describedby="error-confirm_password"' : '' ?>><?php errorText($errors, 'confirm_password'); ?></div>
                <div class="field full"><label for="age">Age</label><input id="age" name="age" type="number" min="10" max="100" step="1" placeholder="10–100" required value="<?= e($values['age']) ?>" <?= isset($errors['age']) ? 'aria-invalid="true" aria-describedby="error-age"' : '' ?>><?php errorText($errors, 'age'); ?></div>
                <fieldset class="field full"><legend>Gender</legend><div class="options three">
                    <?php foreach ($genders as $gender): ?><label class="choice"><input type="radio" name="gender" value="<?= e($gender) ?>" required <?= $values['gender'] === $gender ? 'checked' : '' ?> <?= isset($errors['gender']) ? 'aria-invalid="true" aria-describedby="error-gender"' : '' ?>><span><?= e($gender) ?></span></label><?php endforeach; ?>
                </div><?php errorText($errors, 'gender'); ?></fieldset>
            </div>
            <div class="actions"><small>Your password is never stored or displayed.</small><button class="primary" type="submit">Continue to survey <span aria-hidden="true">↗</span></button></div>
        </form>
        <footer>Campus Connect <span>Le Thu Phuong · 23070512</span></footer>
    </main>
</div>
</body>
</html>
