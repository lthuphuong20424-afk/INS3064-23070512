<?php
// Le Thu Phuong | 23070512 | Homework 10 | 2026-12-06
// Read, search and sort contacts using prepared statements.
require_once __DIR__ . '/common.php';
$search = text_input($_GET, 'q');
if (length_of($search) > 150) $search = '';
$sorts = ['name'=>'name', 'email'=>'email', 'phone'=>'phone', 'group'=>'group_name', 'created'=>'created_at'];
$sort = text_input($_GET, 'sort', 'name');
if (!isset($sorts[$sort])) $sort = 'name';
$dir = text_input($_GET, 'dir', 'asc') === 'desc' ? 'desc' : 'asc';
try {
    $pdo = db();
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM contacts'); $stmt->execute(); $total = (int)$stmt->fetchColumn();
    $stmt = $pdo->prepare('SELECT group_name, COUNT(*) AS total FROM contacts GROUP BY group_name'); $stmt->execute();
    $groups = $stmt->fetchAll(); $work = 0; $friends = 0;
    foreach ($groups as $g) { if ($g['group_name'] === 'Work') $work = (int)$g['total']; if ($g['group_name'] === 'Friends') $friends = (int)$g['total']; }
    $sql = 'SELECT id, name, email, phone, group_name, created_at FROM contacts';
    $params = [];
    if ($search !== '') {
        $sql .= " WHERE (name LIKE :name_search ESCAPE '!' OR email LIKE :email_search ESCAPE '!')";
        $pattern = '%' . strtr($search, ['!'=>'!!', '%'=>'!%', '_'=>'!_']) . '%';
        $params = ['name_search'=>$pattern, 'email_search'=>$pattern];
    }
    // Only fixed, allow-listed SQL identifiers and directions enter ORDER BY.
    $sql .= ' ORDER BY ' . $sorts[$sort] . ($dir === 'desc' ? ' DESC' : ' ASC') . ', id ASC';
    $stmt = $pdo->prepare($sql); $stmt->execute($params); $contacts = $stmt->fetchAll();
} catch (PDOException $ex) { database_error($ex); }
function sort_link(string $key, string $label, string $sort, string $dir, string $search): void {
    $url = 'index.php?' . http_build_query(['q'=>$search,'sort'=>$key,'dir'=>$sort === $key && $dir === 'asc' ? 'desc' : 'asc']);
    echo '<a href="' . e($url) . '">' . e($label) . ' <span class="sort-arrow">' . ($sort === $key ? ($dir === 'asc' ? '↑' : '↓') : '↕') . '</span></a>';
}
page_start('All contacts');
?>
<section class="hero"><div><div class="eyebrow"><span></span> YOUR PERSONAL DIRECTORY</div><h1>People, <em>organized.</em></h1><p>Find, manage and keep in touch with your connections.</p></div><a class="btn primary" href="add.php"><span>＋</span> Add New Contact</a></section>
<section class="stats" aria-label="Contact statistics"><div class="stat featured"><div class="stat-top"><span>Total contacts</span><span class="stat-icon">◎</span></div><strong><?= $total ?></strong><small>All saved connections</small></div><div class="stat"><div class="stat-top"><span>Work</span><span class="stat-icon work-icon">▣</span></div><strong><?= $work ?></strong><small>Professional connections</small></div><div class="stat"><div class="stat-top"><span>Friends</span><span class="stat-icon friend-icon">✳</span></div><strong><?= $friends ?></strong><small>Personal connections</small></div></section>
<section class="panel directory"><div class="panel-head"><div><h2>All contacts <span class="count-pill"><?= count($contacts) ?></span></h2><p>Your contact list, in one place.</p></div><form method="get" action="index.php" class="search"><label class="sr-only" for="q">Search by name or email</label><span class="search-symbol" aria-hidden="true">⌕</span><input id="q" name="q" maxlength="150" value="<?= e($search) ?>" placeholder="Search name or email"><input type="hidden" name="sort" value="<?= e($sort) ?>"><input type="hidden" name="dir" value="<?= e($dir) ?>"><button class="btn search-btn" type="submit">Search</button><?php if ($search !== ''): ?><a class="reset-search" href="index.php">Clear</a><?php endif; ?></form></div>
<?php if (!$contacts): ?><div class="empty"><div class="empty-icon">⌕</div><h2>No contacts found</h2><p><?= $search === '' ? 'Add your first connection to get started.' : 'Try a different name or email.' ?></p><a class="btn secondary" href="<?= $search === '' ? 'add.php' : 'index.php' ?>"><?= $search === '' ? 'Add contact' : 'Clear search' ?></a></div><?php else: ?>
<div class="table-wrap"><table><thead><tr><?php foreach (['name'=>'Name','email'=>'Email','phone'=>'Phone','group'=>'Group','created'=>'Created At'] as $key=>$label): ?><th scope="col"<?= $sort === $key ? ' aria-sort="' . ($dir === 'asc' ? 'ascending' : 'descending') . '"' : '' ?>><?php sort_link($key,$label,$sort,$dir,$search); ?></th><?php endforeach; ?><th scope="col">Actions</th></tr></thead><tbody>
<?php foreach ($contacts as $c): ?><tr><td><div class="person"><span class="avatar <?= e(group_class($c['group_name'] ?? 'General')) ?>"><?= e(initials($c['name'])) ?></span><strong><?= e($c['name']) ?></strong></div></td><td><?= e($c['email'] ?? '—') ?></td><td class="phone"><?= e($c['phone'] ?: '—') ?></td><td><span class="group <?= e(group_class($c['group_name'] ?? 'General')) ?>"><i></i><?= e($c['group_name'] ?? 'General') ?></span></td><td class="date"><?= e(date('d M Y', strtotime($c['created_at']))) ?></td><td><div class="actions"><a class="action edit" href="edit.php?id=<?= (int)$c['id'] ?>">Edit</a><a class="action delete" href="delete.php?id=<?= (int)$c['id'] ?>">Delete</a></div></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?><div class="table-foot">Showing <?= count($contacts) ?> of <?= $total ?> contacts <span>Click a column heading to sort.</span></div></section>
<?php page_end(); ?>
