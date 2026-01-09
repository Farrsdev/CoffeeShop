<?php
require __DIR__ . '/../config.php';

function register($data){
    global $conn;

    $email = strtolower(trim($data['email']));
    $nama  = htmlspecialchars($data['nama']);
    $password = $data['password'];
    $password2 = $data['password2'];
    $role = $data['role'] ?? 'kasir';

    $cek = mysqli_query($conn, "SELECT email FROM users WHERE email='$email'");
    if(mysqli_num_rows($cek) > 0){
        return "Email sudah terdaftar";
    }

    if($password !== $password2){
        return "Password tidak sama";
    }

    if(strlen($password) < 5){
        return "Password minimal 5 karakter";
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    mysqli_query($conn,
        "INSERT INTO users (email, password, nama, role)
         VALUES ('$email','$passwordHash','$nama','$role')"
    );

    return mysqli_affected_rows($conn);
}

function login($data) {
    global $conn;

    $email = $data['email'];
    $password = $data['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($query) === 1) {
        $user = mysqli_fetch_assoc($query);

        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'email' => $user['email'],
                'nama' => $user['nama']
            ];
            return true;
        }
    }
    return false;
}


function logout(){
    session_destroy();
    header("Location: login.php");
    exit;
}
