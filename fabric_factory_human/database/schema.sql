CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(100) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS suppliers (
    supplier_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(50) DEFAULT NULL,
    email VARCHAR(255) DEFAULT NULL,
    address TEXT DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS fabrics (
    fabric_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    type VARCHAR(100) DEFAULT NULL,
    color VARCHAR(100) DEFAULT NULL,
    quantity DECIMAL(12,2) NOT NULL DEFAULT 0,
    unit_price DECIMAL(12,2) NOT NULL DEFAULT 0,
    min_quantity INT DEFAULT 0,
    minimum_quantity INT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS fabric_suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fabric_id INT NOT NULL,
    supplier_id INT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_fabric_suppliers_fabric FOREIGN KEY (fabric_id) REFERENCES fabrics(fabric_id) ON DELETE CASCADE,
    CONSTRAINT fk_fabric_suppliers_supplier FOREIGN KEY (supplier_id) REFERENCES suppliers(supplier_id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS production_lines (
    line_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    capacity DECIMAL(12,2) DEFAULT 0,
    status VARCHAR(50) DEFAULT 'Active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS production_orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    line_id INT NOT NULL,
    fabric_id INT NOT NULL,
    quantity DECIMAL(12,2) NOT NULL,
    start_date DATETIME NOT NULL,
    end_date DATETIME DEFAULT NULL,
    status ENUM('pending','in_progress','completed','cancelled') DEFAULT 'pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_production_orders_line FOREIGN KEY (line_id) REFERENCES production_lines(line_id),
    CONSTRAINT fk_production_orders_fabric FOREIGN KEY (fabric_id) REFERENCES fabrics(fabric_id)
);

CREATE TABLE IF NOT EXISTS finished_products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    quantity DECIMAL(12,2) NOT NULL,
    production_date DATETIME NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_finished_products_order FOREIGN KEY (order_id) REFERENCES production_orders(order_id)
);

CREATE TABLE IF NOT EXISTS stock_movements (
    movement_id INT AUTO_INCREMENT PRIMARY KEY,
    fabric_id INT NOT NULL,
    type ENUM('IN','OUT','WASTE') NOT NULL,
    quantity DECIMAL(12,2) NOT NULL,
    note TEXT NULL,
    date DATETIME NOT NULL,
    user_id INT DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_stock_movements_fabric FOREIGN KEY (fabric_id) REFERENCES fabrics(fabric_id),
    CONSTRAINT fk_stock_movements_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS notifications (
    notification_id INT AUTO_INCREMENT PRIMARY KEY,
    type VARCHAR(50) NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT,
    is_read TINYINT(1) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS returns (
    return_id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(255) NOT NULL,
    quantity INT NOT NULL,
    reason TEXT,
    date DATE NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS system_settings (
    `key` VARCHAR(100) PRIMARY KEY,
    `value` TEXT,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT IGNORE INTO system_settings (`key`, `value`) VALUES
('factory_name', ''),
('factory_email', ''),
('factory_phone', ''),
('factory_address', '');

CREATE TABLE IF NOT EXISTS costs (
    cost_id INT AUTO_INCREMENT PRIMARY KEY,
    cost_type VARCHAR(100) NOT NULL,
    batch_number VARCHAR(100),
    product_name VARCHAR(255),
    quantity INT DEFAULT 0,
    price DECIMAL(10,2) DEFAULT 0,
    date DATE NOT NULL
);
