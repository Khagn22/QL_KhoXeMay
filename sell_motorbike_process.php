<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $quantity = (int)$_POST['quantity'];
    $customer_name = $_POST['customer_name'];
    $sale_date = $_POST['sale_date'];
    $notes = isset($_POST['notes']) ? $_POST['notes'] : '';

    $xml = simplexml_load_file("motorbikes.xml");

    foreach ($xml->motorbikes->motorbike as $m) {
        if ((string)$m['id'] === $id) {
            $stock = (int)$m->stock;
            $sold  = (int)$m->sold;

            if ($quantity <= 0) break;

            if ($stock >= $quantity) {
                // Cập nhật số lượng
                $m->stock = $stock - $quantity;
                $m->sold  = $sold + $quantity;
                $m->last_sold_date = $sale_date;
                
                // Thêm vào lịch sử bán
                if (!isset($m->sale_history)) {
                    $m->addChild("sale_history");
                }
                
                $entry = $m->sale_history->addChild("entry");
                $entry->addChild("date", $sale_date);
                $entry->addChild("quantity", $quantity);
                $entry->addChild("customer_name", $customer_name);
                if (!empty($notes)) {
                    $entry->addChild("notes", $notes);
                }
                
                $xml->asXML("motorbikes.xml");
                header("Location: list_motorbikes.php?msg=Bán xe thành công! Ngày xuất: " . $sale_date);
                exit;
            } else {
                // không đủ hàng
                echo "❌ Không đủ tồn kho để bán. Tồn kho hiện tại: " . $stock . " chiếc<br>";
                echo "Yêu cầu bán: " . $quantity . " chiếc<br>";
                echo "<a href='sell_motorbike.php?id=".$id."'>← Quay lại</a>";
                exit;
            }
        }
    }

    header("Location: list_motorbikes.php");
    exit;
}
?>
