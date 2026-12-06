<?php
// Configure the local time zone.
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Personal information: replace sample values with your own details.
$fullName = 'Le Thu Phuong';
$studentId = '23070512';
$initials = 'LTP';
$bio = 'I am a student interested in web development. I enjoy learning new technologies and improving my programming skills.';

// Education history.
$school1 = 'Your high school name';
$period1 = 'Your high school years';
$school2 = 'International School, Vietnam National University, Hanoi';
$period2 = 'Your university years';

// Technical skills and self-assessed levels.
$skill1 = 'HTML'; $level1 = 'Intermediate';
$skill2 = 'CSS'; $level2 = 'Intermediate';
$skill3 = 'PHP'; $level3 = 'Beginner';
$skill4 = 'MySQL'; $level4 = 'Beginner';

// Hobbies and interests (sample values).
$hobby1 = 'Reading';
$hobby2 = 'Listening to music';
$hobby3 = 'Learning technology';

// String concatenation and variable interpolation.
$pageTitle = 'Portfolio | ' . $fullName;
$studentLabel = "Student ID: $studentId";
$lastUpdated = date('d M Y, H:i');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $pageTitle; ?></title>
<style>
/* Editorial palette and responsive layout. */
:root { --paper:#f5f1e8; --ink:#202e29; --muted:#52645b; --forest:#173e34; --lime:#e5edaa; --line:#d6d8ca; }
* { box-sizing:border-box; }
html { scroll-behavior:smooth; }
body { margin:0; background:var(--paper); color:var(--ink); font-family:Arial,sans-serif; line-height:1.55; }
a { color:inherit; text-decoration:none; }
a:focus-visible { outline:2px solid #577a46; outline-offset:5px; }
.shell { max-width:1240px; margin:auto; padding:0 44px; }
.masthead { display:flex; justify-content:space-between; align-items:center; gap:20px; padding:24px 0; border-bottom:1px solid var(--line); }
.brand { display:flex; align-items:center; gap:11px; font-weight:800; font-size:13px; letter-spacing:1.6px; }
.brand-mark { display:grid; place-items:center; width:36px; height:36px; border-radius:50%; background:var(--forest); color:white; font-family:Georgia,serif; font-size:13px; letter-spacing:0; }
nav { display:flex; flex-wrap:wrap; gap:26px; font-size:13px; font-weight:bold; }
nav a:hover { text-decoration:underline; text-underline-offset:5px; }
.edition { font:11px/1.5 monospace; letter-spacing:1px; text-transform:uppercase; color:var(--muted); }
.hero { display:grid; grid-template-columns:1.4fr 1fr; gap:24px; margin:26px 0; }
.intro { padding:42px 38px 36px; border:1px solid var(--line); border-radius:20px; background:#faf8f2; display:flex; flex-direction:column; justify-content:space-between; }
.eyebrow { display:flex; align-items:center; gap:9px; font-size:11px; letter-spacing:2px; text-transform:uppercase; font-weight:bold; color:var(--muted); }
.dot { width:8px; height:8px; border-radius:50%; background:#69824a; display:inline-block; }
h1 { font:normal clamp(48px,6.5vw,86px)/.99 Georgia,'Times New Roman',serif; letter-spacing:-4px; margin:25px 0 19px; }
.student { font:12px/1.5 monospace; color:var(--forest); margin:0 0 16px; letter-spacing:1px; }
.bio { max-width:480px; color:var(--muted); font-size:16px; margin:0 0 22px; }
.hero-bottom { display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:14px; border-top:1px solid var(--line); padding-top:18px; }
.hero-link { display:inline-flex; align-items:center; gap:14px; border-radius:30px; padding:11px 17px; background:var(--forest); color:white; font-size:12px; font-weight:bold; transition:background .2s; }
.hero-link:hover { background:#30634f; }
.portrait { min-height:360px; padding:24px; background:var(--forest); color:#f5f1e8; border-radius:20px; position:relative; overflow:hidden; display:flex; flex-direction:column; justify-content:space-between; isolation:isolate; }
.portrait:before,.portrait:after { content:''; position:absolute; z-index:-1; border:1px solid #7b9b80; width:360px; height:360px; border-radius:50%; top:50%; left:50%; transform:translate(-50%,-50%); opacity:.55; }
.portrait:after { width:280px; height:280px; }
.portrait-top,.portrait-bottom { display:flex; justify-content:space-between; align-items:center; gap:10px; font:11px/1.4 monospace; letter-spacing:1.2px; text-transform:uppercase; color:#d9e4cb; }
.monogram { align-self:center; display:grid; place-items:center; width:206px; height:206px; border-radius:50%; color:var(--forest); background:var(--lime); border:1px solid #f3f5d6; box-shadow:0 15px 45px #0a291e60; font:normal 65px/1 Georgia,serif; letter-spacing:-8px; padding-right:8px; }
.star { color:var(--lime); font-size:24px; }
.section-grid { display:grid; grid-template-columns:1fr 1fr; gap:24px; }
.card { border:1px solid var(--line); border-radius:20px; padding:25px 28px; background:#faf8f2; min-width:0; scroll-margin-top:18px; }
.section-heading { display:flex; justify-content:space-between; gap:10px; align-items:baseline; margin-bottom:17px; }
h2 { font:normal 33px/1.15 Georgia,serif; letter-spacing:-1px; margin:0; }
.number { font:12px/1.4 monospace; color:var(--muted); letter-spacing:1px; }
.entry { position:relative; border-left:1px solid #9cae95; padding:4px 0 18px 20px; margin-left:5px; }
.entry:last-child { padding-bottom:3px; }
.entry:before { content:''; position:absolute; left:-5px; top:9px; width:9px; height:9px; background:var(--forest); border-radius:50%; border:1px solid #faf8f2; }
.entry strong { display:block; font-size:15px; }
.entry p { margin:4px 0 0; color:var(--muted); font-size:13px; }
.entry .tag { font:10px/1.6 monospace; letter-spacing:1px; text-transform:uppercase; color:#536b47; margin-bottom:5px; }
.skills { display:grid; grid-template-columns:1fr 1fr; gap:10px; }
.skill { padding:12px 13px; border:1px solid var(--line); border-radius:10px; background:#f1f0e7; display:flex; flex-direction:column; gap:5px; transition:transform .2s,border-color .2s; }
.skill:hover { transform:translateY(-2px); border-color:#7b9b80; }
.skill strong { font-size:15px; }
.level { color:var(--muted); font-size:12px; display:flex; align-items:center; gap:6px; }
.level:before { content:''; width:7px; height:7px; border-radius:50%; background:#849b58; flex-shrink:0; }
.interests { grid-column:1/-1; background:var(--lime); border-color:#d4df9d; display:grid; grid-template-columns:.85fr 2fr; align-items:center; gap:24px; }
.interests .section-heading { margin:0; flex-direction:column; gap:6px; }
.interests-list { display:grid; grid-template-columns:repeat(3,1fr); gap:12px; list-style:none; padding:0; margin:0; }
.interest { border-left:1px solid #abb77d; padding:4px 12px; font-size:14px; font-weight:bold; }
.interest span { display:block; font:10px/1.5 monospace; color:#536441; letter-spacing:1px; margin-bottom:5px; }
footer { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; padding:22px 0 30px; color:var(--muted); font-size:12px; }
.timestamp { font-family:monospace; }
@media(max-width:850px) { .shell{padding:0 24px} .hero{grid-template-columns:1fr .8fr;gap:16px} .intro{padding:28px} .section-grid{gap:16px} .card{padding:22px} .edition{display:none} .portrait{min-height:320px} .monogram{width:170px;height:170px;font-size:55px} }
@media(max-width:650px) { .shell{padding:0 16px} .masthead{flex-wrap:wrap;padding:17px 0;gap:15px} nav{gap:18px;font-size:12px} .hero,.section-grid{grid-template-columns:1fr;margin-top:16px;gap:14px} h1{font-size:clamp(47px,12vw,68px);letter-spacing:-2.5px} .intro{padding:25px} .portrait{min-height:300px} .interests{grid-column:auto;grid-template-columns:1fr;gap:18px} .interests-list{grid-template-columns:1fr;gap:10px} .interest{padding:6px 12px} footer{padding-bottom:24px} }
@media(prefers-reduced-motion:reduce) { html{scroll-behavior:auto} *{transition:none!important} }
</style>
</head>
<body>
<div class="shell">
    <header class="masthead">
        <a class="brand" href="#top" aria-label="Portfolio home"><span class="brand-mark"><?php echo $initials; ?></span> PERSONAL / FOLIO</a>
        <nav aria-label="Portfolio navigation"><a href="#education">Education</a><a href="#skills">Skills</a><a href="#interests">Interests</a></nav>
        <span class="edition">INS3064 / Week 01</span>
    </header>
    <main id="top">
        <div class="hero">
            <section class="intro" aria-labelledby="profile-name">
                <div>
                    <div class="eyebrow"><span class="dot"></span> Student portfolio</div>
                    <h1 id="profile-name"><?php echo $fullName; ?><span aria-hidden="true">.</span></h1>
                    <p class="student"><?php echo $studentLabel; ?></p>
                    <p class="bio"><?php echo $bio; ?></p>
                </div>
                <div class="hero-bottom"><a class="hero-link" href="#education">Explore my profile <span aria-hidden="true">&#8599;</span></a><span class="edition">01 / About me</span></div>
            </section>
            <!-- CSS-only profile photo placeholder. -->
            <div class="portrait">
                <div class="portrait-top"><span>Profile / 01</span><span class="star" aria-hidden="true">&#10022;</span></div>
                <div class="monogram" role="img" aria-label="Profile photo placeholder"><?php echo $initials; ?></div>
                <div class="portrait-bottom"><span>Learn. Build. Grow.</span><span>PHP / 01</span></div>
            </div>
        </div>
        <div class="section-grid">
            <section class="card" id="education">
                <div class="section-heading"><h2>Education</h2><span class="number">02 / Journey</span></div>
                <div class="entry"><p class="tag">University</p><strong><?php echo $school2; ?></strong><p><?php echo $period2; ?></p></div>
                <div class="entry"><p class="tag">High school</p><strong><?php echo $school1; ?></strong><p><?php echo $period1; ?></p></div>
            </section>
            <section class="card" id="skills">
                <div class="section-heading"><h2>Technical skills</h2><span class="number">03 / Toolkit</span></div>
                <div class="skills">
                    <div class="skill"><strong><?php echo $skill1; ?></strong><span class="level"><?php echo $level1; ?></span></div>
                    <div class="skill"><strong><?php echo $skill2; ?></strong><span class="level"><?php echo $level2; ?></span></div>
                    <div class="skill"><strong><?php echo $skill3; ?></strong><span class="level"><?php echo $level3; ?></span></div>
                    <div class="skill"><strong><?php echo $skill4; ?></strong><span class="level"><?php echo $level4; ?></span></div>
                </div>
            </section>
            <section class="card interests" id="interests">
                <div class="section-heading"><span class="number">04 / Beyond code</span><h2>Hobbies &amp; interests</h2></div>
                <ul class="interests-list">
                    <li class="interest"><span>01</span><?php echo $hobby1; ?></li>
                    <li class="interest"><span>02</span><?php echo $hobby2; ?></li>
                    <li class="interest"><span>03</span><?php echo $hobby3; ?></li>
                </ul>
            </section>
        </div>
    </main>
    <footer><span>Designed &amp; built for INS3064 · Homework 01</span><span class="timestamp">Last updated: <?php echo $lastUpdated; ?></span></footer>
</div>
</body>
</html>
