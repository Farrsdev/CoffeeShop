<?php
require_once __DIR__ . '/../config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
$user = $_SESSION['user'];

// Logout handling
if (isset($_GET['logout'])) {
    require __DIR__ . '/../beckend/auth.php';
    logout();
}

require_once __DIR__ . '/../beckend/database.php';
require_once __DIR__ . '/../beckend/crudmenu.php';
require_once __DIR__ . '/../beckend/cart.php';
require_once __DIR__ . '/../beckend/transaksi.php';

// Get menu from database
$menu_items = getAllMenu();

// Cart management
if (isset($_POST['add_to_cart'])) {
    $item_id = $_POST['item_id'];
    $quantity = $_POST['quantity'] ?? 1;

    addToCart($item_id, $quantity);
}

// Remove item from cart
if (isset($_GET['remove_item'])) {
    $index = $_GET['remove_item'];
    if (isset($_SESSION['cart'][$index])) {
        unset($_SESSION['cart'][$index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
}

// Clear cart
if (isset($_POST['clear_cart'])) {
    unset($_SESSION['cart']);
}

// Process payment
if (isset($_POST['process_payment'])) {
    $payment = $_POST['payment'];
    $cart_total = 0;

    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $cart_total += $item['subtotal'];
        }
    }

    if ($payment >= $cart_total) {
        // Simpan transaksi ke database
        if (simpanTransaksi()) {
            $change = $payment - $cart_total;

            // Redirect dengan pesan sukses
            header("Location: dashboard.php?success=Transaksi berhasil! Kembalian: Rp " . number_format($change, 0, ',', '.'));
            exit;
        } else {
            $error = "Gagal menyimpan transaksi!";
        }
    } else {
        $error = "Pembayaran tidak cukup!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kasir - Coffee Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 20px;
            margin-top: 90px;
            padding: 20px;
            max-width: 1400px;
            margin-left: auto;
            margin-right: auto;
        }

        .menu-section {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .cart-section {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 90px;
            height: calc(100vh - 110px);
            display: flex;
            flex-direction: column;
        }

        .section-title {
            color: #8B4513;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
            font-size: 20px;
        }

        .category-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .category-tab {
            padding: 8px 20px;
            background: #f5f5f5;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .category-tab.active {
            background: #8B4513;
            color: white;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .menu-item {
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 20px;
            transition: all 0.3s;
            position: relative;
        }

        .menu-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .menu-item h3 {
            color: #333;
            margin-bottom: 10px;
        }

        .menu-price {
            color: #8B4513;
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 15px;
        }

        .add-to-cart {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .quantity-input {
            width: 60px;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-align: center;
        }

        .add-btn {
            flex: 1;
            background: #8B4513;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .add-btn:hover {
            background: #A0522D;
        }

        .cart-items {
            flex: 1;
            overflow-y: auto;
            margin-bottom: 20px;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .cart-item-info h4 {
            margin-bottom: 5px;
        }

        .cart-item-price {
            color: #8B4513;
            font-weight: bold;
        }

        .remove-item {
            color: #dc3545;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 18px;
            margin-left: 10px;
        }

        .cart-total {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 18px;
        }

        .total-amount {
            font-weight: bold;
            color: #8B4513;
            font-size: 24px;
        }

        .payment-input {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            margin: 10px 0;
        }

        .payment-btn {
            width: 100%;
            padding: 15px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
            transition: all 0.3s;
        }

        .payment-btn:hover {
            background: #218838;
        }

        .clear-cart-btn {
            width: 100%;
            padding: 10px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 10px;
            transition: all 0.3s;
        }

        .clear-cart-btn:hover {
            background: #c82333;
        }

        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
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

        .menu-img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        @media (max-width: 768px) {
            .container {
                grid-template-columns: 1fr;
                margin-top: 80px;
                padding: 15px;
            }

            .cart-section {
                position: static;
                height: auto;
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

        @media (min-width: 769px) {
            .dropdown-menu {
                min-width: 220px;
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
            <a href="edit_menu.php" class="dropdown-item">
                <i class="fa-solid fa-pen-to-square"></i>
                <span>Edit Menu</span>
            </a>
            <a href="transaksi.php" class="dropdown-item">
                <i class="fas fa-history"></i>
                <span>Riwayat Transaksi</span>
            </a>
            <a href="?logout=true" class="dropdown-item logout" id="logoutBtn">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </nav>

    <!-- Dropdown Menu -->

    <!-- Main Content -->
    <div class="container">
        <!-- Menu Section -->
        <div class="menu-section">
            <h2 class="section-title">📋 Menu Coffee Shop</h2>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <!-- Search Bar -->
            <div style="margin-bottom: 20px;">
                <input type="text" id="searchMenu" placeholder="🔍 Cari menu..."
                    style="width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 8px; font-size: 16px;">
            </div>

            <!-- Menu Items -->
            <div class="menu-grid" id="menuGrid">
                <?php if (!empty($menu_items)): ?>
                    <?php foreach ($menu_items as $item): ?>
                        <div class="menu-item" data-name="<?php echo strtolower($item['nama_menu']); ?>">
                            <?php if (!empty($item['gambar'])): ?>
                                <img src="../<?php echo htmlspecialchars($item['gambar']); ?>"
                                    alt="<?php echo htmlspecialchars($item['nama_menu']); ?>"
                                    class="menu-img">
                            <?php endif; ?>
                            <h3><?php echo htmlspecialchars($item['nama_menu']); ?></h3>
                            <div class="menu-price">Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></div>
                            <form method="POST" class="add-to-cart">
                                <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                                <input type="number" name="quantity" value="1" min="1" class="quantity-input">
                                <button type="submit" name="add_to_cart" class="add-btn">+ Tambah</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="text-align: center; color: #666; padding: 40px 0;">Belum ada menu. <a href="tambah_menu.php">Tambah menu baru</a></p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Cart Section -->
        <div class="cart-section">
            <h2 class="section-title">🛒 Keranjang Belanja</h2>

            <div class="cart-items" id="cartItems">
                <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                    <?php foreach ($_SESSION['cart'] as $index => $item): ?>
                        <div class="cart-item">
                            <div class="cart-item-info">
                                <h4><?php echo htmlspecialchars($item['nama_menu']); ?></h4>
                                <div><?php echo $item['jumlah']; ?> x Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></div>
                            </div>
                            <div class="cart-item-price">
                                Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?>
                                <a href="?remove_item=<?php echo $index; ?>" class="remove-item">×</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="text-align: center; color: #666; margin-top: 50px;">Keranjang kosong</p>
                <?php endif; ?>
            </div>

            <div class="cart-total">
                <?php
                $cart_total = 0;
                if (isset($_SESSION['cart'])) {
                    foreach ($_SESSION['cart'] as $item) {
                        $cart_total += $item['subtotal'];
                    }
                }
                ?>
                <div class="total-row">
                    <span>Total:</span>
                    <span class="total-amount">Rp <?php echo number_format($cart_total, 0, ',', '.'); ?></span>
                </div>

                <form method="POST">
                    <input type="number" name="payment" placeholder="Masukkan jumlah pembayaran"
                        class="payment-input" required min="<?php echo $cart_total; ?>"
                        value="<?php echo $cart_total; ?>">
                    <button type="submit" name="process_payment" class="payment-btn"
                        <?php echo $cart_total == 0 ? 'disabled' : ''; ?>>
                        💳 Proses Pembayaran
                    </button>
                </form>

                <form method="POST">
                    <button type="submit" name="clear_cart" class="clear-cart-btn"
                        onclick="return confirm('Hapus semua item dari keranjang?')">
                        🗑️ Kosongkan Keranjang
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Profile Dropdown Toggle
        const profileDropdown = document.getElementById('profileDropdown');
        const dropdownMenu = document.getElementById('dropdownMenu');
        const logoutBtn = document.getElementById('logoutBtn');

        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault(); // stop redirect dulu

            const yakin = confirm("Yakin mau logout? 😢");

            if (yakin) {
                window.location.href = this.href;
            }
        });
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

        // Menu Search Filter
        const searchMenu = document.getElementById('searchMenu');
        const menuItems = document.querySelectorAll('.menu-item');

        searchMenu.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();

            menuItems.forEach(item => {
                const itemName = item.getAttribute('data-name');
                if (itemName.includes(searchTerm)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });

        // Auto-focus quantity input on menu item click
        document.querySelectorAll('.menu-item').forEach(item => {
            item.addEventListener('click', function(e) {
                if (!e.target.classList.contains('add-btn') && e.target.tagName !== 'INPUT') {
                    const input = this.querySelector('.quantity-input');
                    input.focus();
                    input.select();
                }
            });
        });

        // Prevent form submission if cart is empty
        document.querySelector('form[name="process_payment"]').addEventListener('submit', function(e) {
            const cartTotal = <?php echo $cart_total; ?>;
            if (cartTotal === 0) {
                e.preventDefault();
                alert('Keranjang masih kosong!');
            }
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // ESC to close dropdown
            if (e.key === 'Escape' && dropdownMenu.classList.contains('show')) {
                profileDropdown.classList.remove('active');
                dropdownMenu.classList.remove('show');
            }

            // Ctrl+F to focus search
            if (e.ctrlKey && e.key === 'f') {
                e.preventDefault();
                searchMenu.focus();
                searchMenu.select();
            }
        });
    </script>
</body>

</html>