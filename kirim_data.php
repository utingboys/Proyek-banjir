<?php

$jarak = $_GET['jarak'] ?? 0;

if($jarak < 10){
    $status = "BAHAYA BANJIR";
} elseif($jarak < 20){
    $status = "WASPADA";
} else {
    $status = "AMAN";
}

header('Content-Type: application/json');

echo json_encode([
    "jarak" => $jarak,
    "status" => $status
]);
?>
