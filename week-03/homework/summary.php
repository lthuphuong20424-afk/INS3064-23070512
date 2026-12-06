<?php
session_start();

// Start Over clears session data and returns to the first page.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['start_over'])) {
    session_unset();
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
    header('Location: register.php');
    exit;
}

// The summary is only available when both steps are complete.
$data = $_SESSION['homework03'] ?? [];
if (!isset($data['name'], $data['email'], $data['age'], $data['gender'], $data['language'], $data['level'], $data['interests']) || ($data['password_validated'] ?? false) !== true || !is_array($data['interests']) || !$data['interests']) {
    header('Location: register.php');
    exit;
}
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Summary | Campus Connect</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="shell">
    <aside class="sidebar summary-side">
        <a class="brand" href="register.php"><span class="mark">C<span>.</span></span> campus<span class="brand-light">connect</span></a>
        <div class="side-content"><p class="eyebrow">THE STUDENT EXPERIENCE / 03</p><h2>Made for<br><em>what's next.</em></h2><p class="side-copy">Your registration and survey are complete. Keep exploring, learning and creating.</p></div>
        <div class="side-art" aria-hidden="true"><i></i><i></i><i></i><b>✳</b></div>
        <div class="side-bottom"><span>INS3064 · WEB DEVELOPMENT</span><span>03 / 03</span></div>
    </aside>
    <main class="workspace">
        <header class="topline"><span>STUDENT ONBOARDING</span><span class="pill"><span class="dot"></span> Completed</span></header>
        <nav class="steps" aria-label="Progress"><a class="step done" href="register.php"><b>✓</b> Register</a><a class="step done" href="survey.php"><b>✓</b> Survey</a><span class="step active" aria-current="step"><b>03</b> Summary</span></nav>
        <div class="intro"><p class="eyebrow">03 — YOUR PROFILE</p><h1>Thank you<span>,</span> <?= e($data['name']) ?>!</h1><p>Here is a complete summary of your registration and survey responses.</p></div>
        <div class="success"><span class="success-icon" aria-hidden="true">✓</span><div><strong>You're all set!</strong><p>Both steps have been completed successfully.</p></div><span class="success-tag">COMPLETE</span></div>
        <section class="form-card summary-card" aria-label="Registration and survey summary">
            <div class="section-head"><span>01</span><h2>Registration details</h2></div>
            <dl class="details"><div><dt>Full name</dt><dd><?= e($data['name']) ?></dd></div><div><dt>Email address</dt><dd><?= e($data['email']) ?></dd></div><div><dt>Age</dt><dd><?= e($data['age']) ?></dd></div><div><dt>Gender</dt><dd><?= e($data['gender']) ?></dd></div><div class="full"><dt>Password / Confirmation</dt><dd>Validated · Not stored or displayed</dd></div></dl>
            <div class="section-head"><span>02</span><h2>Survey responses</h2></div>
            <dl class="details"><div><dt>Favorite programming language</dt><dd><?= e($data['language']) ?></dd></div><div><dt>Experience level</dt><dd><?= e($data['level']) ?></dd></div><div class="full"><dt>Interests</dt><dd class="tags"><?php foreach ($data['interests'] as $interest): ?><span><?= e($interest) ?></span><?php endforeach; ?></dd></div></dl>
            <form method="post" action="summary.php" class="actions"><small>Start Over clears the collected session data.</small><button type="submit" name="start_over" value="1" class="primary">Start Over <span aria-hidden="true">↺</span></button></form>
        </section>
        <footer>Campus Connect <span>Le Thu Phuong · 23070512</span></footer>
    </main>
</div>
</body>
</html>
