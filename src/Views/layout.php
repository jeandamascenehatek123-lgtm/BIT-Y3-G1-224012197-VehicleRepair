<?php use App\Support\{Auth, Csrf}; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'Repair Shop') ?> | Online Vehicle Repair Shop</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="<?= e(url('dashboard')) ?>">Vehicle <span>Repair</span></a>
  <?php if (Auth::check()): ?>
  <button class="menu-btn" type="button" aria-expanded="false" aria-controls="nav">Menu</button>
  <nav id="nav" class="nav">
    <a href="<?= e(url('dashboard')) ?>">Dashboard</a>
    <?php if (Auth::is('admin', 'mechanic')): ?><a href="<?= e(url('customers')) ?>">Customers</a><?php endif; ?>
    <a href="<?= e(url('vehicles')) ?>">Vehicles</a>
    <a href="<?= e(url('jobs')) ?>">Repair jobs</a>
    <?php if (Auth::is('admin')): ?><a href="<?= e(url('users')) ?>">Users</a><?php endif; ?>
    <span class="nav-user"><?= e(Auth::user()['username']) ?> | <?= e(ucfirst(Auth::role())) ?></span>
    <form method="post" action="<?= e(url('logout')) ?>" class="inline">
      <?= Csrf::field() ?>
      <button type="submit" class="link-btn">Logout</button>
    </form>
  </nav>
  <?php endif; ?>
</header>
<main class="container">
  <?php if (!empty($flash)): ?>
    <div class="flash flash-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
  <?php endif; ?>
  <?= $content ?>
</main>
<footer class="footer">Online Vehicle Repair Shop &middot; Web Programming project</footer>
<script src="assets/js/api.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
