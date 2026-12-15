<?php
// Cần có sẵn: $pdo, $pageTitle. Chỉ include SAU khi đã xử lý POST/redirect.
$me = current_user($pdo);
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'MiniShop') ?> · MiniShop</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
  <div class="wrap topbar-inner">
    <a class="brand" href="index.php">🛒 MiniShop</a>
    <nav class="nav">
      <a href="index.php">Sản phẩm</a>
      <?php if (is_admin($me)): ?>
        <a href="product_create.php">+ Thêm sản phẩm</a>
        <a href="admin_users.php">Quản lý user</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="wrap">
<?php foreach (take_flashes() as $f): ?>
  <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['message']) ?></div>
<?php endforeach; ?>
