<?php
$keyword  = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$minPrice = isset($_GET['minPrice']) ? $_GET['minPrice'] : '';
$maxPrice = isset($_GET['maxPrice']) ? $_GET['maxPrice'] : '';

$xml = simplexml_load_file("motorbikes.xml");
$motorbikes = $xml->motorbikes->motorbike;

$result = [];
if ($keyword !== '' || $minPrice !== '' || $maxPrice !== '') {
    foreach ($motorbikes as $m) {
        $ok = true;

        // Tìm theo tên, hãng, loại
        if ($keyword !== '') {
            $kw = mb_strtolower($keyword, 'UTF-8');
            $name  = mb_strtolower($m->name, 'UTF-8');
            $brand = mb_strtolower($m->brand, 'UTF-8');
            $type  = mb_strtolower($m->type, 'UTF-8');

            if (mb_strpos($name, $kw) === false &&
                mb_strpos($brand, $kw) === false &&
                mb_strpos($type, $kw) === false) {
                $ok = false;
            }
        }

        $price = (float)$m->price;

        if ($minPrice !== '' && $price < (float)$minPrice) $ok = false;
        if ($maxPrice !== '' && $price > (float)$maxPrice) $ok = false;

        if ($ok) $result[] = $m;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tìm kiếm xe máy</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Tìm kiếm xe máy</h1>

    <div class="nav">
        <a href="index.php">🏠 Trang chủ</a>
        <a href="list_motorbikes.php">📄 Danh sách xe</a>
    </div>

    <form method="get" action="search_motorbike.php">
        <label>Từ khóa (tên, hãng, loại)</label>
        <input type="text" name="keyword" value="<?= htmlspecialchars($keyword); ?>">

        <label>Giá từ (VND)</label>
        <input type="number" name="minPrice" value="<?= htmlspecialchars($minPrice); ?>">

        <label>Giá đến (VND)</label>
        <input type="number" name="maxPrice" value="<?= htmlspecialchars($maxPrice); ?>">

        <br><br>
        <button type="submit">Tìm kiếm</button>
    </form>

    <br>
    <?php if ($keyword !== '' || $minPrice !== '' || $maxPrice !== ''): ?>
        <h3>Kết quả tìm kiếm</h3>

        <?php if (count($result) === 0): ?>
            <p>Không tìm thấy xe phù hợp.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>Mã xe</th>
                    <th>Tên xe</th>
                    <th>Hãng</th>
                    <th>Loại</th>
                    <th>Giá</th>
                    <th>Tồn kho</th>
                </tr>
                <?php foreach ($result as $m): ?>
                    <tr>
                        <td><?= $m['id']; ?></td>
                        <td><?= $m->name; ?></td>
                        <td><?= $m->brand; ?></td>
                        <td><?= $m->type; ?></td>
                        <td><?= number_format((float)$m->price); ?></td>
                        <td><?= $m->stock; ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    <?php endif; ?>
</div>
</body>
</html>
