<?php
// Giai đoạn 1: kiểm tra kết nối PDO. Xoá file này khi đưa lên server thật.
require __DIR__ . '/lib/bootstrap.php';
 
$version  = $pdo->query('SELECT VERSION()')->fetchColumn();
$products = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$users    = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kiểm tra kết nối Database</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f5fa;
            color: #212529;
        }

        .container {
            max-width: 480px;
            margin: 85px auto;
            padding: 30px 16px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        }

        h2 {
            font-size: 23px;
            margin: 0 0 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        td {
            padding: 12px 10px;
            border-bottom: 1px solid #e5e7eb;
        }

        td:first-child {
            width: 45%;
            background: #f8f9fa;
            color: #6c757d;
            font-weight: bold;
        }

        td:last-child {
            color: #212529;
        }

        .button {
            display: inline-block;
            margin-top: 20px;
            padding: 11px 18px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
        }

        .button:hover {
            background: #1d4ed8;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>✅ Kết nối PDO thành công</h2>

    <table>
        <tr>
            <td>Driver</td>
            <td>mysql</td>
        </tr>

        <tr>
            <td>Server version</td>
            <td><?= htmlspecialchars((string)$version) ?></td>
        </tr>

        <tr>
            <td>Database</td>
            <td><?= htmlspecialchars($config['db']['name']) ?></td>
        </tr>

        <tr>
            <td>Số sản phẩm</td>
            <td><?= $products ?></td>
        </tr>

        <tr>
            <td>Số người dùng</td>
            <td><?= $users ?></td>
        </tr>
    </table>

    <a href="index.php" class="button">Về trang chủ</a>

</div>

</body>
</html>
