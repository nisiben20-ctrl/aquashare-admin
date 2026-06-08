<?php
require_once __DIR__ . '/includes/db.php';
$page_title = 'Reviews & Complaints';
require __DIR__ . '/includes/header.php';

$flash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $kind = $_POST['kind'] ?? '';
    $id   = (int)($_POST['id'] ?? 0);
    $a    = $_POST['action'] ?? '';
    if ($kind === 'review') {
        if ($a === 'hide')   db()->prepare('UPDATE reviews SET hidden=1 WHERE id=?')->execute([$id]);
        if ($a === 'show')   db()->prepare('UPDATE reviews SET hidden=0 WHERE id=?')->execute([$id]);
        if ($a === 'delete') db()->prepare('DELETE FROM reviews WHERE id=?')->execute([$id]);
        $flash = 'Review updated.';
    } elseif ($kind === 'complaint') {
        if (in_array($a, ['open','in_progress','resolved'], true)) {
            db()->prepare('UPDATE complaints SET status=? WHERE id=?')->execute([$a, $id]);
        }
        if ($a === 'delete') db()->prepare('DELETE FROM complaints WHERE id=?')->execute([$id]);
        $flash = 'Complaint updated.';
    }
}

$reviews = db()->query("
  SELECT r.*, u.name AS user_name, s.business AS supplier_name
  FROM reviews r JOIN users u ON u.id=r.user_id JOIN suppliers s ON s.id=r.supplier_id
  ORDER BY r.created_at DESC")->fetchAll();

$complaints = db()->query("
  SELECT c.*, u.name AS user_name FROM complaints c JOIN users u ON u.id=c.user_id
  ORDER BY c.created_at DESC")->fetchAll();
?>
<h1>Reviews &amp; Complaints</h1>
<p class="subtitle">Moderate reviews and resolve user complaints.</p>
<?php if ($flash): ?><div class="flash success"><?= e($flash) ?></div><?php endif; ?>

<h2 style="margin-top:18px">Reviews</h2>
<div class="table-wrap">
<table>
  <thead><tr><th>User</th><th>Supplier</th><th>Rating</th><th>Comment</th><th>State</th><th>Date</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($reviews as $r): ?>
    <tr>
      <td><?= e($r['user_name']) ?></td>
      <td><?= e($r['supplier_name']) ?></td>
      <td><?= str_repeat('★', (int)$r['rating']) . str_repeat('☆', 5-(int)$r['rating']) ?></td>
      <td><?= e($r['comment']) ?></td>
      <td><?= $r['hidden'] ? '<span class="badge hidden">hidden</span>' : '<span class="badge active">visible</span>' ?></td>
      <td><?= e(date('M j, Y', strtotime($r['created_at']))) ?></td>
      <td class="actions">
        <form method="post" style="display:inline">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="kind" value="review">
          <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
          <?php if ($r['hidden']): ?>
            <button class="btn sm" name="action" value="show">Show</button>
          <?php else: ?>
            <button class="btn sm warning" name="action" value="hide">Hide</button>
          <?php endif; ?>
          <button class="btn sm danger" name="action" value="delete" onclick="return confirm('Delete review?')">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$reviews): ?><tr><td colspan="7" style="text-align:center;color:var(--muted)">No reviews yet.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>

<h2 style="margin-top:24px">Complaints</h2>
<div class="table-wrap">
<table>
  <thead><tr><th>User</th><th>Subject</th><th>Description</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($complaints as $c): ?>
    <tr>
      <td><?= e($c['user_name']) ?></td>
      <td><strong><?= e($c['subject']) ?></strong></td>
      <td><?= e($c['description']) ?></td>
      <td><span class="badge <?= e($c['status']) ?>"><?= e(str_replace('_',' ',$c['status'])) ?></span></td>
      <td><?= e(date('M j, Y', strtotime($c['created_at']))) ?></td>
      <td class="actions">
        <form method="post" style="display:inline">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="kind" value="complaint">
          <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
          <select name="action" onchange="this.form.submit()" class="btn sm">
            <option value="open"        <?= $c['status']==='open'?'selected':'' ?>>Open</option>
            <option value="in_progress" <?= $c['status']==='in_progress'?'selected':'' ?>>In progress</option>
            <option value="resolved"    <?= $c['status']==='resolved'?'selected':'' ?>>Resolved</option>
          </select>
        </form>
        <form method="post" style="display:inline" onsubmit="return confirm('Delete complaint?')">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="kind" value="complaint">
          <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
          <button class="btn sm danger" name="action" value="delete">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$complaints): ?><tr><td colspan="6" style="text-align:center;color:var(--muted)">No complaints.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
