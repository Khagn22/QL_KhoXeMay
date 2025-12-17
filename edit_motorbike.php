<?php
if (!isset($_GET['id'])) die("Thiếu id xe");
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
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa thông tin xe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Sửa xe: <?= $id; ?></h1>

    <div class="nav">
        <a href="index.php">🏠 Trang chủ</a>
        <a href="list_motorbikes.php">📄 Danh sách xe</a>
    </div>

    <form method="post" action="update_motorbike.php">
        <input type="hidden" name="id" value="<?= $id; ?>">

        <label>Tên xe</label>
        <input type="text" name="name" value="<?= $target->name; ?>" required>

        <label>Hãng</label>
        <input type="text" name="brand" value="<?= $target->brand; ?>" required>

        <label>Loại</label>
        <input type="text" name="type" value="<?= $target->type; ?>" required>

        <label>Năm</label>
        <input type="number" name="year" value="<?= $target->year; ?>" required>

        <label>Màu sắc</label>
        <input type="text" name="color" value="<?= $target->color; ?>" required>

        <label>Dung tích (cc)</label>
        <input type="number" name="engine" value="<?= $target->engine; ?>" required>

        <label>Giá (VND)</label>
        <input type="number" name="price" value="<?= $target->price; ?>" required>

        <label>Tồn kho</label>
        <input type="number" name="stock" value="<?= $target->stock; ?>" required>

        <label>Đã bán</label>
        <input type="number" name="sold" value="<?= $target->sold; ?>" required>

        <br><br>
        <button type="submit">Cập nhật</button>
    </form>
</div>
</body>
</html>
