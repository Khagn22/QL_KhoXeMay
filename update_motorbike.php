<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id     = $_POST['id'];
    $name   = $_POST['name'];
    $brand  = $_POST['brand'];
    $type   = $_POST['type'];
    $year   = $_POST['year'];
    $color  = $_POST['color'];
    $engine = $_POST['engine'];
    $price  = $_POST['price'];
    $stock  = $_POST['stock'];
    $sold   = $_POST['sold'];

    $xml = simplexml_load_file("motorbikes.xml");

    foreach ($xml->motorbikes->motorbike as $m) {
        if ((string)$m['id'] === $id) {
            $m->name   = $name;
            $m->brand  = $brand;
            $m->type   = $type;
            $m->year   = $year;
            $m->color  = $color;
            $m->engine = $engine;
            $m->price  = $price;
            $m->stock  = $stock;
            $m->sold   = $sold;
            break;
        }
    }

    $xml->asXML("motorbikes.xml");
    header("Location: list_motorbikes.php");
    exit;
}
?>
