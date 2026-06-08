<?php
require_once __DIR__ . '/includes/db.php';
$page_title = 'Requests';
require __DIR__ . '/includes/header.php';

$flash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';
    if (in_array($status, ['pending','accepted','completed','cancelled'], true)) {
        db()->prepare('UPDATE requests SET status=? WHERE id=?')->execute([$status, $id]);
        $flash = 'Request updated.';
    } elseif (($_POST['action'] ?? '') === 'delete') {
        db()->prepare('DELETE FROM requests WHERE id=?')->execute([$id]);
        $flash = 'Request deleted.';
    }
}

$filter = $_GET['status'] ?? '';
$sql = "SELECT r.*, u.name AS user_name, s.business AS supplier_name
        FROM requests r
        JOIN users u ON u.id = r.user_id
        JOIN suppliers s ON s.id = r.supplier_id";
$params = [];
if (in_array($filter, ['pending','accepted','completed','cancelled'], true)) {
    $sql .= ' WHERE r.status = ?'; $params[] = $filter;
}
$sql .= ' ORDER BY r.created_at DESC';
$stmt = db()->prepare($sql); $stmt->execute($params);
$rows = $stmt->fetchAll();
?>
<h1>Water Requests</h1>
<p class="subtitle">Track every water request flowing through the platform.</p>
<?php if ($flash): ?><div class="flash success"><?= e($flash) ?></div><?php endif; ?>

<form class="toolbar" method="get">
  <div>
    <?php foreach (['' => 'All','pending'=>'Pending','accepted'=>'Accepted','completed'=>'Completed','cancelled'=>'Cancelled'] as $k=>$lab): ?>
      <a class="btn sm <?= $filter===$k?'primary':'' ?>" href="?status=<?= e($k) ?>"><?= e($lab) ?></a>
    <?php endforeach; ?>
  </div>
</form>

<div class="table-wrap">
<table>
  <thead><tr><th>#</th><th>User</th><th>Supplier</th><th>Liters</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td>#<?= (int)$r['id'] ?></td>
      <td><?= e($r['user_name']) ?></td>
      <td><?= e($r['supplier_name']) ?></td>
      <td><?= (int)$r['liters'] ?> L</td>
      <td><span class="badge <?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
      <td><?= e(date('M j, Y H:i', strtotime($r['created_at']))) ?></td>
      <td class="actions">
        <form method="post" style="display:inline">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
          <select name="status" onchange="this.form.submit()" class="btn sm">
            <?php foreach (['pending','accepted','completed','cancelled'] as $s): ?>
              <option value="<?= $s ?>" <?= $r['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
            <?php endforeach; ?>
          </select>
        </form>
        <form method="post" style="display:inline" onsubmit="return confirm('Delete request?')">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
          <button class="btn sm danger" name="action" value="delete">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="7" style="text-align:center;color:var(--muted)">No requests.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
