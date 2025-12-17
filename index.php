<?php
$xml = simplexml_load_file("motorbikes.xml");
$motorbikes = $xml->motorbikes->motorbike;

// Tính toán thống kê chung
$totalStock = 0;
$totalSold = 0;
$totalInventoryValue = 0;

foreach ($motorbikes as $m) {
    $totalStock += (int)$m->stock;
    $totalSold += (int)$m->sold;
    $totalInventoryValue += (int)$m->stock * (float)$m->price;
}

// Mảng icon cho các loại xe
$typeIcons = [
    'Scooter' => '🛴',
    'Underbone' => '🏍️',
    'Sport' => '🏁',
    'Cruiser' => '🚲',
    'Adventure' => '🗻',
    'Naked' => '⚡'
];

// Mảng màu cho các hãng
$brandColors = [
    'Honda' => '#FF6B35',
    'Yamaha' => '#1E90FF',
    'Suzuki' => '#32CD32',
    'Kawasaki' => '#228B22',
    'KTM' => '#FF8C00',
    'BMW' => '#4169E1'
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản Lý Kho Cửa Hàng Xe Máy</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="header-section">
        <h1>🏪 Quản Lý Kho Cửa Hàng Xe Máy</h1>
        <p class="subtitle">Hệ thống quản lý kho hàng toàn diện với theo dõi ngày nhập/xuất</p>
    </div>

    <div class="nav">
        <a href="list_motorbikes.php">📄 Danh sách xe máy</a>
        <a href="add_motorbike.php">📦 Nhập xe vào kho</a>
        <a href="warehouse.php">🏗️ Quản lý kho</a>
        <a href="sell_motorbike.php">🛵 Bán xe</a>
        <a href="search_motorbike.php">🔍 Tìm kiếm xe</a>
        <a href="statistics.php">📊 Thống kê kho</a>
    </div>

    <!-- STATS OVERVIEW -->
    <div class="stats-overview">
        <div class="stat-overview-card">
            <div class="stat-icon">📦</div>
            <h3><?= $totalStock; ?></h3>
            <p>Xe Còn Tồn Kho</p>
        </div>
        <div class="stat-overview-card">
            <div class="stat-icon">💰</div>
            <h3><?= $totalSold; ?></h3>
            <p>Xe Đã Bán</p>
        </div>
        <div class="stat-overview-card">
            <div class="stat-icon">💵</div>
            <h3><?= number_format($totalInventoryValue / 1000000, 1); ?>M</h3>
            <p>Giá Trị Kho</p>
        </div>
        <div class="stat-overview-card">
            <div class="stat-icon">🚗</div>
            <h3><?= count($motorbikes); ?></h3>
            <p>Mã Xe Máy</p>
        </div>
    </div>

    <!-- MOTORBIKE CARDS SECTION -->
    <h2 style="margin-top: 50px;">🏍️ Danh Sách Xe Máy Trong Kho</h2>
    <div class="motorbikes-grid">
        <?php foreach ($motorbikes as $m): ?>
            <?php
                $stock = (int)$m->stock;
                $sold = (int)$m->sold;
                $price = (float)$m->price;
                $brand = (string)$m->brand;
                $type = (string)$m->type;
                $id = (string)$m['id'];
                $name = (string)$m->name;
                
                $typeIcon = isset($typeIcons[$type]) ? $typeIcons[$type] : '🏍️';
                $brandColor = isset($brandColors[$brand]) ? $brandColors[$brand] : '#667eea';
                $revenue = $sold * $price;
                
                // Xác định trạng thái kho
                $status = '';
                $statusColor = '';
                if ($stock == 0) {
                    $status = 'Hết hàng';
                    $statusColor = '#f44336';
                } elseif ($stock < 3) {
                    $status = 'Sắp hết';
                    $statusColor = '#ff9800';
                } else {
                    $status = 'Còn hàng';
                    $statusColor = '#4CAF50';
                }
            ?>
            <div class="motorbike-card" style="--brand-color: <?= $brandColor; ?>">
                <!-- Card Header với Image Placeholder -->
                <div class="card-image">
                    <?php if (!empty($m->image)): ?>
                        <img src="images/<?= $m->image; ?>" alt="<?= $name; ?>" class="card-image-real">
                    <?php else: ?>
                        <div class="image-placeholder"><?= $typeIcon; ?></div>
                    <?php endif; ?>
                    <div class="card-badge" style="background-color: <?= $statusColor; ?>;"><?= $status; ?></div>
                    <div class="card-brand"><?= $brand; ?></div>
                </div>

                <!-- Card Body -->
                <div class="card-body">
                    <h3 class="card-title"><?= $name; ?></h3>
                    <p class="card-type"><?= $type; ?> • <?= $m->year; ?></p>

                    <!-- Stats Grid -->
                    <div class="card-stats">
                        <div class="stat-item">
                            <span class="stat-label">Tồn Kho</span>
                            <span class="stat-value"><?= $stock; ?> <small>chiếc</small></span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Đã Bán</span>
                            <span class="stat-value"><?= $sold; ?> <small>chiếc</small></span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Giá</span>
                            <span class="stat-value"><?= number_format($price / 1000000, 1); ?>M</span>
                        </div>
                    </div>

                    <!-- Revenue -->
                    <div class="card-revenue">
                        <strong>Doanh Thu:</strong> <?= number_format($revenue); ?> VND
                    </div>

                    <!-- Date Info -->
                    <div class="card-dates">
                        <div class="date-item">
                            <span>📥</span> <?= !empty($m->date_added) ? $m->date_added : 'N/A'; ?>
                        </div>
                        <div class="date-item">
                            <span>📤</span> <?= !empty($m->last_sold_date) ? $m->last_sold_date : '---'; ?>
                        </div>
                    </div>
                </div>

                <!-- Card Footer - Action Buttons -->
                <div class="card-footer">
                    <a href="warehouse_detail.php?id=<?= $id; ?>" class="btn-detail">📋 Chi Tiết</a>
                    <a href="sell_motorbike.php?id=<?= $id; ?>" class="btn-sell">💰 Bán</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- QUICK INFO SECTION -->
    <div class="box" style="margin-top: 50px;">
        <h2>📋 Chức Năng Chính</h2>
        <div class="features-grid">
            <div class="feature-item">
                <span class="feature-icon">✅</span>
                <div>
                    <strong>Quản Lý Danh Sách Xe</strong>
                    <p>Thêm, sửa, xóa xe máy từ kho hàng</p>
                </div>
            </div>
            <div class="feature-item">
                <span class="feature-icon">📦</span>
                <div>
                    <strong>Quản Lý Tồn Kho</strong>
                    <p>Theo dõi số lượng còn và đã bán</p>
                </div>
            </div>
            <div class="feature-item">
                <span class="feature-icon">📅</span>
                <div>
                    <strong>Theo Dõi Ngày Nhập/Xuất</strong>
                    <p>Ghi lại khi xe vào và ra khỏi kho</p>
                </div>
            </div>
            <div class="feature-item">
                <span class="feature-icon">📊</span>
                <div>
                    <strong>Thống Kê Chi Tiết</strong>
                    <p>Báo cáo kho hàng, doanh thu, giá trị kho</p>
                </div>
            </div>
            <div class="feature-item">
                <span class="feature-icon">🔍</span>
                <div>
                    <strong>Tìm Kiếm Nâng Cao</strong>
                    <p>Tìm theo tên, hãng, loại, khoảng giá</p>
                </div>
            </div>
            <div class="feature-item">
                <span class="feature-icon">📜</span>
                <div>
                    <strong>Lịch Sử Chi Tiết</strong>
                    <p>Xem toàn bộ lịch sử nhập/xuất từng xe</p>
                </div>
            </div>
        </div>
    </div>

    <!-- GUIDE SECTION -->
    <div class="box" style="background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%); margin-top: 30px;">
        <h2>ℹ️ Hướng Dẫn Sử Dụng</h2>
        <div class="guide-grid">
            <div class="guide-item">
                <div class="guide-number">1️⃣</div>
                <h4>Nhập Xe Vào Kho</h4>
                <p>Sử dụng "Nhập xe vào kho" để thêm xe mới và ghi lại ngày nhập kho</p>
            </div>
            <div class="guide-item">
                <div class="guide-number">2️⃣</div>
                <h4>Bán Xe</h4>
                <p>Sử dụng "Bán xe" để cập nhật tồn kho, ghi nhận ngày xuất và tên khách hàng</p>
            </div>
            <div class="guide-item">
                <div class="guide-number">3️⃣</div>
                <h4>Xem Chi Tiết</h4>
                <p>Nhấn "Chi Tiết" trên từng xe để xem lịch sử nhập/xuất chi tiết</p>
            </div>
            <div class="guide-item">
                <div class="guide-number">4️⃣</div>
                <h4>Quản Lý Kho</h4>
                <p>Vào "Quản lý kho" để xem tổng quan tình hình kho hàng</p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
