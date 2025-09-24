CREATE DATABASE IF NOT EXISTS penjualan_db;
USE penjualan_db;

-- Tabel admins
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel categories
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE
);

-- Tabel products
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sku VARCHAR(50) NOT NULL UNIQUE,
    nama VARCHAR(200) NOT NULL,
    category_id INT,
    deskripsi TEXT,
    harga_jual DECIMAL(10,2) NOT NULL,
    harga_beli DECIMAL(10,2),
    stok INT NOT NULL DEFAULT 0,
    gambar_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Tabel customers
CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    telepon VARCHAR(20),
    alamat TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel sales
CREATE TABLE IF NOT EXISTS sales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    invoice_no VARCHAR(20) NOT NULL UNIQUE,
    customer_id INT,
    total_amount DECIMAL(10,2) NOT NULL,
    total_items INT NOT NULL,
    pembayaran_method VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL
);

-- Tabel sale_items
CREATE TABLE IF NOT EXISTS sale_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sale_id INT NOT NULL,
    product_id INT NOT NULL,
    qty INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (sale_id) REFERENCES sales(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Index untuk optimasi
CREATE INDEX idx_sku ON products(sku);
CREATE INDEX idx_email ON customers(email);
CREATE INDEX idx_invoice_no ON sales(invoice_no);

-- Insert sample data
-- Admin sample
INSERT INTO admins (nama, email, password_hash) VALUES 
('Admin User', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); -- password: password

-- Categories sample
INSERT INTO categories (nama, slug) VALUES 
('Elektronik', 'elektronik'),
('Pakaian', 'pakaian'),
('Makanan', 'makanan'),
('Minuman', 'minuman'),
('Alat Tulis', 'alat-tulis');

-- Products sample
INSERT INTO products (sku, nama, category_id, deskripsi, harga_jual, harga_beli, stok, gambar_path) VALUES 
('ELK001', 'Laptop ASUS X441BA', 1, 'Laptop dengan AMD A4 processor', 5499000.00, 4900000.00, 10, NULL),
('ELK002', 'Smartphone Samsung Galaxy A10', 1, 'Smartphone dengan layar 6.2 inch', 1599000.00, 1400000.00, 15, NULL),
('PAK001', 'Kemeja Batik Pria', 2, 'Kemeja batik dengan bahan katun', 150000.00, 100000.00, 20, NULL),
('PAK002', 'Dress Wanita', 2, 'Dress dengan bahan denim', 250000.00, 180000.00, 12, NULL),
('MAK001', 'Mie Instan Goreng', 3, 'Mie instan rasa goreng', 2500.00, 2000.00, 100, NULL),
('MIN001', 'Air Mineral Botol', 4, 'Air mineral kemasan 600ml', 3500.00, 2500.00, 200, NULL),
('ATK001', 'Pulpen Ballpoint', 5, 'Pulpen dengan tinta hitam', 5000.00, 3500.00, 50, NULL);

-- Customers sample
INSERT INTO customers (nama, email, telepon, alamat) VALUES 
('Budi Santoso', 'budi@example.com', '081234567890', 'Jl. Merdeka No. 10, Jakarta'),
('Siti Nurhaliza', 'siti@example.com', '082345678901', 'Jl. Sudirman No. 20, Bandung'),
('Ahmad Dahlan', 'ahmad@example.com', '083456789012', 'Jl. Gatot Subroto No. 30, Surabaya');