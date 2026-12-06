<?php
// Le Thu Phuong | 23070512 | Homework 11 | 2026-12-06
// Shared page layout; the controller supplies the template and its data.
$message = $_SESSION['contact_mvc_flash'] ?? null;
unset($_SESSION['contact_mvc_flash']);
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($title) ?> | Circle</title><link rel="stylesheet" href="css/style.css"></head>
<body><div class="shell"><aside class="sidebar"><a class="brand" href="index.php"><span class="brand-icon">◎</span><span>circle<span class="brand-dot">.</span><small>CONTACT MANAGER</small></span></a>
<div class="nav-label">WORKSPACE</div><nav aria-label="Main navigation"><a class="nav-link <?= $active === 'list' ? 'active' : '' ?>" href="index.php"><span>▤</span> All contacts</a><a class="nav-link <?= $active === 'add' ? 'active' : '' ?>" href="index.php?route=/create"><span>＋</span> Add contact</a></nav>
<div class="side-note"><span class="side-tag">INS3064 / 11</span><p>Good connections<br>start here.</p><small>A little space for the people who matter.</small></div><div class="profile"><span class="profile-avatar">LP</span><div><strong>Le Thu Phuong</strong><small>23070512 · Student</small></div></div></aside>
<main class="main"><header class="topbar"><span>Workspace <b>/</b> <?= e($title) ?></span><span class="local"><i></i> Local workspace</span></header>
<?php if (is_array($message)): ?><div role="status" class="flash <?= e(in_array($message['type'], ['success','error','warning'], true) ? $message['type'] : 'warning') ?>"><?= e($message['message']) ?></div><?php endif; ?>
<?php require $template; ?>
<footer class="footer"><span>Circle. — a personal contact workspace</span><span>INS3064 · Homework 11</span></footer></main></div></body></html>
