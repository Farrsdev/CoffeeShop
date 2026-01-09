<?php
// Cek login
require_once __DIR__ . '/../beckend/database.php';
require_once __DIR__ . '/../beckend/crudmenu.php';
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];


$error = '';
$success = '';
$menu_items = getAllMenu();
$selected_menu = null;

if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']); // biar gak muncul terus
}

if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}
// Handle menu selection
if (isset($_POST['select_menu'])) {
    $menu_id = $_POST['menu_id'];

    // Find selected menu
    foreach ($menu_items as $menu) {
        if ($menu['id'] == $menu_id) {
            $selected_menu = $menu;
            break;
        }
    }
}

// Handle form submission for update
if (isset($_POST['update_menu'])) {
    if (updateMenu($_POST)) {
        $_SESSION['success'] = "Menu berhasil diperbarui!";
        header("Location: edit_menu.php?id=" . $_POST['id']);
        exit;
    } else {
        $_SESSION['error'] = "Gagal memperbarui menu!";
        header("Location: edit_menu.php");
        exit;
    }
}

// Handle delete menu
if (isset($_POST['delete_menu'])) {
    if (deleteMenu($_POST['id'])) {
        $success = "Menu berhasil dihapus!";
        $menu_items = getAllMenu();
        $selected_menu = null;
    } else {
        $error = "Gagal menghapus menu!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu - Coffee Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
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
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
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
            background: rgba(255, 255, 255, 0.2);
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
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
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
            max-width: 900px;
            margin: 100px auto 40px;
            padding: 0 20px;
        }

        .card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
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

        .select-control {
            width: 100%;
            padding: 14px;
            border: 2px solid #ddd;
            border-radius: 10px;
            font-size: 16px;
            background: white;
            cursor: pointer;
            transition: all 0.3s;
        }

        .select-control:focus {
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

        .btn-select {
            background: #28a745;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: all 0.3s;
        }

        .btn-select:hover {
            background: #218838;
        }

        .btn-delete {
            background: #dc3545;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: all 0.3s;
            margin-left: 10px;
        }

        .btn-delete:hover {
            background: #c82333;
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
            border: 2px solid #ddd;
        }

        .current-image-container {
            text-align: center;
            margin-bottom: 20px;
        }

        .current-image-label {
            display: block;
            margin-bottom: 10px;
            color: #666;
            font-size: 14px;
        }

        .menu-info-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 25px;
        }

        .menu-info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e0e0e0;
        }

        .menu-info-label {
            font-weight: 500;
            color: #555;
        }

        .menu-info-value {
            font-weight: 600;
            color: #333;
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #666;
        }

        .empty-state i {
            font-size: 48px;
            color: #ddd;
            margin-bottom: 15px;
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

            .button-group {
                flex-direction: column;
            }

            .btn-delete {
                margin-left: 0;
                margin-top: 10px;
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
        <!-- Dropdown Menu -->
        <div class="dropdown-menu" id="dropdownMenu">
            <a href="dashboard.php" class="dropdown-item">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="tambah_menu.php" class="dropdown-item">
                <i class="fas fa-plus-circle"></i>
                <span>Tambah Menu</span>
            </a>
            <a href="edit_menu.php" class="dropdown-item">
                <i class="fa-solid fa-pen-to-square"></i>
                <span>Edit Menu</span>
            </a>
            <a href="transaksi.php" class="dropdown-item">
                <i class="fas fa-history"></i>
                <span>Riwayat Transaksi</span>
            </a>
            <a href="dashboard.php?logout=true" class="dropdown-item logout" id="logoutBtn">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </nav>


    <!-- Main Content -->
    <div class="container">
        <div class="card">
            <h1 class="page-title">
                <i class="fa-solid fa-pen-to-square"></i> Edit Menu
            </h1>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                    <br><small><a href="edit_menu.php">Edit menu lain</a> atau <a href="dashboard.php">kembali ke dashboard</a></small>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <!-- Form Pilih Menu -->
            <form method="POST" class="form-group">
                <label class="form-label">Pilih Menu yang Akan Diedit *</label>
                <select name="menu_id" class="select-control" required>
                    <option value="">-- Pilih Menu --</option>
                    <?php foreach ($menu_items as $item): ?>
                        <option value="<?php echo $item['id']; ?>"
                            <?php echo ($selected_menu && $selected_menu['id'] == $item['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($item['nama_menu']); ?> - Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="button-group">
                    <button type="submit" name="select_menu" class="btn-select">
                        <i class="fas fa-check"></i> Pilih Menu
                    </button>
                </div>
            </form>
        </div>

        <?php if ($selected_menu): ?>
            <!-- Form Edit Menu -->
            <div class="card">
                <h2 class="page-title" style="font-size: 20px;">
                    <i class="fas fa-edit"></i> Edit Menu: <?php echo htmlspecialchars($selected_menu['nama_menu']); ?>
                </h2>

                <!-- Info Menu Saat Ini -->
                <div class="menu-info-card">
                    <h3 style="margin-bottom: 15px; color: #8B4513;">Menu Saat Ini</h3>
                    <div class="menu-info-row">
                        <span class="menu-info-label">Nama Menu:</span>
                        <span class="menu-info-value"><?php echo htmlspecialchars($selected_menu['nama_menu']); ?></span>
                    </div>
                    <div class="menu-info-row">
                        <span class="menu-info-label">Harga:</span>
                        <span class="menu-info-value">Rp <?php echo number_format($selected_menu['harga'], 0, ',', '.'); ?></span>
                    </div>
                    <?php if (!empty($selected_menu['gambar'])): ?>
                        <div class="menu-info-row">
                            <span class="menu-info-label">Gambar:</span>
                            <div class="current-image-container">
                                <span class="current-image-label">Gambar saat ini:</span>
                                <img src="../<?php echo htmlspecialchars($selected_menu['gambar']); ?>"
                                    alt="<?php echo htmlspecialchars($selected_menu['nama_menu']); ?>"
                                    class="preview-image">
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Form Edit -->
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $selected_menu['id']; ?>">
                    <input type="hidden" name="gambar_lama" value="<?php echo htmlspecialchars($selected_menu['gambar'] ?? ''); ?>">

                    <div class="form-group">
                        <label class="form-label">Nama Menu Baru *</label>
                        <input type="text" name="nama_menu" class="form-control"
                            value="<?php echo htmlspecialchars($selected_menu['nama_menu']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Harga Baru (Rp) *</label>
                        <input type="number" name="harga" class="form-control"
                            value="<?php echo htmlspecialchars($selected_menu['harga']); ?>" min="0" required>
                        <div class="form-note">Harga dalam Rupiah tanpa tanda titik/koma</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Gambar Baru (Opsional)</label>
                        <input type="file" name="image" class="form-control"
                            accept="image/*" onchange="previewImage(this)">
                        <div class="form-note">Kosongkan jika tidak ingin mengganti gambar. Format: JPG, PNG, WebP, SVG (Maksimal 2MB)</div>
                        <img id="imagePreview" class="preview-image" src="" alt="Preview Gambar Baru" style="display: none;">
                    </div>

                    <div class="button-group">
                        <button type="submit" name="update_menu" class="btn-submit">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>

                        <button type="button" onclick="confirmDelete()" class="btn-delete">
                            <i class="fas fa-trash"></i> Hapus Menu
                        </button>
                    </div>
                </form>

                <!-- Hidden form for delete -->
                <form method="POST" id="deleteForm" style="display: none;">
                    <input type="hidden" name="id" value="<?php echo $selected_menu['id']; ?>">
                    <input type="submit" name="delete_menu" id="deleteSubmit">
                </form>
            </div>
        <?php endif; ?>

        <?php if (empty($menu_items)): ?>
            <div class="card">
                <div class="empty-state">
                    <i class="fas fa-utensils"></i>
                    <h3>Belum Ada Menu</h3>
                    <p>Belum ada menu yang dapat diedit.</p>
                    <a href="tambah_menu.php" style="display: inline-block; margin-top: 15px; padding: 10px 20px; background: #8B4513; color: white; text-decoration: none; border-radius: 5px;">
                        <i class="fas fa-plus"></i> Tambah Menu Pertama
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- SweetAlert JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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

        // Logout confirmation
        document.getElementById('logoutBtn').addEventListener('click', function(e) {
            e.preventDefault();
            const logoutUrl = this.getAttribute('href');

            Swal.fire({
                title: 'Konfirmasi Logout',
                text: 'Apakah Anda yakin ingin logout?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#8B4513',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Logout',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = logoutUrl;
                }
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
        const imageInput = document.querySelector('input[name="image"]');
        if (imageInput) {
            imageInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file && file.size > 2 * 1024 * 1024) { // 2MB
                    Swal.fire({
                        title: 'Ukuran File Terlalu Besar',
                        text: 'Ukuran file maksimal 2MB. Silakan pilih file lain.',
                        icon: 'error',
                        confirmButtonColor: '#8B4513'
                    });
                    this.value = '';
                    document.getElementById('imagePreview').style.display = 'none';
                }
            });
        }

        // Confirm delete menu
        function confirmDelete() {
            const menuName = "<?php echo addslashes($selected_menu['nama_menu'] ?? ''); ?>";

            Swal.fire({
                title: 'Hapus Menu?',
                html: `Anda akan menghapus menu: <strong>${menuName}</strong><br><br>Tindakan ini tidak dapat dibatalkan!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                backdrop: true,
                allowOutsideClick: false,
                allowEscapeKey: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Submit delete form
                    document.getElementById('deleteSubmit').click();
                }
            });
        }

        // Auto-focus on first form field
        <?php if ($selected_menu): ?>
            document.addEventListener('DOMContentLoaded', function() {
                const namaInput = document.querySelector('input[name="nama_menu"]');
                if (namaInput) {
                    namaInput.focus();
                    namaInput.select();
                }
            });
        <?php endif; ?>

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // ESC to close dropdown
            if (e.key === 'Escape' && dropdownMenu.classList.contains('show')) {
                profileDropdown.classList.remove('active');
                dropdownMenu.classList.remove('show');
            }

            // Ctrl+S to save (when in edit form)
            if (e.ctrlKey && e.key === 's' && <?php echo $selected_menu ? 'true' : 'false'; ?>) {
                e.preventDefault();
                document.querySelector('button[name="update_menu"]').click();
            }
        });

        // Form submission validation
        const updateForm = document.querySelector('form[enctype="multipart/form-data"]');
        if (updateForm) {
            updateForm.addEventListener('submit', function(e) {
                const nama = document.querySelector('input[name="nama_menu"]').value.trim();
                const harga = document.querySelector('input[name="harga"]').value;

                if (!nama) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Nama Menu Kosong',
                        text: 'Silakan isi nama menu!',
                        icon: 'error',
                        confirmButtonColor: '#8B4513'
                    });
                    return;
                }

                if (!harga || parseInt(harga) <= 0) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Harga Tidak Valid',
                        text: 'Silakan isi harga yang valid!',
                        icon: 'error',
                        confirmButtonColor: '#8B4513'
                    });
                    return;
                }

                // ✅ JANGAN preventDefault kalau valid
                Swal.fire({
                    title: 'Menyimpan...',
                    text: 'Sedang menyimpan perubahan menu',
                    icon: 'info',
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            });

        }
    </script>
</body>

</html>