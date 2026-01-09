<?php
require_once __DIR__ . '/database.php';

function simpanTransaksi(){
    global $conn;

    if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])){
        return false;
    }

    $user_id = $_SESSION['user']['id'];
    $total = 0;

    foreach($_SESSION['cart'] as $item){
        $total += $item['subtotal'];
    }

    // insert transaksi
    mysqli_query($conn,
        "INSERT INTO transaksi (user_id, total)
         VALUES ($user_id, $total)"
    );

    $transaksi_id = mysqli_insert_id($conn);

    // insert detail
    foreach($_SESSION['cart'] as $item){
        mysqli_query($conn,
            "INSERT INTO transaksi_detail
            (transaksi_id, menu_id, jumlah, harga, subtotal)
            VALUES (
                $transaksi_id,
                {$item['id']},
                {$item['jumlah']},
                {$item['harga']},
                {$item['subtotal']}
            )"
        );
    }

    unset($_SESSION['cart']);
    return true;
}

function getAllTransaksi(){
    return query("
        SELECT t.id, t.tanggal, t.total, u.nama
        FROM transaksi t
        JOIN users u ON t.user_id = u.id
        ORDER BY t.id DESC
    ");
}

function getDetailTransaksi($transaksi_id){
    return query("
        SELECT m.nama_menu, td.jumlah, td.harga, td.subtotal
        FROM transaksi_detail td
        JOIN menu m ON td.menu_id = m.id
        WHERE td.transaksi_id = $transaksi_id
    ");
}
