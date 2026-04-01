

CREATE DATABASE IF NOT EXISTS pos_system;
USE pos_system;

CREATE TABLE IF NOT EXISTS users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50)  NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role     VARCHAR(20)  NOT NULL DEFAULT 'cashier'
);

INSERT INTO users (username, password, role) VALUES
('admin',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('cashier1', '$2y$10$TKh8H1.PfbuSeX7tZUKVluzvAQvj7Q/p4T3c2KHK4kAWVhMqBP1Ny', 'cashier');

CREATE TABLE IF NOT EXISTS products (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100)   NOT NULL,
    price      DECIMAL(10,2)  NOT NULL,
    stock      INT            NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (name, price, stock) VALUES
('Notebook',        500.00, 30),
('Pen (Blue)',       50.00, 100),
('Ruler',           150.00, 50),
('Eraser',           75.00, 80),
('Pencil Case',     300.00, 25),
('Highlighter',     200.00, 60),
('Stapler',         750.00, 15),
('Scissors',        400.00, 20),
('Tape Roll',       120.00, 45),
('Calculator',     2500.00, 10);

-- ── SALES TABLE ──────────────────────────
CREATE TABLE IF NOT EXISTS sales (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    cashier_id INT            NOT NULL,
    total      DECIMAL(10,2)  NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cashier_id) REFERENCES users(id)
);

-- ── SALE ITEMS TABLE ─────────────────────
CREATE TABLE IF NOT EXISTS sale_items (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    sale_id    INT            NOT NULL,
    product_id INT            NOT NULL,
    quantity   INT            NOT NULL,
    price      DECIMAL(10,2)  NOT NULL,
    FOREIGN KEY (sale_id)    REFERENCES sales(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);