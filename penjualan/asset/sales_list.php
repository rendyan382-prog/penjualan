<?php
session_start();

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

require_once 'koneksi.php';

// Proses export CSV
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    // Ambil parameter filter
    $date_from = isset($_GET['date_from']) ? $conn->real_escape_string($_GET['date_from']) : '';
    $date_to = isset($_GET['date_to']) ? $conn->real_escape_string($_GET['date_to']) : '';
    
    // Query untuk data penjualan
    $where = [];
    if (!empty($date_from)) {
        $where[] = "DATE(s.created_at) >= '$date_from'";
    }
    if (!empty($date_to)) {
        $where[] = "DATE(s.created_at) <= '$date_to'";
    }
    
    $where_clause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";
    
    $sales_query = "SELECT s.invoice_no, c.nama as customer_nama, s.total_amount, s.total_items, s.pembayaran_method, s.created_at
                   FROM sales s
                   LEFT JOIN customers c ON s.customer_id = c.id
                   $where_clause
                   ORDER BY s.created_at DESC";
    $sales_result = $conn->query($sales_query);
    
    // Set header untuk download CSV
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=penjualan_' . date('YmdHis') . '.csv');
    
    // Buat file CSV
    $output = fopen('php://output', 'w');
    
    // Header CSV
    fputcsv($output, ['Invoice', 'Pelanggan', 'Total', 'Jumlah Item', 'Metode Pembayaran', 'Tanggal']);
    
    // Data CSV
    while ($sale = $sales_result->fetch_assoc()) {
        fputcsv($output, [
            $sale['invoice_no'],
            $sale['customer_nama'] ?: 'Pelanggan Umum',
            $sale['total_amount'],
            $sale['total_items'],
            $sale['pembayaran_method'],
            $sale['created_at']
        ]);
    }
    
    fclose($output);
    exit;
}

// Ambil parameter filter
$date_from = isset($_GET['date_from']) ? $conn->real_escape_string($_GET['date_from']) : '';
$date_to = isset($_GET['date_to']) ? $conn->real_escape_string($_GET['date_to']) : '';

// Query untuk data penjualan dengan filter
$where = [];
if (!empty($date_from)) {
    $where[] = "DATE(s.created_at) >= '$date_from'";
}
if (!empty($date_to)) {
    $where[] = "DATE(s.created_at) <= '$date_to'";
}

$where_clause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

$sales_query = "SELECT s.*, c.nama as customer_nama
               FROM sales s
               LEFT JOIN customers c ON s.customer_id = c.id
               $where_clause
               ORDER BY s.created_at DESC";
$sales_result = $conn->query($sales_query);

// Hitung total penjualan
$total_sales = 0;
$total_revenue = 0;
if ($sales_result->num_rows > 0) {
    $sales_data = $sales_result->fetch_all(MYSQLI_ASSOC);
    foreach ($sales_data as $sale) {
        $total_sales++;
        $total_revenue += $sale['total_amount'];
    }
    // Reset pointer
    $sales_result->data_seek(0);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Transaksi - Aplikasi Penjualan</title>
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
                        <a class="nav-link" href="admin_dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="sales_list.php">Transaksi</a>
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
            <div class="col-md-8">
                <h1>Daftar Transaksi</h1>
            </div>
            <div class="col-md-4 text-end">
                <a href="pos.php" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i> Transaksi Baru
                </a>
            </div>
        </div>

        <!-- Filter & Export -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="sales_list.php" class="row g-3">
                    <div class="col-md-4">
                        <label for="date_from" class="form-label">Dari Tanggal</label>
                        <input type="date" class="form-control" id="date_from" name="date_from" value="<?php echo htmlspecialchars($date_from); ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="date_to" class="form-label">Sampai Tanggal</label>
                        <input type="date" class="form-control" id="date_to" name="date_to" value="<?php echo htmlspecialchars($date_to); ?>">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <div class="btn-group w-100">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-funnel"></i> Filter
                            </button>
                            <a href="sales_list.php?export=csv<?php echo !empty($date_from) ? '&date_from=' . $date_from : ''; ?><?php echo !empty($date_to) ? '&date_to=' . $date_to : ''; ?>" class="btn btn-success">
                                <i class="bi bi-download"></i> Export CSV
                            </a>
                            <a href="sales_list.php" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-clockwise"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Summary -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title">Total Transaksi</h5>
                                <h3><?php echo $total_sales; ?></h3>
                            </div>
                            <div class="align-self-center">
                                <i class="bi bi-receipt fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title">Total Pendapatan</h5>
                                <h3>Rp <?php echo number_format($total_revenue, 0, ',', '.'); ?></h3>
                            </div>
                            <div class="align-self-center">
                                <i class="bi bi-cash-stack fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sales Table -->
        <div class="card">
            <div class="card-body">
                <?php if ($sales_result->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Invoice</th>
                                    <th>Tanggal</th>
                                    <th>Pelanggan</th>
                                    <th>Total</th>
                                    <th>Item</th>
                                    <th>Metode Pembayaran</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($sale = $sales_result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($sale['invoice_no']); ?></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($sale['created_at'])); ?></td>
                                        <td><?php echo $sale['customer_nama'] ? htmlspecialchars($sale['customer_nama']) : 'Pelanggan Umum'; ?></td>
                                        <td>Rp <?php echo number_format($sale['total_amount'], 0, ',', '.'); ?></td>
                                        <td><?php echo $sale['total_items']; ?></td>
                                        <td><?php echo htmlspecialchars($sale['pembayaran_method']); ?></td>
                                        <td>
                                            <a href="sale_detail.php?id=<?php echo $sale['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye"></i> Detail
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        Tidak ada transaksi yang ditemukan.
                    </div>
                <?php endif; ?>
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