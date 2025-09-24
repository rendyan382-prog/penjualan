<?php
session_start();

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

require_once 'koneksi.php';

// Inisialisasi keranjang belanja jika belum ada
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Proses tambah produk ke keranjang
if (isset($_GET['add'])) {
    $product_id = (int)$_GET['add'];
    
    // Ambil data produk
    $product_query = "SELECT * FROM products WHERE id = ?";
    $stmt = $conn->prepare($product_query);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $product = $result->fetch_assoc();
        
        // Cek apakah produk sudah ada di keranjang
        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $product_id) {
                $item['qty'] += 1;
                $found = true;
                break;
            }
        }
        
        // Jika belum ada, tambahkan ke keranjang
        if (!$found) {
            $_SESSION['cart'][] = [
                'id' => $product['id'],
                'sku' => $product['sku'],
                'nama' => $product['nama'],
                'harga' => $product['harga_jual'],
                'qty' => 1
            ];
        }
    }
    
    header('Location: pos.php');
    exit;
}

// Proses update kuantitas
if (isset($_POST['update_qty'])) {
    $product_id = (int)$_POST['product_id'];
    $qty = (int)$_POST['qty'];
    
    if ($qty > 0) {
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $product_id) {
                $item['qty'] = $qty;
                break;
            }
        }
    } else {
        // Hapus item jika qty = 0
        $_SESSION['cart'] = array_filter($_SESSION['cart'], function($item) use ($product_id) {
            return $item['id'] != $product_id;
        });
    }
    
    header('Location: pos.php');
    exit;
}

// Proses hapus item
if (isset($_GET['remove'])) {
    $product_id = (int)$_GET['remove'];
    
    $_SESSION['cart'] = array_filter($_SESSION['cart'], function($item) use ($product_id) {
        return $item['id'] != $product_id;
    });
    
    header('Location: pos.php');
    exit;
}

// Proses kosongkan keranjang
if (isset($_GET['clear'])) {
    $_SESSION['cart'] = [];
    header('Location: pos.php');
    exit;
}

// Ambil data pelanggan untuk dropdown
$customers_query = "SELECT * FROM customers ORDER BY nama";
$customers_result = $conn->query($customers_query);

// Ambil data produk untuk autocomplete
$products_query = "SELECT id, sku, nama, harga_jual, stok FROM products WHERE stok > 0 ORDER BY nama";
$products_result = $conn->query($products_query);

// Hitung total
$total_amount = 0;
$total_items = 0;
foreach ($_SESSION['cart'] as $item) {
    $total_amount += $item['harga'] * $item['qty'];
    $total_items += $item['qty'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir/POS - Aplikasi Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="assets/css/style.css" rel="stylesheet">
    <style>
        .product-search {
            position: relative;
        }
        .search-results {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #ddd;
            border-top: none;
            max-height: 200px;
            overflow-y: auto;
            z-index: 1000;
        }
        .search-result-item {
            padding: 8px 12px;
            cursor: pointer;
            border-bottom: 1px solid #eee;
        }
        .search-result-item:hover {
            background-color: #f8f9fa;
        }
    </style>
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
                        <a class="nav-link" href="sales_list.php">Transaksi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="pos.php">Kasir</a>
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
                <h1>Kasir/POS</h1>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Tambah Produk</h5>
                    </div>
                    <div class="card-body">
                        <div class="product-search">
                            <input type="text" class="form-control" id="productSearch" placeholder="Cari produk berdasarkan nama atau SKU...">
                            <div id="searchResults" class="search-results d-none"></div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Keranjang Belanja</h5>
                        <?php if (!empty($_SESSION['cart'])): ?>
                            <a href="pos.php?clear=1" class="btn btn-sm btn-outline-danger" onclick="return confirm('Kosongkan keranjang?')">
                                <i class="bi bi-trash"></i> Kosongkan
                            </a>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <?php if (empty($_SESSION['cart'])): ?>
                            <div class="alert alert-info">
                                Keranjang belanja masih kosong. Silakan tambahkan produk.
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Produk</th>
                                            <th>Harga</th>
                                            <th>Qty</th>
                                            <th>Subtotal</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($_SESSION['cart'] as $item): ?>
                                            <tr>
                                                <td>
                                                    <div><?php echo htmlspecialchars($item['nama']); ?></div>
                                                    <small class="text-muted">SKU: <?php echo htmlspecialchars($item['sku']); ?></small>
                                                </td>
                                                <td>Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                                                <td>
                                                    <form method="POST" action="pos.php" class="d-flex">
                                                        <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                                        <input type="number" name="qty" class="form-control form-control-sm" value="<?php echo $item['qty']; ?>" min="1" style="width: 70px;">
                                                        <button type="submit" name="update_qty" class="btn btn-sm btn-outline-primary ms-1">
                                                            <i class="bi bi-arrow-clockwise"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                                <td>Rp <?php echo number_format($item['harga'] * $item['qty'], 0, ',', '.'); ?></td>
                                                <td>
                                                    <a href="pos.php?remove=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus item ini?')">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="3">Total</th>
                                            <th>Rp <?php echo number_format($total_amount, 0, ',', '.'); ?></th>
                                            <th></th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Checkout</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($_SESSION['cart'])): ?>
                            <div class="alert alert-warning">
                                Keranjang belanja masih kosong.
                            </div>
                        <?php else: ?>
                            <form method="POST" action="process_sale.php">
                                <div class="mb-3">
                                    <label for="customer_id" class="form-label">Pelanggan</label>
                                    <select class="form-select" id="customer_id" name="customer_id">
                                        <option value="">-- Pelanggan Umum --</option>
                                        <?php while ($customer = $customers_result->fetch_assoc()): ?>
                                            <option value="<?php echo $customer['id']; ?>">
                                                <?php echo htmlspecialchars($customer['nama']); ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="pembayaran_method" class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                                    <select class="form-select" id="pembayaran_method" name="pembayaran_method" required>
                                        <option value="">-- Pilih Metode --</option>
                                        <option value="Tunai">Tunai</option>
                                        <option value="Kartu Debit">Kartu Debit</option>
                                        <option value="Kartu Kredit">Kartu Kredit</option>
                                        <option value="Transfer Bank">Transfer Bank</option>
                                        <option value="E-Wallet">E-Wallet</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Ringkasan Pembayaran</label>
                                    <table class="table table-sm">
                                        <tr>
                                            <td>Total Item:</td>
                                            <td class="text-end"><?php echo $total_items; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Total Bayar:</td>
                                            <td class="text-end fw-bold">Rp <?php echo number_format($total_amount, 0, ',', '.'); ?></td>
                                        </tr>
                                    </table>
                                </div>
                                
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-check-circle"></i> Proses Pembayaran
                                    </button>
                                    <a href="pos.php?clear=1" class="btn btn-outline-danger" onclick="return confirm('Batalkan transaksi?')">
                                        <i class="bi bi-x-circle"></i> Batal
                                    </a>
                                </div>
                            </form>
                        <?php endif; ?>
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
    <script>
        // Data produk untuk autocomplete
        const products = [
            <?php 
            // Reset result pointer
            $products_result->data_seek(0);
            while ($product = $products_result->fetch_assoc()): ?>
                {
                    id: <?php echo $product['id']; ?>,
                    sku: "<?php echo addslashes($product['sku']); ?>",
                    nama: "<?php echo addslashes($product['nama']); ?>",
                    harga: <?php echo $product['harga_jual']; ?>,
                    stok: <?php echo $product['stok']; ?>
                },
            <?php endwhile; ?>
        ];

        // Autocomplete functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('productSearch');
            const searchResults = document.getElementById('searchResults');
            
            searchInput.addEventListener('input', function() {
                const query = this.value.toLowerCase().trim();
                
                if (query.length < 2) {
                    searchResults.classList.add('d-none');
                    return;
                }
                
                const filteredProducts = products.filter(product => 
                    product.nama.toLowerCase().includes(query) || 
                    product.sku.toLowerCase().includes(query)
                );
                
                if (filteredProducts.length === 0) {
                    searchResults.innerHTML = '<div class="search-result-item">Tidak ada produk yang ditemukan</div>';
                } else {
                    searchResults.innerHTML = filteredProducts.map(product => `
                        <div class="search-result-item" data-id="${product.id}">
                            <strong>${product.nama}</strong> (SKU: ${product.sku})<br>
                            <small>Rp ${product.harga.toLocaleString('id-ID')} | Stok: ${product.stok}</small>
                        </div>
                    `).join('');
                }
                
                searchResults.classList.remove('d-none');
            });
            
            // Handle click on search result
            searchResults.addEventListener('click', function(e) {
                const item = e.target.closest('.search-result-item');
                if (item && item.dataset.id) {
                    const productId = item.dataset.id;
                    window.location.href = `pos.php?add=${productId}`;
                }
            });
            
            // Hide search results when clicking outside
            document.addEventListener('click', function(e) {
                if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                    searchResults.classList.add('d-none');
                }
            });
        });
    </script>
    <script src="assets/js/script.js"></script>
</body>
</html>