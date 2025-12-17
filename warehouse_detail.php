<?php
if (!isset($_GET['id'])) die("Thiếu mã xe");
$id = $_GET['id'];

$xml = simplexml_load_file("motorbikes.xml");
$target = null;

foreach ($xml->motorbikes->motorbike as $m) {
    if ((string)$m['id'] === $id) {
        $target = $m;
        break;
    }
}
if ($target === null) die("Không tìm thấy xe");

// Tính toán thông tin
$dateAdded = (string)$target->date_added;
$daysInKho = 0;
if (!empty($dateAdded)) {
    $addedTime = strtotime($dateAdded);
    $daysInKho = round((time() - $addedTime) / (60 * 60 * 24));
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết lịch sử xe - <?= $id; ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        .detail-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .detail-header h2 {
            margin: 0 0 10px 0;
        }
        .detail-info {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }
        .info-item {
            background: #f5f5f5;
            padding: 10px;
            border-radius: 5px;
        }
        .info-item strong {
            display: block;
            color: #667eea;
            margin-bottom: 5px;
        }
        .history-section {
            margin-top: 30px;
        }
        .history-section h3 {
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="nav">
        <a href="index.php">🏠 Trang chủ</a>
        <a href="list_motorbikes.php">📄 Danh sách xe</a>
        <a href="warehouse.php">🏗️ Quản lý kho</a>
        <a href="edit_motorbike.php?id=<?= $id; ?>">✏️ Sửa thông tin</a>
    </div>

    <div class="detail-header">
        <h2>📋 Chi Tiết Lịch Sử Xe: <?= $target['id']; ?> - <?= $target->name; ?></h2>
        <p><?= $target->brand; ?> | <?= $target->type; ?> | <?= $target->year; ?></p>
    </div>

    <div class="detail-info">
        <div class="info-item">
            <strong>Giá bán</strong>
            <?= number_format((float)$target->price); ?> VND
        </div>
        <div class="info-item">
            <strong>Tồn kho hiện tại</strong>
            <?= $target->stock; ?> chiếc
        </div>
        <div class="info-item">
            <strong>Tổng đã bán</strong>
            <?= $target->sold; ?> chiếc
        </div>
    </div>

    <div class="detail-info">
        <div class="info-item">
            <strong>Ngày nhập kho</strong>
            <?= !empty($dateAdded) ? $dateAdded : 'N/A'; ?>
        </div>
        <div class="info-item">
            <strong>Thời gian lưu kho</strong>
            <?= $daysInKho; ?> ngày (<?= round($daysInKho / 30, 1); ?> tháng)
        </div>
        <div class="info-item">
            <strong>Ngày bán cuối</strong>
            <?= !empty($target->last_sold_date) ? $target->last_sold_date : 'Chưa bán'; ?>
        </div>
    </div>

    <!-- Lịch sử nhập -->
    <div class="history-section">
        <h3>📥 Lịch Sử Nhập Hàng</h3>
        <?php 
            if (isset($target->purchase_history) && count($target->purchase_history->entry) > 0) {
                $totalNhap = 0;
        ?>
            <table>
                <tr>
                    <th>Ngày nhập</th>
                    <th>Số lượng</th>
                    <th>Loại</th>
                </tr>
                <?php foreach ($target->purchase_history->entry as $entry): ?>
                    <?php $totalNhap += (int)$entry->quantity; ?>
                    <tr>
                        <td><?= $entry->date; ?></td>
                        <td><?= $entry->quantity; ?></td>
                        <td><?= $entry->type; ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr style="background-color: #f0f0f0; font-weight: bold;">
                    <td colspan="1">Tổng nhập</td>
                    <td><?= $totalNhap; ?> chiếc</td>
                    <td>---</td>
                </tr>
            </table>
        <?php } else { ?>
            <p>Không có lịch sử nhập hàng.</p>
        <?php } ?>
    </div>

    <!-- Lịch sử bán -->
    <div class="history-section">
        <h3>📤 Lịch Sử Bán Hàng (Xuất Kho)</h3>
        <?php 
            if (isset($target->sale_history) && count($target->sale_history->entry) > 0) {
                $totalBan = 0;
        ?>
            <table>
                <tr>
                    <th>Ngày bán</th>
                    <th>Số lượng</th>
                    <th>Khách hàng</th>
                    <th>Ghi chú</th>
                </tr>
                <?php foreach ($target->sale_history->entry as $entry): ?>
                    <?php $totalBan += (int)$entry->quantity; ?>
                    <tr>
                        <td><?= $entry->date; ?></td>
                        <td><?= $entry->quantity; ?></td>
                        <td><?= !empty($entry->customer_name) ? $entry->customer_name : '---'; ?></td>
                        <td><?= !empty($entry->notes) ? $entry->notes : '---'; ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr style="background-color: #f0f0f0; font-weight: bold;">
                    <td colspan="1">Tổng bán</td>
                    <td><?= $totalBan; ?> chiếc</td>
                    <td>---</td>
                    <td>---</td>
                </tr>
            </table>
        <?php } else { ?>
            <p>Xe này chưa được bán.</p>
        <?php } ?>
    </div>

    <!-- Thống kê chi tiết -->
    <div class="history-section">
        <h3>📊 Thống Kê Xe Này</h3>
        <table>
            <tr>
                <th>Chỉ tiêu</th>
                <th>Giá trị</th>
            </tr>
            <tr>
                <td>Giá trị kho hiện tại</td>
                <td><?= number_format((float)$target->price * (int)$target->stock); ?> VND</td>
            </tr>
            <tr>
                <td>Doanh thu ước tính</td>
                <td><?= number_format((float)$target->price * (int)$target->sold); ?> VND</td>
            </tr>
            <tr>
                <td>Tỷ lệ bán (Bán/Tổng)</td>
                <td><?php 
                    $total = (int)$target->stock + (int)$target->sold;
                    $rate = $total > 0 ? round((int)$target->sold / $total * 100) : 0;
                    echo $rate . '%';
                ?></td>
            </tr>
        </table>
    </div>

    <div style="margin-top: 20px; text-align: center;">
        <a href="sell_motorbike.php?id=<?= $id; ?>" class="button" style="background-color: #4CAF50; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none;">💰 Bán chiếc xe này</a>
    </div>
</div>
</body>
</html>
