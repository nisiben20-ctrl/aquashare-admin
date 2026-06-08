<?php
require_once __DIR__ . '/includes/db.php';
$page_title = 'Dashboard';
require __DIR__ . '/includes/header.php';

$pdo = db();
$totalUsers     = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$totalSuppliers = $pdo->query('SELECT COUNT(*) FROM suppliers')->fetchColumn();
$pendingSup     = $pdo->query("SELECT COUNT(*) FROM suppliers WHERE status='pending'")->fetchColumn();
$totalRequests  = $pdo->query('SELECT COUNT(*) FROM requests')->fetchColumn();
$pendingReq     = $pdo->query("SELECT COUNT(*) FROM requests WHERE status='pending'")->fetchColumn();
$completedReq   = $pdo->query("SELECT COUNT(*) FROM requests WHERE status='completed'")->fetchColumn();

// Last 7 days requests
$weekly = $pdo->query("
  SELECT DATE(created_at) AS d, COUNT(*) AS c
  FROM requests
  WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
  GROUP BY DATE(created_at)
  ORDER BY d
")->fetchAll();
$weekMap = [];
for ($i = 6; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-$i day"));
    $weekMap[$d] = 0;
}
foreach ($weekly as $row) $weekMap[$row['d']] = (int)$row['c'];
$maxW = max(1, max($weekMap));

// Recent activity (latest requests + complaints)
$recent = $pdo->query("
  (SELECT 'request' AS k, CONCAT('Request #', r.id, ' — ', u.name, ' → ', s.business) AS t, r.created_at AS ts, r.status AS st
     FROM requests r JOIN users u ON u.id=r.user_id JOIN suppliers s ON s.id=r.supplier_id
     ORDER BY r.created_at DESC LIMIT 5)
  UNION ALL
  (SELECT 'complaint', CONCAT('Complaint: ', subject), created_at, status FROM complaints ORDER BY created_at DESC LIMIT 5)
  ORDER BY ts DESC LIMIT 8
")->fetchAll();
?>
<h1>Dashboard Overview</h1>
<p class="subtitle">A quick look at the AquaShare Dirty-South Buea network today.</p>

<div class="stat-grid">
  <div class="card stat"><div class="label">Total Users</div><div class="value"><?= $totalUsers ?></div><div class="delta">community members</div></div>
  <div class="card stat"><div class="label">Suppliers</div><div class="value"><?= $totalSuppliers ?></div><div class="delta"><?= $pendingSup ?> awaiting approval</div></div>
  <div class="card stat"><div class="label">Water Requests</div><div class="value"><?= $totalRequests ?></div><div class="delta"><?= $pendingReq ?> pending</div></div>
  <div class="card stat"><div class="label">Completed</div><div class="value"><?= $completedReq ?></div><div class="delta">all-time fulfilled</div></div>
</div>

<div class="two-col">
  <div class="card">
    <div class="toolbar" style="margin-bottom:8px"><strong>Requests this week</strong><span class="badge active">Last 7 days</span></div>
    <div class="bars">
      <?php foreach ($weekMap as $d => $c):
          $h = (int)round(($c / $maxW) * 150) + 4; ?>
        <div class="bar" style="height: <?= $h ?>px">
          <em><?= $c ?></em>
          <span><?= date('D', strtotime($d)) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
    <div style="height:24px"></div>
  </div>

  <div class="card">
    <strong>Recent activity</strong>
    <ul class="activity" style="margin-top:10px">
      <?php foreach ($recent as $r):
        $tone = 'primary';
        if (in_array($r['st'], ['completed','resolved','approved'])) $tone='success';
        elseif (in_array($r['st'], ['pending','open','in_progress'])) $tone='warning';
        elseif (in_array($r['st'], ['cancelled','rejected','suspended'])) $tone='danger';
      ?>
        <li>
          <span class="dot <?= $tone ?>"></span>
          <div style="flex:1">
            <div><?= e($r['t']) ?></div>
            <div class="time"><?= e(date('M j, H:i', strtotime($r['ts']))) ?></div>
          </div>
        </li>
      <?php endforeach; ?>
      <?php if (!$recent): ?><li><div class="time">No recent activity.</div></li><?php endif; ?>
    </ul>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
