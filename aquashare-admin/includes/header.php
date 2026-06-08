<?php
require_once __DIR__ . '/auth.php';
require_login();
$admin = current_admin();
$current = basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title ?? 'Admin') ?> · <?= e(APP_NAME) ?></title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="layout">
  <aside class="sidebar" id="sidebar">
    <div class="brand">
      <div class="brand-mark">~</div>
      <div>
        <div class="brand-name">AquaShare</div>
        <div class="brand-sub">Buea Admin</div>
      </div>
    </div>
    <nav class="nav">
      <a href="dashboard.php"  class="<?= $current==='dashboard.php'?'active':'' ?>">Overview</a>
      <a href="users.php"      class="<?= $current==='users.php'?'active':'' ?>">Users</a>
      <a href="suppliers.php"  class="<?= $current==='suppliers.php'?'active':'' ?>">Suppliers</a>
      <a href="requests.php"   class="<?= $current==='requests.php'?'active':'' ?>">Requests</a>
      <a href="feedback.php"   class="<?= $current==='feedback.php'?'active':'' ?>">Reviews &amp; Complaints</a>
    </nav>
    <div class="sidebar-foot">
      <div class="who"><?= e($admin['email']) ?></div>
      <a class="signout" href="logout.php">Sign out</a>
    </div>
  </aside>
  <div class="main">
    <header class="topbar">
      <button class="burger" onclick="document.getElementById('sidebar').classList.toggle('open')">&#9776;</button>
      <div class="topbar-title"><?= e(APP_NAME) ?> — Admin</div>
    </header>
    <main class="content">
