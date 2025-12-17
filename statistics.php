<?php
$xml = simplexml_load_file("motorbikes.xml");
$motorbikes = $xml->motorbikes->motorbike;

$totalStock = 0;
$totalSold = 0;
$inventoryValue = 0;   // giá trị kho
$revenue = 0;          // doanh thu ước tính = sold * price
$avgDaysInKho = 0;     // thời gian lưu kho trung bình
$totalDaysInKho = 0;

$brandStats = [];      // [brand => ['stock' => ..., 'sold' => ...]]

foreach ($motorbikes as $m) {
    $price = (float)$m->price;
    $stock = (int)$m->stock;
    $sold  = (int)$m->sold;
    $brand = (string)$m->brand;
    $dateAdded = (string)$m->date_added;

    $totalStock += $stock;
    $totalSold  += $sold;

    $inventoryValue += $stock * $price;
    $revenue        += $sold * $price;

    // Tính thời gian lưu kho trung bình
    if (!empty($dateAdded)) {
        $addedTime = strtotime($dateAdded);
        $daysInKho = (time() - $addedTime) / (60 * 60 * 24);
        $totalDaysInKho += $daysInKho;
    }

    if (!isset($brandStats[$brand])) {
        $brandStats[$brand] = ['stock' => 0, 'sold' => 0];
    }
    $brandStats[$brand]['stock'] += $stock;
    $brandStats[$brand]['sold']  += $sold;
}

$avgDaysInKho = count($motorbikes) > 0 ? $totalDaysInKho / count($motorbikes) : 0;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thống kê kho - Cửa hàng xe máy</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
        }
        .stat-card h3 {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }
        .stat-card p {
            margin: 5px 0 0 0;
            opacity: 0.9;
        }
        .stat-card.full {
            grid-column: 1 / -1;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>📊 Thống kê cửa hàng xe máy</h1>

    <div class="nav">
        <a href="index.php">🏠 Trang chủ</a>
        <a href="list_motorbikes.php">📄 Danh sách xe</a>
        <a href="warehouse.php">🏗️ Quản lý kho</a>
    </div>

    <h2>📈 Tổng quan kho hàng</h2>
    <div class="stats-grid">
        <div class="stat-card">
            <h3><?= $totalStock; ?></h3>
            <p>Tổng số xe đang tồn kho</p>
        </div>
        <div class="stat-card">
            <h3><?= $totalSold; ?></h3>
            <p>Tổng số xe đã bán</p>
        </div>
        <div class="stat-card">
            <h3><?= number_format($inventoryValue); ?> VND</h3>
            <p>Giá trị kho (ước tính)</p>
        </div>
        <div class="stat-card">
            <h3><?= number_format($revenue); ?> VND</h3>
            <p>Doanh thu (ước tính)</p>
        </div>
        <div class="stat-card full">
            <h3><?= round($avgDaysInKho); ?> ngày</h3>
            <p>Thời gian lưu kho trung bình (<?= round($avgDaysInKho / 30, 1); ?> tháng)</p>
        </div>
    </div>

    <div class="box">
        <h2>📉 Thống kê theo hãng</h2>
        <table>
            <tr>
                <th>Hãng</th>
                <th>Tồn kho</th>
                <th>Đã bán</th>
                <th>Tổng cộng</th>
                <th>Tỷ lệ bán (%)</th>
                <th>Giá trị kho</th>
            </tr>
            <?php foreach ($brandStats as $brand => $st): ?>
                <?php 
                    $total = $st['stock'] + $st['sold'];
                    $rate = $total > 0 ? round($st['sold'] / $total * 100) : 0;
                    
                    // Tính giá trị kho theo hãng
                    $brandInventoryValue = 0;
                    foreach ($motorbikes as $m) {
                        if ($m->brand == $brand) {
                            $brandInventoryValue += (int)$m->stock * (float)$m->price;
                        }
                    }
                ?>
                <tr>
                    <td><strong><?= htmlspecialchars($brand); ?></strong></td>
                    <td><?= $st['stock']; ?></td>
                    <td><?= $st['sold']; ?></td>
                    <td><?= $total; ?></td>
                    <td><?= $rate; ?>%</td>
                    <td><?= number_format($brandInventoryValue); ?> VND</td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="box">
        <h2>🏆 Top thông tin chi tiết</h2>
        <table>
            <tr>
                <th>Mã xe</th>
                <th>Tên xe</th>
                <th>Hãng</th>
                <th>Tồn kho</th>
                <th>Đã bán</th>
                <th>Ngày nhập</th>
                <th>Thời gian lưu</th>
                <th>Giá trị kho</th>
            </tr>
            <?php foreach ($motorbikes as $m): ?>
                <?php 
                    $mStock = (int)$m->stock;
                    $mSold = (int)$m->sold;
                    $mPrice = (float)$m->price;
                    $mDateAdded = (string)$m->date_added;
                    $mDaysInKho = 0;
                    if (!empty($mDateAdded)) {
                        $addedTime = strtotime($mDateAdded);
                        $mDaysInKho = round((time() - $addedTime) / (60 * 60 * 24));
                    }
                ?>
                <tr>
                    <td><?= $m['id']; ?></td>
                    <td><?= $m->name; ?></td>
                    <td><?= $m->brand; ?></td>
                    <td><?= $mStock; ?></td>
                    <td><?= $mSold; ?></td>
                    <td><?= $mDateAdded; ?></td>
                    <td><?= $mDaysInKho; ?> ngày</td>
                    <td><?= number_format($mStock * $mPrice); ?> VND</td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="box">
        <h2>📌 Ghi chú</h2>
        <p><strong>Giá trị kho:</strong> Số lượng tồn kho × Giá bán của từng xe</p>
        <p><strong>Doanh thu ước tính:</strong> Số lượng đã bán × Giá bán của từng xe</p>
        <p><strong>Thời gian lưu kho trung bình:</strong> Thời gian từ ngày nhập kho đến ngày hiện tại</p>
        <p><strong>Tỷ lệ bán:</strong> (Số bán / (Số bán + Tồn kho)) × 100%</p>
    </div>
</div>
</body>
</html>
