<?php
session_start();

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

require_once 'koneksi.php';

// Cek aksi yang diminta
$action = isset($_GET['action']) ? $_GET['action'] : '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($action === 'delete') {
    // Hapus produk
    $query = "DELETE FROM products WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        // Jika ada gambar, hapus juga file gambar
        $product_query = "SELECT gambar_path FROM products WHERE id = ?";
        $product_stmt = $conn->prepare($product_query);
        $product_stmt->bind_param("i", $id);
        $product_stmt->execute();
        $result = $product_stmt->get_result();
        
        if ($result->num_rows === 1) {
            $product = $result->fetch_assoc();
            if (!empty($product['gambar_path']) && file_exists($product['gambar_path'])) {
                unlink($product['gambar_path']);
            }
        }
        
        $_SESSION['success'] = "Produk berhasil dihapus!";
    } else {
        $_SESSION['error'] = "Gagal menghapus produk: " . $conn->error;
    }
    
    header('Location: products.php');
    exit;
} else {
    // Proses tambah/edit produk
    $product_id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $sku = $conn->real_escape_string($_POST['sku']);
    $nama = $conn->real_escape_string($_POST['nama']);
    $category_id = empty($_POST['category_id']) ? null : (int)$_POST['category_id'];
    $deskripsi = $conn->real_escape_string($_POST['deskripsi']);
    $harga_jual = (float)$_POST['harga_jual'];
    $harga_beli = empty($_POST['harga_beli']) ? null : (float)$_POST['harga_beli'];
    $stok = (int)$_POST['stok'];
    
    // Validasi SKU unik
    $sku_check_query = "SELECT id FROM products WHERE sku = ? AND id != ?";
    $sku_check_stmt = $conn->prepare($sku_check_query);
    $sku_check_stmt->bind_param("si", $sku, $product_id);
    $sku_check_stmt->execute();
    $sku_check_result = $sku_check_stmt->get_result();
    
    if ($sku_check_result->num_rows > 0) {
        $_SESSION['error'] = "SKU sudah digunakan oleh produk lain!";
        header('Location: product_form.php' . ($product_id > 0 ? '?id=' . $product_id : ''));
        exit;
    }
    
    // Proses upload gambar jika ada
    $gambar_path = null;
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['gambar'];
        $file_name = $file['name'];
        $file_tmp = $file['tmp_name'];
        $file_size = $file['size'];
        $file_error = $file['error'];
        
        // Cek ekstensi file
        $allowed_ext = ['jpg', 'jpeg', 'png'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        if (!in_array($file_ext, $allowed_ext)) {
            $_SESSION['error'] = "Hanya file JPG dan PNG yang diperbolehkan!";
            header('Location: product_form.php' . ($product_id > 0 ? '?id=' . $product_id : ''));
            exit;
        }
        
        // Cek ukuran file (max 2MB)
        if ($file_size > 2097152) {
            $_SESSION['error'] = "Ukuran file maksimal 2MB!";
            header('Location: product_form.php' . ($product_id > 0 ? '?id=' . $product_id : ''));
            exit;
        }
        
        // Buat nama file unik
        $new_file_name = uniqid('product_', true) . '.' . $file_ext;
        $upload_dir = 'assets/uploads/products/';
        
        // Buat folder jika belum ada
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $upload_path = $upload_dir . $new_file_name;
        
        // Pindahkan file
        if (move_uploaded_file($file_tmp, $upload_path)) {
            $gambar_path = $upload_path;
            
            // Jika edit produk dan ada gambar lama, hapus gambar lama
            if ($product_id > 0) {
                $old_product_query = "SELECT gambar_path FROM products WHERE id = ?";
                $old_product_stmt = $conn->prepare($old_product_query);
                $old_product_stmt->bind_param("i", $product_id);
                $old_product_stmt->execute();
                $old_result = $old_product_stmt->get_result();
                
                if ($old_result->num_rows === 1) {
                    $old_product = $old_result->fetch_assoc();
                    if (!empty($old_product['gambar_path']) && file_exists($old_product['gambar_path'])) {
                        unlink($old_product['gambar_path']);
                    }
                }
            }
        } else {
            $_SESSION['error'] = "Gagal mengupload gambar!";
            header('Location: product_form.php' . ($product_id > 0 ? '?id=' . $product_id : ''));
            exit;
        }
    }
    
    if ($product_id > 0) {
        // Update produk
        $query = "UPDATE products SET 
                  sku = ?, 
                  nama = ?, 
                  category_id = ?, 
                  deskripsi = ?, 
                  harga_jual = ?, 
                  harga_beli = ?, 
                  stok = ?";
        
        // Tambahkan gambar_path jika ada gambar baru
        if ($gambar_path) {
            $query .= ", gambar_path = ?";
        }
        
        $query .= " WHERE id = ?";
        
        $stmt = $conn->prepare($query);
        
        if ($gambar_path) {
            $stmt->bind_param("ssisddsi", $sku, $nama, $category_id, $deskripsi, $harga_jual, $harga_beli, $stok, $gambar_path, $product_id);
        } else {
            $stmt->bind_param("ssisddi", $sku, $nama, $category_id, $deskripsi, $harga_jual, $harga_beli, $stok, $product_id);
        }
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Produk berhasil diperbarui!";
        } else {
            $_SESSION['error'] = "Gagal memperbarui produk: " . $conn->error;
        }
    } else {
        // Insert produk baru
        $query = "INSERT INTO products (sku, nama, category_id, deskripsi, harga_jual, harga_beli, stok, gambar_path) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssisddis", $sku, $nama, $category_id, $deskripsi, $harga_jual, $harga_beli, $stok, $gambar_path);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Produk berhasil ditambahkan!";
        } else {
            $_SESSION['error'] = "Gagal menambahkan produk: " . $conn->error;
        }
    }
    
    header('Location: products.php');
    exit;
}
?>