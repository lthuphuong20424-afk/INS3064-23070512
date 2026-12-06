<?php
// Le Thu Phuong | 23070512 | Homework 10 | 2026-12-06
// Shared contact form for both Create and Update.
function render_contact_form(array $data, array $errors, bool $editing = false, ?int $id = null): void {
    page_start($editing ? 'Edit contact' : 'Add contact', $editing ? 'list' : 'add');
    ?>
<section class="hero"><div><div class="eyebrow"><span></span> <?= $editing ? 'UPDATE A CONNECTION' : 'MAKE A CONNECTION' ?></div><h1><?= $editing ? 'Edit' : 'New' ?> <em>contact.</em></h1><p><?= $editing ? 'Keep your contact information up to date.' : 'Add someone new to your personal directory.' ?></p></div><a class="btn secondary" href="index.php">← Back to contacts</a></section>
<div class="form-grid"><section class="panel form-panel"><div class="panel-head"><div><h2>Contact details</h2><p>Fields marked * are required.</p></div></div>
<?php if ($errors): ?><div class="flash error" role="alert">Please check the highlighted fields and try again.</div><?php endif; ?>
<form method="post" action="<?= $editing ? 'edit.php?id=' . (int)$id : 'add.php' ?>" novalidate>
<?php csrf_field(); ?>
<div class="fields"><div class="field full"><label for="name">Full name *</label><input id="name" name="name" required maxlength="100" placeholder="e.g. Nguyen Minh Anh" value="<?= e($data['name']) ?>"<?= field_attrs($errors,'name') ?>><?php field_error($errors,'name'); ?></div>
<div class="field"><label for="email">Email address *</label><input type="email" id="email" name="email" required maxlength="150" placeholder="name@example.com" value="<?= e($data['email']) ?>"<?= field_attrs($errors,'email') ?>><?php field_error($errors,'email'); ?></div>
<div class="field"><label for="phone">Phone number</label><input type="tel" id="phone" name="phone" maxlength="20" placeholder="0901234567" value="<?= e($data['phone']) ?>"<?= field_attrs($errors,'phone') ?>><?php field_error($errors,'phone'); ?></div>
<div class="field full"><label for="group_name">Contact group</label><select id="group_name" name="group_name"<?= field_attrs($errors,'group_name') ?>><?php if (!in_array($data['group_name'],GROUPS,true)): ?><option value="" selected>Choose a group</option><?php endif; ?><?php foreach (GROUPS as $g): ?><option value="<?= e($g) ?>"<?= $data['group_name'] === $g ? ' selected' : '' ?>><?= e($g) ?></option><?php endforeach; ?></select><?php field_error($errors,'group_name'); ?></div>
<div class="field full"><label for="notes">Notes <span>Optional</span></label><textarea id="notes" name="notes" rows="5" maxlength="2000" placeholder="Anything worth remembering..."<?= field_attrs($errors,'notes') ?>><?= e($data['notes']) ?></textarea><?php field_error($errors,'notes'); ?></div></div>
<div class="form-actions"><a class="btn secondary" href="index.php">Cancel</a><button class="btn primary" type="submit"><?= $editing ? 'Save changes' : 'Create contact' ?> →</button></div></form></section>
<aside class="tip-panel"><div class="tip-art">◎<span>✳</span></div><div class="eyebrow">A LITTLE ORGANIZATION</div><h2>Connections<br>that count.</h2><p>Group your contacts by relationship. Add a short note so you always remember how you met.</p><div class="tip-divider"></div><small>Each email address must be unique. Your contact information stays in your local database.</small></aside></div>
<?php page_end(); }
