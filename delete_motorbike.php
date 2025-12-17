<?php
if (!isset($_GET['id'])) die("Thiếu id xe");
$id = $_GET['id'];

$xml = simplexml_load_file("motorbikes.xml");
$indexToRemove = -1;

foreach ($xml->motorbikes->motorbike as $index => $m) {
    if ((string)$m['id'] === $id) {
        $indexToRemove = $index;
        break;
    }
}

if ($indexToRemove >= 0) {
    unset($xml->motorbikes->motorbike[$indexToRemove]);
    $xml->asXML("motorbikes.xml");
}

header("Location: list_motorbikes.php");
exit;
?>
