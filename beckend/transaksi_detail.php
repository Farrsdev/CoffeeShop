<?php
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/transaksi.php';

header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    echo json_encode([]);
    exit;
}

$id = (int) $_GET['id'];
$data = getDetailTransaksi($id);

echo json_encode($data);
