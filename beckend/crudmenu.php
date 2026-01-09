<?php
require_once __DIR__ . '/database.php';


function searchMenu($keyword)
{
    $keyword = htmlspecialchars($keyword);
    $sql = "SELECT * FROM menu 
            WHERE nama_menu LIKE '%$keyword%'
            ORDER BY id DESC";
    return query($sql);
}

function getAllMenu()
{
    return query("SELECT * FROM menu ORDER BY id DESC");
}

function insertMenu($data)
{
    global $conn;

    if (!isset($data["nama_menu"], $data["harga"])) {
        echo "<script>alert('Semua data harus di isi'); window.location.href = 'tambah_menu.php';</script>";
        return false;
    }

    $nama  = htmlspecialchars($data['nama_menu']);
    $harga = (int)$data['harga'];

    $gambar = upload();
    if (!$gambar) {
        return false;
    }

    $sql = "INSERT INTO menu (nama_menu, harga, gambar)
            VALUES ('$nama', '$harga', '$gambar')";

    return mysqli_query($conn, $sql);
}

function updateMenu($data)
{
    global $conn;

    $id    = (int)$data['id'];
    $nama  = htmlspecialchars($data['nama_menu']);
    $harga = (int)$data['harga'];
    $gambarLama = $data['gambar_lama'] ?? '';

    if ($_FILES['image']['error'] === 4) {
        $gambar = $gambarLama;
    } else {
        $gambar = upload();
        if (!$gambar) {
            return false;
        }
    }

    $sql = "UPDATE menu SET
            nama_menu = '$nama',
            harga = '$harga',
            gambar = '$gambar'
            WHERE id = $id";

    return mysqli_query($conn, $sql);
}

function deleteMenu($id)
{
    global $conn;

    $menu = query("SELECT gambar FROM menu WHERE id = $id");
    
    if (!empty($menu) && isset($menu[0]['gambar'])) {
        $gambar = $menu[0]['gambar'];
        $path = __DIR__ . '/../' . $gambar;
        
        if (file_exists($path)) {
            unlink($path);
        }
    }
    
    return mysqli_query($conn, "DELETE FROM menu WHERE id = $id");
}

function upload()
{
    // File upload logic remains the same
    $file = $_FILES['image'];
    if ($file['error'] === 4) {
        echo "Tidak ada file yang diunggah.";
        return false;
    }

    $ekstensiValid = ['jpg', 'jpeg', 'png', 'webp', 'svg'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $ekstensiValid)) {
        echo "Ekstensi file tidak valid. Hanya diperbolehkan: jpg, jpeg, png, webp, svg.";
        return false;
    }

    if ($file['size'] > 2000000) {
        echo "Ukuran file terlalu besar. Maksimal 2MB.";
        return false;
    }

    $folderPath = __DIR__ . '/../images/menu/';
    if (!is_dir($folderPath)) {
        mkdir($folderPath, 0777, true);
    }
    
    $namaBaru = uniqid() . '.' . $ext;
    $pathUpload = $folderPath . $namaBaru;

    if (!move_uploaded_file($file['tmp_name'], $pathUpload)) {
        echo "Gagal memindahkan file.";
        return false;
    }

    return 'images/menu/' . $namaBaru;
}
?>