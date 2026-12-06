<?php
session_start();

// Protect the survey from direct access before registration.
$data = $_SESSION['homework03'] ?? [];
if (!isset($data['name'], $data['email'], $data['age'], $data['gender']) || ($data['password_validated'] ?? false) !== true) {
    header('Location: register.php');
    exit;
}
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function field($name) {
    return isset($_POST[$name]) && is_string($_POST[$name]) ? trim($_POST[$name]) : '';
}
function errorText($errors, $name) {
    if (isset($errors[$name])) echo '<span class="error" id="error-' . e($name) . '">' . e($errors[$name]) . '</span>';
}

$languages = ['PHP', 'JavaScript', 'Python', 'Java', 'C++', 'Other'];
$levels = ['Beginner', 'Intermediate', 'Advanced'];
$interestOptions = ['Web Development', 'Mobile Apps', 'Data Science', 'Cybersecurity', 'AI/ML'];
$language = $data['language'] ?? '';
$level = $data['level'] ?? '';
$interests = $data['interests'] ?? [];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $language = field('language');
    $level = field('level');
    $submitted = $_POST['interests'] ?? [];
    $interests = [];
    if (!is_array($submitted)) {
        $errors['interests'] = 'Please select valid interests.';
    } else {
        foreach ($submitted as $interest) {
            if (!is_string($interest) || !in_array($interest, $interestOptions, true)) {
                $errors['interests'] = 'Please select valid interests.';
            } elseif (!in_array($interest, $interests, true)) {
                $interests[] = $interest;
            }
        }
    }
    if (!in_array($language, $languages, true)) $errors['language'] = 'Please choose a programming language.';
    if (!in_array($level, $levels, true)) $errors['level'] = 'Please choose your experience level.';
    if (!$interests && !isset($errors['interests'])) $errors['interests'] = 'Select at least one interest.';

    if (!$errors) {
        // Merge survey answers with the existing registration session.
        $_SESSION['homework03'] = array_merge($data, [
            'language' => $language,
            'level' => $level,
            'interests' => $interests
        ]);
        header('Location: summary.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Survey | Campus Connect</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="shell">
    <aside class="sidebar survey-side">
        <a class="brand" href="register.php"><span class="mark">C<span>.</span></span> campus<span class="brand-light">connect</span></a>
        <div class="side-content"><p class="eyebrow">THE STUDENT EXPERIENCE / 03</p><h2>Follow your<br><em>curiosity.</em></h2><p class="side-copy">Every developer starts somewhere. Share your interests, your favorite tools and where you are on your learning journey.</p></div>
        <div class="side-art" aria-hidden="true"><i></i><i></i><i></i><b>✳</b></div>
        <div class="side-bottom"><span>INS3064 · WEB DEVELOPMENT</span><span>02 / 03</span></div>
    </aside>
    <main class="workspace">
        <header class="topline"><span>STUDENT ONBOARDING</span><span class="pill"><span class="dot"></span> Step 2 of 3</span></header>
        <nav class="steps" aria-label="Progress"><a class="step done" href="register.php"><b>✓</b> Register</a><span class="step active" aria-current="step"><b>02</b> Survey</span><span class="step"><b>03</b> Summary</span></nav>
        <div class="intro"><p class="eyebrow">02 — YOUR INTERESTS</p><h1>What inspires you<span>?</span></h1><p>Welcome, <?= e($data['name']) ?>. Choose the topics that spark your curiosity.</p></div>
        <?php if ($errors): ?><div class="alert" role="alert">Please review the highlighted fields.</div><?php endif; ?>
        <form method="post" action="survey.php" class="form-card survey-card">
            <div class="form-grid">
                <div class="field full"><label for="language">Favorite programming language</label><select id="language" name="language" required <?= isset($errors['language']) ? 'aria-invalid="true" aria-describedby="error-language"' : '' ?>><option value="">Choose a language</option><?php foreach ($languages as $option): ?><option value="<?= e($option) ?>" <?= $language === $option ? 'selected' : '' ?>><?= e($option) ?></option><?php endforeach; ?></select><?php errorText($errors, 'language'); ?></div>
                <fieldset class="field full"><legend>Experience level</legend><div class="options three"><?php foreach ($levels as $option): ?><label class="choice"><input type="radio" name="level" value="<?= e($option) ?>" required <?= $level === $option ? 'checked' : '' ?> <?= isset($errors['level']) ? 'aria-invalid="true" aria-describedby="error-level"' : '' ?>><span><?= e($option) ?></span></label><?php endforeach; ?></div><?php errorText($errors, 'level'); ?></fieldset>
                <fieldset class="field full"><legend>Interests <span class="hint">Select at least one</span></legend><div class="interest-grid"><?php foreach ($interestOptions as $index => $option): ?><label class="interest"><input type="checkbox" name="interests[]" value="<?= e($option) ?>" <?= in_array($option, $interests, true) ? 'checked' : '' ?> <?= isset($errors['interests']) ? 'aria-invalid="true" aria-describedby="error-interests"' : '' ?>><span class="interest-number">0<?= $index + 1 ?></span><strong><?= e($option) ?></strong></label><?php endforeach; ?></div><?php errorText($errors, 'interests'); ?></fieldset>
            </div>
            <div class="actions"><a class="back" href="register.php">← Edit registration</a><button class="primary" type="submit">View my summary <span aria-hidden="true">↗</span></button></div>
        </form>
        <footer>Campus Connect <span>Le Thu Phuong · 23070512</span></footer>
    </main>
</div>
</body>
</html>
