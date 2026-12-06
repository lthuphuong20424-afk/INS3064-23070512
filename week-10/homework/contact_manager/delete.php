<?php
// Le Thu Phuong | 23070512 | Homework 10 | 2026-12-06
// GET shows confirmation. Only a verified POST removes the contact.
require_once __DIR__ . '/common.php';
$id = contact_id();
try {
    $pdo = db();
    $contact = find_contact($pdo, $id);
    if (!$contact) not_found();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verify_csrf();
        $stmt = $pdo->prepare('DELETE FROM contacts WHERE id = :id');
        $stmt->execute(['id'=>$id]);
        if ($stmt->rowCount() === 0) flash('This contact has already been removed.', 'warning');
        else flash('Contact deleted successfully!');
        redirect();
    }
} catch (PDOException $ex) { database_error($ex); }
page_start('Delete contact');
?>
<section class="hero"><div><div class="eyebrow"><span></span> MANAGE CONNECTIONS</div><h1>Remove <em>contact.</em></h1><p>Review the details before permanently removing this contact.</p></div><a class="btn secondary" href="index.php">← Back to contacts</a></section>
<section class="panel confirm"><div class="danger-icon">!</div><h2>Are you sure you want to delete this contact?</h2><p>This action cannot be undone.</p><div class="contact-preview"><div class="person"><span class="avatar <?= e(group_class($contact['group_name'] ?? 'General')) ?>"><?= e(initials($contact['name'])) ?></span><div><strong><?= e($contact['name']) ?></strong><small><?= e($contact['email'] ?? '—') ?></small></div></div><dl><dt>Phone</dt><dd><?= e($contact['phone'] ?: '—') ?></dd><dt>Group</dt><dd><?= e($contact['group_name'] ?? 'General') ?></dd><dt>Notes</dt><dd><?= e($contact['notes'] ?: '—') ?></dd></dl></div><form method="post" action="delete.php?id=<?= (int)$id ?>"><?php csrf_field(); ?><div class="form-actions"><a class="btn secondary" href="index.php">Cancel</a><button type="submit" class="btn danger">Delete contact</button></div></form></section>
<?php page_end(); ?>
