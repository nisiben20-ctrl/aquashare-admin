<?php
require_once __DIR__ . '/includes/db.php';
$page_title = 'Suppliers';
require __DIR__ . '/includes/header.php';

$flash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $a  = $_POST['action'] ?? '';
    $map = ['approve'=>'approved','reject'=>'rejected','reset'=>'pending'];
    if (isset($map[$a])) {
        db()->prepare("UPDATE suppliers SET status=? WHERE id=?")->execute([$map[$a], $id]);
        $flash = "Supplier marked {$map[$a]}.";
    } elseif ($a === 'delete') {
        db()->prepare("DELETE FROM suppliers WHERE id=?")->execute([$id]);
        $flash = 'Supplier deleted.';
    }
}

$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $stmt = db()->prepare("SELECT * FROM suppliers WHERE business LIKE ? OR owner LIKE ? OR email LIKE ? ORDER BY joined_at DESC");
    $like = "%$q%"; $stmt->execute([$like,$like,$like]);
} else {
    $stmt = db()->query("SELECT * FROM suppliers ORDER BY joined_at DESC");
}
$rows = $stmt->fetchAll();
?>
<h1>Supplier Management</h1>
<p class="subtitle">Approve, reject, or remove water suppliers serving Dirty-South Buea.</p>
<?php if ($flash): ?><div class="flash success"><?= e($flash) ?></div><?php endif; ?>

<form class="toolbar" method="get">
  <div class="search"><input name="q" placeholder="Search business, owner, email…" value="<?= e($q) ?>"></div>
  <button class="btn">Search</button>
</form>

<div class="table-wrap">
<table>
  <thead><tr><th>Business</th><th>Owner</th><th>Email</th><th>Phone</th><th>Area</th><th>Status</th><th>Joined</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $s): ?>
    <tr>
      <td><strong><?= e($s['business']) ?></strong></td>
      <td><?= e($s['owner']) ?></td>
      <td><?= e($s['email']) ?></td>
      <td><?= e($s['phone']) ?></td>
      <td><?= e($s['area']) ?></td>
      <td><span class="badge <?= e($s['status']) ?>"><?= e($s['status']) ?></span></td>
      <td><?= e(date('M j, Y', strtotime($s['joined_at']))) ?></td>
      <td class="actions">
        <form method="post" style="display:inline" onsubmit="return confirm('Confirm action?')">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
          <?php if ($s['status'] !== 'approved'): ?><button class="btn sm success" name="action" value="approve">Approve</button><?php endif; ?>
          <?php if ($s['status'] !== 'rejected'): ?><button class="btn sm warning" name="action" value="reject">Reject</button><?php endif; ?>
          <button class="btn sm danger" name="action" value="delete">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="8" style="text-align:center;color:var(--muted)">No suppliers found.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
