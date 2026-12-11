-- SkinPOS: setup ulang database DB_Skinpos
-- Tabel lama rusak (hanya .frm, tanpa file data), jadi dibuat ulang + seed data.

SET NAMES utf8mb4;

DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS cashier_shifts;
DROP TABLE IF EXISTS stock_audit_logs;
DROP TABLE IF EXISTS promotions;
DROP TABLE IF EXISTS members;
DROP TABLE IF EXISTS items;
DROP TABLE IF EXISTS users;

CREATE TABLE items (
  sku VARCHAR(20) NOT NULL,
  name VARCHAR(255) NOT NULL,
  type ENUM('Produk','Layanan') NOT NULL DEFAULT 'Produk',
  price INT NOT NULL DEFAULT 0,
  stock INT NOT NULL DEFAULT 0,
  exp VARCHAR(20) DEFAULT NULL,
  sold INT NOT NULL DEFAULT 0,
  is_critical_stock TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (sku)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE members (
  phone VARCHAR(20) NOT NULL,
  name VARCHAR(255) NOT NULL,
  birth_date DATE DEFAULT NULL,
  discount_rate DECIMAL(5,4) NOT NULL DEFAULT 0.1000,
  status_label VARCHAR(30) DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (phone)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE promotions (
  code VARCHAR(20) NOT NULL,
  name VARCHAR(255) NOT NULL,
  type VARCHAR(20) NOT NULL DEFAULT 'Discount',
  value_detail VARCHAR(50) NOT NULL,
  claims_count INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE orders (
  order_number VARCHAR(30) NOT NULL,
  cashier_id VARCHAR(100) DEFAULT NULL,
  member_id VARCHAR(20) DEFAULT NULL,
  items_json LONGTEXT NOT NULL,
  member_json LONGTEXT DEFAULT NULL,
  subtotal INT NOT NULL DEFAULT 0,
  discount_amount INT NOT NULL DEFAULT 0,
  total_amount INT NOT NULL DEFAULT 0,
  payment_method VARCHAR(20) DEFAULT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'completed',
  cancel_reason VARCHAR(255) DEFAULT NULL,
  voucher_json LONGTEXT DEFAULT NULL,
  amount_paid INT DEFAULT NULL,
  change_due INT NOT NULL DEFAULT 0,
  order_time VARCHAR(20) DEFAULT NULL,
  order_date VARCHAR(30) DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (order_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE cashier_shifts (
  id INT NOT NULL AUTO_INCREMENT,
  cashier_id VARCHAR(100) DEFAULT NULL,
  starting_cash INT NOT NULL DEFAULT 0,
  cash_sales INT NOT NULL DEFAULT 0,
  expected_cash INT NOT NULL DEFAULT 0,
  actual_cash INT NOT NULL DEFAULT 0,
  difference INT NOT NULL DEFAULT 0,
  notes VARCHAR(255) DEFAULT NULL,
  shift_start VARCHAR(20) DEFAULT NULL,
  shift_end VARCHAR(20) DEFAULT NULL,
  shift_date VARCHAR(30) DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE stock_audit_logs (
  id INT NOT NULL AUTO_INCREMENT,
  item_id VARCHAR(20) DEFAULT NULL,
  item_name VARCHAR(255) DEFAULT NULL,
  user_name VARCHAR(100) DEFAULT NULL,
  change_type VARCHAR(10) NOT NULL DEFAULT 'masuk',
  quantity INT NOT NULL DEFAULT 0,
  reason VARCHAR(255) DEFAULT NULL,
  log_time VARCHAR(20) DEFAULT NULL,
  log_date VARCHAR(30) DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE users (
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  passcode VARCHAR(20) NOT NULL DEFAULT '123',
  role VARCHAR(20) NOT NULL DEFAULT 'Cashier',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===== SEED DATA =====

INSERT INTO items (sku, name, type, price, stock, exp, sold) VALUES
  ('P01', 'Serum Vitamin C', 'Produk', 120000, 10, '15/12/2026', 0),
  ('P02', 'Sunscreen SPF 50', 'Produk', 85000, 15, '20/05/2026', 0),
  ('P03', 'Facial Wash Acne', 'Produk', 65000, 5, '25/10/2026', 0),
  ('P04', 'Skincare Cream Expired', 'Produk', 95000, 8, '10/01/2024', 0),
  ('T01', 'Treatment Glowing', 'Layanan', 250000, 999, '-', 0),
  ('T02', 'Acne Peeling', 'Layanan', 350000, 999, '-', 0);

INSERT INTO members (phone, name, birth_date, discount_rate) VALUES
  ('08123456789', 'Nanda', '1998-05-12', 0.1000),
  ('08987654321', 'Sarah', '2001-11-23', 0.1500);

INSERT INTO promotions (code, name, type, value_detail, claims_count, is_active) VALUES
  ('PRM-01', 'Ramadan Glow Up', 'Discount', '20%', 145, 1),
  ('BND-01', 'Acne Clear Bundle', 'Package', 'Special Price', 82, 1);

INSERT INTO users (name, email, password, passcode, role) VALUES
  ('Admin IT', 'admin@skinpos.id', 'admin123', '123', 'AdminIT'),
  ('Kasir', 'cashier@skinpos.id', 'cashier123', '123', 'Cashier'),
  ('Manager', 'manager@skinpos.id', 'manager123', '123', 'Manager'),
  ('Marketing', 'marketing@skinpos.id', 'marketing123', '123', 'Marketing');

INSERT INTO stock_audit_logs (item_id, item_name, user_name, change_type, quantity, reason, log_time, log_date) VALUES
  ('P01', 'Serum Vitamin C', 'Gudang', 'masuk', 50, 'Restock Mingguan', '08:15', '2026-11-08'),
  ('P03', 'Facial Wash Acne', 'Elberth', 'keluar', 2, 'Barang Rusak (Bocor)', '10:30', '2026-11-08');
