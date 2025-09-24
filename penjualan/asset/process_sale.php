<?php
session_start();

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

// Cek apakah keranjang tidak kosong
if (empty($_SESSION['cart'])) {
    $_SESSION['error'] = "Keranjang belanja kosong!";
    header('Location: pos.php');
    exit;
}

require_once 'koneksi.php';

// Ambil data dari form
$customer_id = empty($_POST['customer_id']) ? null : (int)$_POST['customer_id'];
$pembayaran_method = $conn->real_escape_string($_POST['pembayaran_method']);

// Hitung total
$total_amount = 0;
$total_items = 0;
foreach ($_SESSION['cart'] as $item) {
    $total_amount += $item['harga'] * $item['qty'];
    $total_items += $item['qty'];
}

// Generate nomor invoice unik
$date = date('Ymd');
$random = strtoupper(substr(md5(uniqid(rand(), true)), 0, 4));
$invoice_no = "INV/{$date}/{$random}";

// Mulai transaksi
$conn->begin_transaction();

try {
    // Insert data penjualan
    $sales_query = "INSERT INTO sales (invoice_no, customer_id, total_amount, total_items, pembayaran_method) 
                    VALUES (?, ?, ?, ?, ?)";
    $sales_stmt = $conn->prepare($sales_query);
    $sales_stmt->bind_param("sidis", $invoice_no, $customer_id, $total_amount, $total_items, $pembayaran_method);
    $sales_stmt->execute();
    
    // Dapatkan ID penjualan yang baru saja dibuat
    $sale_id = $conn->insert_id;
    
    // Insert detail penjualan dan update stok
    foreach ($_SESSION['cart'] as $item) {
        $product_id = $item['id'];
        $qty = $item['qty'];
        $price = $item['harga'];
        $subtotal = $price * $qty;
        
        // Insert detail penjualan
        $sale_items_query = "INSERT INTO sale_items (sale_id, product_id, qty, price, subtotal) 
                             VALUES (?, ?, ?, ?, ?)";
        $sale_items_stmt = $conn->prepare($sale_items_query);
        $sale_items_stmt->bind_param("iiidd", $sale_id, $product_id, $qty, $price, $subtotal);
        $sale_items_stmt->execute();
        
        // Update stok produk
        $update_stock_query = "UPDATE products SET stok = stok - ? WHERE id = ? AND stok >= ?";
        $update_stock_stmt = $conn->prepare($update_stock_query);
        $update_stock_stmt->bind_param("iii", $qty, $product_id, $qty);
        $update_stock_stmt->execute();
        
        // Cek apakah stok berhasil dikurangi
        if ($update_stock_stmt->affected_rows === 0) {
            throw new Exception("Stok produk tidak mencukupi untuk ID: {$product_id}");
        }
    }
    
    // Commit transaksi
    $conn->commit();
    
    // Kosongkan keranjang
    $_SESSION['cart'] = [];
    
    // Simpan invoice_no ke session untuk ditampilkan di halaman sukses
    $_SESSION['last_invoice'] = $invoice_no;
    
    // Redirect ke halaman sukses
    header('Location: pos.php?success=1');
    exit;
    
} catch (Exception $e) {
    // Rollback transaksi
    $conn->rollback();
    
    $_SESSION['error'] = "Gagal memproses transaksi: " . $e->getMessage();
    header('Location: pos.php');
    exit;
}
?>