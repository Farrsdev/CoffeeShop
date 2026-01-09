<?php
session_start();

// Cek login
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

require_once __DIR__ . '/../beckend/database.php';
require_once __DIR__ . '/../beckend/crudmenu.php';

$error = '';
$success = '';

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    if(insertMenu($_POST)) {
        $success = "Menu berhasil ditambahkan!";
        $_POST = []; // Clear form
    } else {
        $error = "Gagal menambahkan menu!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu - Coffee Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Copy semua style navbar dan dropdown dari dashboard.php */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: #f5f5f5;
        }
        
        .navbar {
            background: #8B4513;
            color: white;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 70px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: bold;
        }
        
        .logo a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
            position: relative;
        }
        
        .profile-dropdown {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            padding: 8px 12px;
            border-radius: 8px;
            transition: all 0.3s;
            position: relative;
        }
        
        .profile-dropdown:hover {
            background: rgba(255,255,255,0.2);
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background: white;
            color: #8B4513;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 16px;
        }
        
        .user-details {
            display: flex;
            flex-direction: column;
        }
        
        .user-name {
            font-weight: 600;
            font-size: 14px;
        }
        
        .user-role {
            font-size: 12px;
            opacity: 0.9;
        }
        
        .dropdown-icon {
            font-size: 12px;
            transition: transform 0.3s;
        }
        
        .profile-dropdown.active .dropdown-icon {
            transform: rotate(180deg);
        }
        
        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            min-width: 200px;
            display: none;
            z-index: 1001;
            overflow: hidden;
            margin-top: 10px;
        }
        
        .dropdown-menu.show {
            display: block;
        }
        
        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 20px;
            color: #333;
            text-decoration: none;
            transition: all 0.3s;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .dropdown-item:last-child {
            border-bottom: none;
        }
        
        .dropdown-item:hover {
            background: #f8f9fa;
            color: #8B4513;
        }
        
        .dropdown-item i {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }
        
        .dropdown-item.logout {
            color: #dc3545;
        }
        
        .dropdown-item.logout:hover {
            background: #f8d7da;
        }
        
        .container {
            max-width: 800px;
            margin: 100px auto 40px;
            padding: 0 20px;
        }
        
        .card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .page-title {
            color: #8B4513;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 14px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 14px;
        }
        
        .form-control {
            width: 100%;
            padding: 14px;
            border: 2px solid #ddd;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #8B4513;
            box-shadow: 0 0 0 3px rgba(139, 69, 19, 0.1);
        }
        
        .btn-submit {
            background: #8B4513;
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            width: 100%;
            transition: all 0.3s;
            margin-top: 10px;
        }
        
        .btn-submit:hover {
            background: #A0522D;
            transform: translateY(-2px);
        }
        
        .form-note {
            color: #666;
            font-size: 13px;
            margin-top: 5px;
        }
        
        .preview-image {
            width: 200px;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            margin-top: 10px;
            display: none;
        }
        
        @media (max-width: 768px) {
            .container {
                margin: 90px auto 20px;
                padding: 0 15px;
            }
            
            .card {
                padding: 25px;
            }
            
            .user-details {
                display: none;
            }
            
            .dropdown-menu {
                position: fixed;
                top: 70px;
                right: 0;
                left: 0;
                border-radius: 0;
                margin-top: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">
            <a href="dashboard.php">
                <span>☕</span>
                <span>Coffee Shop</span>
            </a>
        </div>
        
        <div class="user-info">
            <!-- Profile Dropdown -->
            <div class="profile-dropdown" id="profileDropdown">
                <div class="user-avatar"><?php echo strtoupper(substr($user['nama'], 0, 1)); ?></div>
                <div class="user-details">
                    <div class="user-name"><?php echo htmlspecialchars($user['nama']); ?></div>
                    <div class="user-role">Kasir</div>
                </div>
                <div class="dropdown-icon">
                    <i class="fas fa-chevron-down"></i>
                </div>
            </div>
        </div>
        <div class="dropdown-menu" id="dropdownMenu">
            <a href="dashboard.php" class="dropdown-item">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="tambah_menu.php" class="dropdown-item">
                <i class="fas fa-plus-circle"></i>
                <span>Tambah Menu</span>
            </a>
            <a href="transaksi.php" class="dropdown-item">
                <i class="fas fa-history"></i>
                <span>Riwayat Transaksi</span>
            </a>
            <a href="dashboard.php?logout=true" class="dropdown-item logout">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </nav>
    
    <!-- Dropdown Menu -->
    
    <!-- Main Content -->
    <div class="container">
        <div class="card">
            <h1 class="page-title">
                <i class="fas fa-plus-circle"></i> Tambah Menu Baru
            </h1>
            
            <?php if($success): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                    <br><small><a href="dashboard.php">Lihat menu di dashboard</a> atau <a href="tambah_menu.php">tambah menu lagi</a></small>
                </div>
            <?php endif; ?>
            
            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label class="form-label">Nama Menu *</label>
                    <input type="text" name="nama_menu" class="form-control" 
                           placeholder="Contoh: Espresso, Cappuccino, Croissant" 
                           value="<?php echo htmlspecialchars($_POST['nama_menu'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Harga (Rp) *</label>
                    <input type="number" name="harga" class="form-control" 
                           placeholder="Contoh: 15000" min="0" 
                           value="<?php echo htmlspecialchars($_POST['harga'] ?? ''); ?>" required>
                    <div class="form-note">Harga dalam Rupiah tanpa tanda titik/koma</div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Gambar Menu *</label>
                    <input type="file" name="image" class="form-control" 
                           accept="image/*" required onchange="previewImage(this)">
                    <div class="form-note">Format: JPG, PNG, WebP, SVG (Maksimal 2MB)</div>
                    <img id="imagePreview" class="preview-image" src="" alt="Preview">
                </div>
                
                <button type="submit" name="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Simpan Menu
                </button>
            </form>
        </div>
    </div>
    
    <script>
        // Profile Dropdown Toggle
        const profileDropdown = document.getElementById('profileDropdown');
        const dropdownMenu = document.getElementById('dropdownMenu');
        
        profileDropdown.addEventListener('click', function(e) {
            e.stopPropagation();
            this.classList.toggle('active');
            dropdownMenu.classList.toggle('show');
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!profileDropdown.contains(e.target) && !dropdownMenu.contains(e.target)) {
                profileDropdown.classList.remove('active');
                dropdownMenu.classList.remove('show');
            }
        });
        
        // Close dropdown when clicking on a dropdown item
        document.querySelectorAll('.dropdown-item').forEach(item => {
            item.addEventListener('click', function() {
                profileDropdown.classList.remove('active');
                dropdownMenu.classList.remove('show');
            });
        });
        
        // Image preview
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.style.display = 'none';
                preview.src = '';
            }
        }
        
        // Validate file size
        document.querySelector('input[name="image"]').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file && file.size > 2 * 1024 * 1024) { // 2MB
                alert('Ukuran file terlalu besar. Maksimal 2MB.');
                this.value = '';
                document.getElementById('imagePreview').style.display = 'none';
            }
        });
        
        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // ESC to close dropdown
            if (e.key === 'Escape' && dropdownMenu.classList.contains('show')) {
                profileDropdown.classList.remove('active');
                dropdownMenu.classList.remove('show');
            }
        });
    </script>
</body>
</html>