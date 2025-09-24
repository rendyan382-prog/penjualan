<?php
session_start();

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

require_once 'koneksi.php';

// Get today's date
$today = date('Y-m-d');

// Get today's sales summary
$sales_query = "SELECT COUNT(*) as total_sales, SUM(total_amount) as total_revenue 
               FROM sales 
               WHERE DATE(created_at) = '$today'";
$sales_result = $conn->query($sales_query);
$sales_summary = $sales_result->fetch_assoc();

// Get low stock products
$low_stock_query = "SELECT COUNT(*) as low_stock_count 
                   FROM products 
                   WHERE stok <= 10";
$low_stock_result = $conn->query($low_stock_query);
$low_stock_summary = $low_stock_result->fetch_assoc();

// Get out of stock products
$out_of_stock_query = "SELECT COUNT(*) as out_of_stock_count 
                      FROM products 
                      WHERE stok = 0";
$out_of_stock_result = $conn->query($out_of_stock_query);
$out_of_stock_summary = $out_of_stock_result->fetch_assoc();

// Get recent sales
$recent_sales_query = "SELECT s.invoice_no, c.nama as customer_nama, s.total_amount, s.created_at 
                      FROM sales s 
                      LEFT JOIN customers c ON s.customer_id = c.id 
                      ORDER BY s.created_at DESC 
                      LIMIT 5";
$recent_sales_result = $conn->query($recent_sales_query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Aplikasi Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="admin_dashboard.php">Admin Dashboard</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="admin_dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="sales_list.php">Transaksi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pos.php">Kasir</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['admin_name']); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        <div class="row mb-4">
            <div class="col-md-12">
                <h1>Dashboard Admin</h1>
                <p class="text-muted">Selamat datang, <?php echo htmlspecialchars($_SESSION['admin_name']); ?>!</p>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="row mb-4">
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title">Penjualan Hari Ini</h5>
                                <h3><?php echo $sales_summary['total_sales'] ?? 0; ?></h3>
                            </div>
                            <div class="align-self-center">
                                <i class="bi bi-cart-check fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title">Pendapatan Hari Ini</h5>
                                <h3>Rp <?php echo number_format($sales_summary['total_revenue'] ?? 0, 0, ',', '.'); ?></h3>
                            </div>
                            <div class="align-self-center">
                                <i class="bi bi-cash-stack fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title">Stok Menipis</h5>
                                <h3><?php echo $low_stock_summary['low_stock_count']; ?></h3>
                            </div>
                            <div class="align-self-center">
                                <i class="bi bi-exclamation-triangle fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card bg-danger text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title">Stok Habis</h5>
                                <h3><?php echo $out_of_stock_summary['out_of_stock_count']; ?></h3>
                            </div>
                            <div class="align-self-center">
                                <i class="bi bi-x-circle fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Sales -->
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Transaksi Terbaru</h5>
                        <a href="sales_list.php" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                    </div>
                    <div class="card-body">
                        <?php if ($recent_sales_result->num_rows > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Invoice</th>
                                            <th>Pelanggan</th>
                                            <th>Total</th>
                                            <th>Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($sale = $recent_sales_result->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($sale['invoice_no']); ?></td>
                                                <td><?php echo $sale['customer_nama'] ? htmlspecialchars($sale['customer_nama']) : '-'; ?></td>
                                                <td>Rp <?php echo number_format($sale['total_amount'], 0, ',', '.'); ?></td>
                                                <td><?php echo date('d/m/Y H:i', strtotime($sale['created_at'])); ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">
                                Belum ada transaksi hari ini.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Menu Cepat</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="product_form.php" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Tambah Produk
                            </a>
                            <a href="pos.php" class="btn btn-success">
                                <i class="bi bi-cash"></i> Kasir/POS
                            </a>
                            <a href="products.php" class="btn btn-info">
                                <i class="bi bi-box-seam"></i> Kelola Produk
                            </a>
                            <a href="sales_list.php" class="btn btn-secondary">
                                <i class="bi bi-receipt"></i> Daftar Transaksi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-light mt-5 py-3">
        <div class="container text-center">
            <p class="mb-0">&copy; <?php echo date('Y'); ?> Aplikasi Penjualan. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>

