<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Nhập xe vào kho</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>📦 Nhập xe máy vào kho</h1>

    <div class="nav">
        <a href="index.php">🏠 Trang chủ</a>
        <a href="list_motorbikes.php">📄 Danh sách xe</a>
        <a href="warehouse.php">🏗️ Quản lý kho</a>
    </div>

    <form method="post" action="add_motorbike_process.php" enctype="multipart/form-data">
        <label>Tên xe</label>
        <input type="text" name="name" required>

        <label>Hãng (brand)</label>
        <input type="text" name="brand" required>

        <label>Loại (Scooter, Underbone, Sport...)</label>
        <input type="text" name="type" required>

        <label>Năm sản xuất</label>
        <input type="number" name="year" required>

        <label>Màu sắc</label>
        <input type="text" name="color" required>

        <label>Dung tích (cc)</label>
        <input type="number" name="engine" required>

        <label>Giá bán (VND)</label>
        <input type="number" name="price" required>

        <label>Số lượng nhập vào kho</label>
        <input type="number" name="stock" value="1" min="1" required>

        <label>Ngày nhập vào kho</label>
        <input type="date" name="date_added" value="<?= date('Y-m-d'); ?>" required>

        <label>📸 Hình ảnh xe (JPG, PNG, GIF - Tối đa 5MB)</label>
        <input type="file" name="image" accept="image/jpeg,image/png,image/gif" required>

        <div class="form-preview">
            <img id="preview" style="max-width: 200px; max-height: 200px; border-radius: 8px; display: none;">
        </div>

        <br><br>
        <button type="submit">💾 Lưu và nhập vào kho</button>
    </form>

    <script>
        // Preview hình ảnh trước khi upload
        document.querySelector('input[name="image"]').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const preview = document.getElementById('preview');
                    preview.src = event.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</div>
</body>
</html>
