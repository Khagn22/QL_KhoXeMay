<?php
$xml = simplexml_load_file("motorbikes.xml");
$motorbikes = $xml->motorbikes->motorbike;

$totalInKho = 0;
$totalDaBan = 0;
$longestInKho = 0;
$oldestMotorbike = null;

foreach ($motorbikes as $m) {
    $stock = (int)$m->stock;
    $sold = (int)$m->sold;
    $dateAdded = (string)$m->date_added;
    
    $totalInKho += $stock;
    $totalDaBan += $sold;
    
    // Tính thời gian lưu kho
    if (!empty($dateAdded)) {
        $addedTime = strtotime($dateAdded);
        $daysInKho = (time() - $addedTime) / (60 * 60 * 24);
        
        if ($daysInKho > $longestInKho) {
            $longestInKho = $daysInKho;
            $oldestMotorbike = $m;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Kho - Cửa hàng Xe Máy</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .warehouse-stats {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 15px;
            margin-bottom: 30px;
        }
        .stat-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }
        .stat-box h3 {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
        }
        .stat-box p {
            margin: 5px 0 0 0;
            opacity: 0.9;
        }
        .inventory-table {
            width: 100%;
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>🏗️ Quản Lý Kho Cửa Hàng Xe Máy</h1>

    <div class="nav">
        <a href="index.php">🏠 Trang chủ</a>
        <a href="list_motorbikes.php">📄 Danh sách xe</a>
        <a href="add_motorbike.php">📦 Nhập xe</a>
        <a href="sell_motorbike.php">🛵 Bán xe</a>
        <a href="statistics.php">📊 Thống kê</a>
    </div>

    <h2>📊 Tổng Quan Kho Hàng</h2>
    
    <div class="warehouse-stats">
        <div class="stat-box">
            <h3><?= $totalInKho; ?></h3>
            <p>Chiếc xe trong kho</p>
        </div>
        <div class="stat-box">
            <h3><?= $totalDaBan; ?></h3>
            <p>Chiếc xe đã bán</p>
        </div>
        <div class="stat-box">
            <h3><?= count($motorbikes); ?></h3>
            <p>Mã xe máy</p>
        </div>
    </div>

    <h2>⏱️ Xe Lưu Kho Lâu Nhất</h2>
    <?php if ($oldestMotorbike): ?>
        <table class="inventory-table">
            <tr>
                <th>Mã xe</th>
                <th>Tên xe</th>
                <th>Ngày nhập</th>
                <th>Thời gian lưu kho</th>
                <th>Số ngày</th>
                <th>Hành động</th>
            </tr>
            <tr>
                <td><?= $oldestMotorbike['id']; ?></td>
                <td><?= $oldestMotorbike->name; ?></td>
                <td><?= $oldestMotorbike->date_added; ?></td>
                <td><?= round($longestInKho); ?> ngày</td>
                <td><?= round($longestInKho / 30, 1); ?> tháng</td>
                <td>
                    <a href="warehouse_detail.php?id=<?= $oldestMotorbike['id']; ?>">Xem chi tiết</a>
                </td>
            </tr>
        </table>
    <?php endif; ?>

    <h2>📦 Tình Hình Tồn Kho Chi Tiết</h2>
    <table>
        <tr>
            <th>Mã xe</th>
            <th>Tên xe</th>
            <th>Hãng</th>
            <th>Giá (VND)</th>
            <th>Tồn kho</th>
            <th>Đã bán</th>
            <th>Ngày nhập</th>
            <th>Thời gian lưu</th>
            <th>Hành động</th>
        </tr>
        <?php foreach ($motorbikes as $m): ?>
            <?php
                $stock = (int)$m->stock;
                $dateAdded = (string)$m->date_added;
                $daysInKho = 0;
                if (!empty($dateAdded)) {
                    $addedTime = strtotime($dateAdded);
                    $daysInKho = round((time() - $addedTime) / (60 * 60 * 24));
                }
            ?>
            <tr style="background-color: <?= $stock == 0 ? '#ffebee' : ($stock < 3 ? '#fff3e0' : '#e8f5e9'); ?>;">
                <td><?= $m['id']; ?></td>
                <td><?= $m->name; ?></td>
                <td><?= $m->brand; ?></td>
                <td><?= number_format((float)$m->price); ?></td>
                <td><strong><?= $stock; ?></strong></td>
                <td><?= $m->sold; ?></td>
                <td><?= $dateAdded; ?></td>
                <td><?= $daysInKho; ?> ngày</td>
                <td>
                    <a href="warehouse_detail.php?id=<?= $m['id']; ?>">👁️ Xem</a> |
                    <a href="sell_motorbike.php?id=<?= $m['id']; ?>">💰 Bán</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <div class="box" style="margin-top: 20px; background-color: #f0f8ff; border-left: 5px solid #2196F3;">
        <h3>📌 Ghi Chú Màu Sắc</h3>
        <p>🔴 Đỏ: Hết tồn kho (0 chiếc)</p>
        <p>🟠 Cam: Sắp hết (1-2 chiếc)</p>
        <p>🟢 Xanh: Còn hàng đủ (3 chiếc trở lên)</p>
    </div>
</div>
</body>
</html>
