<?php


require_once __DIR__ . '/../beckend/database.php';
require_once __DIR__ . '/../beckend/transaksi.php';
$user = $_SESSION['user'];

// Get all transactions
$transactions = getAllTransaksi();

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - Coffee Shop</title>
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
        }

        .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .nav-link {
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 5px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .container {
            max-width: 1200px;
            margin: 100px auto 40px;
            padding: 0 20px;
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

        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            text-align: center;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            background: #8B4513;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin: 0 auto 15px;
        }

        .stat-value {
            font-size: 28px;
            font-weight: bold;
            color: #8B4513;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #666;
            font-size: 14px;
        }

        .table-container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            overflow-x: auto;
        }

        .transaction-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .transaction-table th {
            background: #f8f9fa;
            color: #333;
            font-weight: 600;
            padding: 15px;
            text-align: left;
            border-bottom: 2px solid #e0e0e0;
        }

        .transaction-table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }

        .transaction-table tr:hover {
            background: #f8f9fa;
        }

        .transaction-table .actions {
            white-space: nowrap;
        }

        .btn-view {
            background: #8B4513;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s;
        }

        .btn-view:hover {
            background: #A0522D;
        }

        .btn-print {
            background: #17a2b8;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-left: 5px;
            transition: all 0.3s;
        }

        .btn-print:hover {
            background: #138496;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }

        .empty-state i {
            font-size: 48px;
            color: #ddd;
            margin-bottom: 15px;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 15px;
            width: 90%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
        }

        .modal-header {
            background: #8B4513;
            color: white;
            padding: 20px;
            border-radius: 15px 15px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            margin: 0;
            font-size: 18px;
        }

        .close-modal {
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
        }

        .modal-body {
            padding: 25px;
        }

        .detail-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .detail-table th,
        .detail-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .detail-table th {
            background: #f8f9fa;
            font-weight: 600;
        }

        .detail-table tr:last-child td {
            font-weight: bold;
            background: #f8f9fa;
        }

        .receipt {
            font-family: 'Courier New', monospace;
            background: white;
            padding: 20px;
            border: 1px dashed #ccc;
            margin-top: 20px;
        }

        .receipt-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .receipt-header h3 {
            margin: 0;
            color: #8B4513;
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


        @media (max-width: 768px) {
            .container {
                margin: 90px auto 20px;
                padding: 0 15px;
            }

            .table-container {
                padding: 20px;
            }

            .transaction-table {
                font-size: 14px;
            }

            .transaction-table th,
            .transaction-table td {
                padding: 10px;
            }

            .nav-links {
                gap: 10px;
            }

            .nav-link span {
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


    <!-- Main Content -->
    <div class="container">
        <h1 class="page-title">
            <i class="fas fa-history"></i> Riwayat Transaksi
        </h1>

        <!-- Stats Cards -->
        <div class="stats-cards">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="stat-value">
                    <?php echo count($transactions); ?>
                </div>
                <div class="stat-label">Total Transaksi</div>
            </div>

            <?php
            $total_income = 0;
            $today_income = 0;
            $today = date('Y-m-d');

            foreach ($transactions as $transaction) {
                $total_income += $transaction['total'];
                if (date('Y-m-d', strtotime($transaction['tanggal'])) === $today) {
                    $today_income += $transaction['total'];
                }
            }
            ?>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-wallet"></i>
                </div>
                <div class="stat-value">
                    Rp <?php echo number_format($total_income, 0, ',', '.'); ?>
                </div>
                <div class="stat-label">Total Pendapatan</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <div class="stat-value">
                    Rp <?php echo number_format($today_income, 0, ',', '.'); ?>
                </div>
                <div class="stat-label">Pendapatan Hari Ini</div>
            </div>
        </div>

        <!-- Transactions Table -->
        <div class="table-container">
            <?php if (!empty($transactions)): ?>
                <table class="transaction-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Transaksi</th>
                            <th>Tanggal</th>
                            <th>Kasir</th>
                            <th>Total</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactions as $index => $transaction): ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td>#TRX<?php echo str_pad($transaction['id'], 6, '0', STR_PAD_LEFT); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($transaction['tanggal'])); ?></td>
                                <td><?php echo htmlspecialchars($transaction['nama']); ?></td>
                                <td><strong>Rp <?php echo number_format($transaction['total'], 0, ',', '.'); ?></strong></td>
                                <td class="actions">
                                    <button class="btn-view view-detail" data-id="<?php echo $transaction['id']; ?>">
                                        <i class="fas fa-eye"></i> Detail
                                    </button>
                                    <button class="btn-print print-receipt" data-id="<?php echo $transaction['id']; ?>">
                                        <i class="fas fa-print"></i> Cetak
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-receipt"></i>
                    <h3>Belum Ada Transaksi</h3>
                    <p>Belum ada transaksi yang tercatat.</p>
                    <a href="dashboard.php" style="display: inline-block; margin-top: 15px; padding: 10px 20px; background: #8B4513; color: white; text-decoration: none; border-radius: 5px;">
                        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal Detail Transaksi -->
    <div class="modal" id="detailModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>📄 Detail Transaksi</h3>
                <button class="close-modal" id="closeDetail">&times;</button>
            </div>
            <div class="modal-body" id="detailContent">
                <!-- Detail akan diisi via JavaScript -->
            </div>
        </div>
    </div>

    <!-- Modal Cetak Struk -->
    <div class="modal" id="printModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>🖨️ Cetak Struk</h3>
                <button class="close-modal" id="closePrint">&times;</button>
            </div>
            <div class="modal-body" id="printContent">
                <!-- Struk akan diisi via JavaScript -->
            </div>
        </div>
    </div>

    <script>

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
        
        document.addEventListener('keydown', function(e) {
            // ESC to close dropdown
            if (e.key === 'Escape' && dropdownMenu.classList.contains('show')) {
                profileDropdown.classList.remove('active');
                dropdownMenu.classList.remove('show');
            }
        });

        // View Transaction Detail
        document.querySelectorAll('.view-detail').forEach(btn => {
            btn.addEventListener('click', function() {
                const transactionId = this.getAttribute('data-id');

                fetch(`../beckend/transaksi_detail.php?id=${transactionId}`)
                    .then(response => response.json())
                    .then(data => {
                        let total = 0;
                        let detailHtml = `
                            <h4>Detail Pesanan:</h4>
                            <table class="detail-table">
                                <thead>
                                    <tr>
                                        <th>Menu</th>
                                        <th>Qty</th>
                                        <th>Harga</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                        `;

                        data.forEach(item => {
                            total += parseInt(item.subtotal);
                            detailHtml += `
                                <tr>
                                    <td>${item.nama_menu}</td>
                                    <td>${item.jumlah}</td>
                                    <td>Rp ${parseInt(item.harga).toLocaleString()}</td>
                                    <td>Rp ${parseInt(item.subtotal).toLocaleString()}</td>
                                </tr>
                            `;
                        });

                        detailHtml += `
                                <tr>
                                    <td colspan="3" style="text-align: right;"><strong>Total:</strong></td>
                                    <td><strong>Rp ${total.toLocaleString()}</strong></td>
                                </tr>
                                </tbody>
                            </table>
                        `;

                        document.getElementById('detailContent').innerHTML = detailHtml;
                        document.getElementById('detailModal').classList.add('show');
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Gagal memuat detail transaksi');
                    });
            });
        });

        // Print Receipt
        document.querySelectorAll('.print-receipt').forEach(btn => {
            btn.addEventListener('click', function() {
                const transactionId = this.getAttribute('data-id');

                fetch(`../beckend/transaksi_detail.php?id=${transactionId}`)
                    .then(response => response.json())
                    .then(data => {
                        let total = 0;
                        let receiptHtml = `
                            <div class="receipt" id="receiptContent">
                                <div class="receipt-header">
                                    <h3>☕ Coffee Shop</h3>
                                    <p>Struk Transaksi</p>
                                    <p>ID: #TRX${transactionId.padStart(6, '0')}</p>
                                    <p>Tanggal: ${new Date().toLocaleString('id-ID')}</p>
                                    <hr>
                                </div>
                                <table style="width: 100%;">
                        `;

                        data.forEach(item => {
                            total += parseInt(item.subtotal);
                            receiptHtml += `
                                <tr>
                                    <td>${item.nama_menu}</td>
                                    <td>${item.jumlah} x</td>
                                    <td>Rp ${parseInt(item.harga).toLocaleString()}</td>
                                    <td>Rp ${parseInt(item.subtotal).toLocaleString()}</td>
                                </tr>
                            `;
                        });

                        receiptHtml += `
                                <tr>
                                    <td colspan="3" style="text-align: right; padding-top: 10px; border-top: 1px dashed #ccc;"><strong>Total:</strong></td>
                                    <td style="padding-top: 10px; border-top: 1px dashed #ccc;"><strong>Rp ${total.toLocaleString()}</strong></td>
                                </tr>
                                </table>
                                <hr>
                                <div style="text-align: center; margin-top: 20px;">
                                    <p>Terima kasih telah berbelanja!</p>
                                    <p>www.coffeeshop.com</p>
                                </div>
                            </div>
                            <div style="margin-top: 20px; text-align: center;">
                                <button onclick="printReceipt()" style="background: #8B4513; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">
                                    <i class="fas fa-print"></i> Cetak Struk
                                </button>
                            </div>
                        `;

                        document.getElementById('printContent').innerHTML = receiptHtml;
                        document.getElementById('printModal').classList.add('show');
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Gagal memuat struk');
                    });
            });
        });

        // Close Modals
        document.getElementById('closeDetail').addEventListener('click', function() {
            document.getElementById('detailModal').classList.remove('show');
        });

        document.getElementById('closePrint').addEventListener('click', function() {
            document.getElementById('printModal').classList.remove('show');
        });

        // Close modals when clicking outside
        window.addEventListener('click', function(e) {
            if (e.target === document.getElementById('detailModal')) {
                document.getElementById('detailModal').classList.remove('show');
            }
            if (e.target === document.getElementById('printModal')) {
                document.getElementById('printModal').classList.remove('show');
            }
        });

        // Print receipt function
        function printReceipt() {
            const printContent = document.getElementById('receiptContent').innerHTML;
            const originalContent = document.body.innerHTML;

            document.body.innerHTML = printContent;
            window.print();
            document.body.innerHTML = originalContent;
            window.location.reload();
        }
    </script>
</body>

</html>