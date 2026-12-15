<?php
require __DIR__ . '/lib/bootstrap.php';

// 1) Đọc tham số GET
$q    = trim((string)($_GET['q'] ?? ''));
$page = max(1, (int)($_GET['page'] ?? 1));
$sort = (string)($_GET['sort'] ?? 'newest');
 
// 2) Tên cột KHÔNG bind được -> so với whitelist
$sorts = [
    'newest'     => 'p.id DESC',
    'price_asc'  => 'p.price ASC',
    'price_desc' => 'p.price DESC',
    'name'       => 'p.name ASC',
];
if (!isset($sorts[$sort])) {
    $sort = 'newest';
}
 
// 3) Đếm tổng số dòng (dữ liệu người dùng -> prepare)
$where = '';
$params = [];
if ($q !== '') {
    $where = 'WHERE p.name LIKE :q';
    $params[':q'] = '%' . $q . '%';
}
$stmt = $pdo->prepare("SELECT COUNT(*) FROM products p $where");
$stmt->execute($params);
$total = (int)$stmt->fetchColumn();
 
$perPage = $config['per_page'];
$pages   = max(1, (int)ceil($total / $perPage));
$page    = min($page, $pages);
$offset  = ($page - 1) * $perPage;
 
// 4) Lấy đúng một trang: LIMIT/OFFSET phải là số nguyên -> PARAM_INT
$sql = "SELECT p.id, p.name, p.price, p.qty, p.image, u.username AS creator
        FROM products p LEFT JOIN users u ON u.id = p.created_by
        $where ORDER BY {$sorts[$sort]} LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);
foreach ($params as $k => $v) {
    $stmt->bindValue($k, $v);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll();

$pageTitle = 'Sản phẩm';
?>
<section class="page-head">
  <div>
    <h1>Danh sách sản phẩm</h1>
    <p class="muted"><?= $total ?> sản phẩm<?= $q !== '' ? ' khớp với “' . e($q) . '”' : '' ?></p>
</section>

<?php if (isset($_SESSION['user_id'])): ?>
    <p>
        Xin chào!
        <a href="profile.php">Tài khoản</a>

        <form method="post" action="logout.php" style="display:inline">
            <?= csrf_field() ?>
            <button type="submit">Đăng xuất</button>
        </form>
    </p>
<?php else: ?>
    <p>
        <a href="login.php">Đăng nhập</a> |
        <a href="register.php">Đăng ký</a>
    </p>
<?php endif; ?>
 
<form class="panel toolbar" method="get" action="index.php">
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Tìm theo tên sản phẩm...">
  <select name="sort">
    <?php foreach (['newest' => 'Mới nhất', 'price_asc' => 'Giá tăng dần', 'price_desc' => 'Giá giảm dần', 'name' => 'Tên A→Z'] as $k => $label): ?>
      <option value="<?= e($k) ?>" <?= $sort === $k ? 'selected' : '' ?>><?= e($label) ?></option>
    <?php endforeach; ?>
  </select>
  <button class="btn">Tìm</button>
  <?php if ($q !== ''): ?><a class="btn ghost" href="index.php">Xoá lọc</a><?php endif; ?>
</form>
 
<?php if (!$products): ?>
  <div class="panel empty">Không tìm thấy sản phẩm nào.</div>
<?php else: ?>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Tên sản phẩm</th>
            <th>Giá</th>
            <th>Số lượng</th>
        </tr>

        <?php foreach ($products as $p): ?>
            <tr>
                <td><?= (int)$p['id'] ?></td>
                <td><?= e($p['name']) ?></td>
                <td><?= format_vnd($p['price']) ?></td>
                <td>
                    <?php if ((int)$p['qty'] > 0): ?>
                        <?= (int)$p['qty'] ?>
                    <?php else: ?>
                        <span style="color:red">Hết hàng</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>

    </table>
 
  <?php if ($pages > 1): ?>
    <nav class="pager">
      <?php for ($i = 1; $i <= $pages; $i++): ?>
        <?php $url = 'index.php?' . http_build_query(['q' => $q, 'sort' => $sort, 'page' => $i]); ?>
        <a class="<?= $i === $page ? 'current' : '' ?>" href="<?= e($url) ?>"><?= $i ?></a>
      <?php endfor; ?>
    </nav>
  <?php endif; ?>
<?php endif; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
