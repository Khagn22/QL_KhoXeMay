<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = $_POST['name'];
    $brand  = $_POST['brand'];
    $type   = $_POST['type'];
    $year   = $_POST['year'];
    $color  = $_POST['color'];
    $engine = $_POST['engine'];
    $price  = $_POST['price'];
    $stock  = (int)$_POST['stock'];
    $date_added = $_POST['date_added'];

    // Xử lý upload hình ảnh
    $image_filename = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        // Kiểm tra định dạng file
        if (!in_array($file_ext, $allowed)) {
            die("❌ Định dạng file không hợp lệ. Chỉ chấp nhận: JPG, PNG, GIF");
        }
        
        // Kiểm tra kích thước file (tối đa 5MB)
        if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            die("❌ Kích thước file quá lớn. Tối đa 5MB");
        }
        
        // Tạo tên file duy nhất
        $image_filename = 'XM_' . time() . '_' . uniqid() . '.' . $file_ext;
        $upload_path = 'images/' . $image_filename;
        
        // Upload file
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
            die("❌ Lỗi khi upload hình ảnh");
        }
    } else {
        die("❌ Vui lòng chọn hình ảnh");
    }

    $xml = simplexml_load_file("motorbikes.xml");
    $motorbikes = $xml->motorbikes->motorbike;

    // Tạo mã xe mới: XM + số thứ tự
    $newNumber = count($motorbikes) + 1;
    $newId = "XM" . str_pad($newNumber, 3, "0", STR_PAD_LEFT);

    $new = $xml->motorbikes->addChild("motorbike");
    $new->addAttribute("id", $newId);
    $new->addChild("name", $name);
    $new->addChild("brand", $brand);
    $new->addChild("type", $type);
    $new->addChild("year", $year);
    $new->addChild("color", $color);
    $new->addChild("engine", $engine);
    $new->addChild("price", $price);
    $new->addChild("stock", $stock);
    $new->addChild("sold", 0);
    $new->addChild("date_added", $date_added);
    $new->addChild("last_sold_date", "");
    $new->addChild("image", $image_filename);
    
    // Tạo lịch sử nhập
    $purchase_history = $new->addChild("purchase_history");
    $entry = $purchase_history->addChild("entry");
    $entry->addChild("date", $date_added);
    $entry->addChild("quantity", $stock);
    $entry->addChild("type", "nhap");
    
    // Tạo lịch sử bán (rỗng)
    $sale_history = $new->addChild("sale_history");

    $xml->asXML("motorbikes.xml");
    header("Location: list_motorbikes.php?msg=Nhập xe thành công! Xe: " . $name);
    exit;
}
?>
