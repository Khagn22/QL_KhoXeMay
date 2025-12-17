<?php
$xml = simplexml_load_file("motorbikes.xml");
$motorbikes = $xml->motorbikes->motorbike;

$selectedId = isset($_GET['id']) ? $_GET['id'] : '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bán xe - Quản lý kho</title>
    <link rel="stylesheet" href="style.css">
    <script>
        // Dữ liệu xe được lưu từ PHP
        const motorbikes = {
            <?php foreach ($motorbikes as $m): ?>
                '<?= $m['id']; ?>': { price: <?= $m->price; ?>, stock: <?= $m->stock; ?> },
            <?php endforeach; ?>
        };

        function updatePrice() {
            const selectElement = document.querySelector('select[name="id"]');
            const selectedId = selectElement ? selectElement.value : '';
            const priceDisplay = document.getElementById('price-display');
            const stockDisplay = document.getElementById('stock-display');
            const quantityInput = document.querySelector('input[name="quantity"]');
            const submitButton = document.querySelector('button[type="submit"]');

            // Kiểm tra xem các element có tồn tại không
            if (!priceDisplay || !stockDisplay || !quantityInput) {
                return;
            }

            if (selectedId && motorbikes[selectedId]) {
                const bike = motorbikes[selectedId];
                priceDisplay.textContent = new Intl.NumberFormat('vi-VN').format(bike.price) + ' VND';
                stockDisplay.textContent = bike.stock + ' chiếc';
                quantityInput.max = bike.stock;
                quantityInput.value = Math.min(1, bike.stock);
                
                // Cảnh báo nếu hết hàng
                if (bike.stock === 0) {
                    stockDisplay.style.color = '#f44336';
                    stockDisplay.textContent = '0 chiếc (HẾT HÀNG)';
                    if (submitButton) submitButton.disabled = true;
                } else if (bike.stock < 3) {
                    stockDisplay.style.color = '#ff9800';
                    if (submitButton) submitButton.disabled = false;
                } else {
                    stockDisplay.style.color = '#4CAF50';
                    if (submitButton) submitButton.disabled = false;
                }
            } else {
                priceDisplay.textContent = '---';
                stockDisplay.textContent = '---';
                if (submitButton) submitButton.disabled = true;
            }
        }

        // Gọi hàm khi trang load xong
        document.addEventListener('DOMContentLoaded', function() {
            updatePrice();
        });
    </script>
</head>
<body>
<div class="container">
    <h1>🛵 Bán xe máy (Xuất kho)</h1>

    <div class="nav">
        <a href="index.php">🏠 Trang chủ</a>
        <a href="list_motorbikes.php">📄 Danh sách xe</a>
        <a href="warehouse.php">🏗️ Quản lý kho</a>
    </div>

    <form method="post" action="sell_motorbike_process.php">
        <label>Chọn xe để bán</label>
        <select name="id" required onchange="updatePrice()">
            <option value="">-- Chọn xe --</option>
            <?php foreach ($motorbikes as $m): ?>
                <option value="<?= $m['id']; ?>"
                    <?= ($selectedId == $m['id']) ? 'selected' : ''; ?>>
                    <?= $m['id'] . " - " . $m->name . " | Giá: " . number_format((float)$m->price) . " VND | Tồn: " . (int)$m->stock; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <div class="info-box">
            <div class="info-item">
                <strong>Giá bán:</strong> <span id="price-display">---</span>
            </div>
            <div class="info-item">
                <strong>Tồn kho:</strong> <span id="stock-display">---</span>
            </div>
        </div>

        <label>Số lượng bán</label>
        <input type="number" name="quantity" min="1" value="1" required>

        <label>Mã số khung xe</label>
        <input type="text" name="customer_name" placeholder="Nhập mã số khung xe" required>

        <label>Ngày bán (Ngày xuất kho)</label>
        <input type="date" name="sale_date" value="<?= date('Y-m-d'); ?>" required>

        <label>Ghi chú</label>
        <textarea name="notes" placeholder="Ghi chú thêm (tuỳ chọn)"></textarea>

        <br><br>
        <button type="submit">✅ Xác nhận bán</button>
    </form>
</div>
</body>
</html>
