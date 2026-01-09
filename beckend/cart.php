<?php
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/crudmenu.php';


function addToCart($menu_id, $jumlah){
    $menu = query("SELECT * FROM menu WHERE id = $menu_id")[0];

    if(!isset($_SESSION['cart'])){
        $_SESSION['cart'] = [];
    }

    foreach($_SESSION['cart'] as $i => $item){
        if($item['id'] == $menu_id){
            $_SESSION['cart'][$i]['jumlah'] += $jumlah;
            $_SESSION['cart'][$i]['subtotal'] =
                $_SESSION['cart'][$i]['jumlah'] * $item['harga'];
            return;
        }
    }

    $_SESSION['cart'][] = [
        'id' => $menu['id'],
        'nama_menu' => $menu['nama_menu'],
        'harga' => $menu['harga'],
        'jumlah' => $jumlah,
        'subtotal' => $menu['harga'] * $jumlah,
        'gambar' => $menu['gambar']
    ];
}
