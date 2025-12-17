<?php
$xml = simplexml_load_file("motorbikes.xml");
$motorbikes = $xml->motorbikes->motorbike;
$msg = isset($_GET['msg']) ? $_GET['msg'] : '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách xe máy - Quản lý kho</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>📄 Danh sách xe máy trong kho</h1>

    <div class="nav">
        <a href="index.php">🏠 Trang chủ</a>
        <a href="add_motorbike.php">📦 Nhập xe mới</a>
        <a href="warehouse.php">🏗️ Quản lý kho</a>
        <a href="sell_motorbike.php">🛵 Bán xe</a>
    </div>

    <?php if (!empty($msg)): ?>
        <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
            ✅ <?= htmlspecialchars($msg); ?>
        </div>
    <?php endif; ?>

    <table>
        <tr>
            <th>Mã xe</th>
            <th>Hình ảnh</th>
            <th>Tên xe</th>
            <th>Hãng</th>
            <th>Loại</th>
            <th>Năm</th>
            <th>Giá (VND)</th>
            <th>Tồn kho</th>
            <th>Đã bán</th>
            <th>Ngày nhập</th>
            <th>Ngày bán cuối</th>
            <th>Hành động</th>
        </tr>
        <?php foreach ($motorbikes as $m): ?>
            <tr>
                <td><?= $m['id']; ?></td>
                <td>
                    <?php if (!empty($m->image)): ?>
                        <img src="images/<?= $m->image; ?>" alt="<?= $m->name; ?>" style="max-width: 80px; max-height: 80px; border-radius: 8px; object-fit: cover;">
                    <?php else: ?>
                        <span style="color: #999;">Không có ảnh</span>
                    <?php endif; ?>
                </td>
                <td><?= $m->name; ?></td>
                <td><?= $m->brand; ?></td>
                <td><?= $m->type; ?></td>
                <td><?= $m->year; ?></td>
                <td><?= number_format((float)$m->price); ?></td>
                <td><strong><?= $m->stock; ?></strong></td>
                <td><?= $m->sold; ?></td>
                <td><?= !empty($m->date_added) ? $m->date_added : 'N/A'; ?></td>
                <td><?= !empty($m->last_sold_date) ? $m->last_sold_date : '---'; ?></td>
                <td>
                    <a href="warehouse_detail.php?id=<?= $m['id']; ?>">📋 Chi tiết</a> |
                    <a href="edit_motorbike.php?id=<?= $m['id']; ?>">✏️ Sửa</a> |
                    <a href="sell_motorbike.php?id=<?= $m['id']; ?>">💰 Bán</a> |
                    <a href="delete_motorbike.php?id=<?= $m['id']; ?>" onclick="return confirm('Xóa xe này khỏi kho? Hành động này không thể hoàn tác!');">🗑️ Xóa</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>
