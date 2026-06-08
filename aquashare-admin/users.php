<?php
require_once __DIR__ . '/includes/db.php';
$page_title = 'Users';
require __DIR__ . '/includes/header.php';

$flash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($action === 'suspend')  { db()->prepare("UPDATE users SET status='suspended' WHERE id=?")->execute([$id]); $flash='User suspended.'; }
    if ($action === 'activate') { db()->prepare("UPDATE users SET status='active' WHERE id=?")->execute([$id]); $flash='User reactivated.'; }
    if ($action === 'delete')   { db()->prepare("DELETE FROM users WHERE id=?")->execute([$id]); $flash='User deleted.'; }
}

$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $stmt = db()->prepare("SELECT * FROM users WHERE name LIKE ? OR email LIKE ? OR phone LIKE ? ORDER BY joined_at DESC");
    $like = "%$q%";
    $stmt->execute([$like,$like,$like]);
} else {
    $stmt = db()->query("SELECT * FROM users ORDER BY joined_at DESC");
}
$users = $stmt->fetchAll();
?>
<h1>User Management</h1>
<p class="subtitle">View, search, suspend, or delete community members.</p>
<?php if ($flash): ?><div class="flash success"><?= e($flash) ?></div><?php endif; ?>

<form class="toolbar" method="get">
  <div class="search"><input name="q" placeholder="Search by name, email, phone…" value="<?= e($q) ?>"></div>
  <button class="btn">Search</button>
</form>

<div class="table-wrap">
<table>
  <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Location</th><th>Status</th><th>Joined</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($users as $u): ?>
    <tr>
      <td><strong><?= e($u['name']) ?></strong></td>
      <td><?= e($u['email']) ?></td>
      <td><?= e($u['phone']) ?></td>
      <td><?= e($u['location']) ?></td>
      <td><span class="badge <?= e($u['status']) ?>"><?= e($u['status']) ?></span></td>
      <td><?= e(date('M j, Y', strtotime($u['joined_at']))) ?></td>
      <td class="actions">
        <form method="post" style="display:inline" onsubmit="return confirm('Confirm action?')">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
          <?php if ($u['status']==='active'): ?>
            <button class="btn sm warning" name="action" value="suspend">Suspend</button>
          <?php else: ?>
            <button class="btn sm success" name="action" value="activate">Activate</button>
          <?php endif; ?>
          <button class="btn sm danger" name="action" value="delete">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$users): ?><tr><td colspan="7" style="text-align:center;color:var(--muted)">No users found.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
