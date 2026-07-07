-- Migration for existing restaurant_system databases
USE restaurant_system;

CREATE TABLE IF NOT EXISTS restaurant_tables (
    table_id INT AUTO_INCREMENT PRIMARY KEY,
    table_number VARCHAR(20) NOT NULL UNIQUE,
    capacity INT NOT NULL DEFAULT 4,
    status ENUM('Available', 'Occupied', 'Reserved') NOT NULL DEFAULT 'Available'
);

CREATE TABLE IF NOT EXISTS table_departure_notifications (
    notification_id INT AUTO_INCREMENT PRIMARY KEY,
    table_id INT NOT NULL,
    staff_id INT NOT NULL,
    status ENUM('pending', 'acknowledged') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (table_id) REFERENCES restaurant_tables(table_id) ON DELETE CASCADE,
    FOREIGN KEY (staff_id) REFERENCES users(id) ON DELETE CASCADE
);

ALTER TABLE users MODIFY role ENUM('admin', 'staff', 'cashier', 'customer') NOT NULL DEFAULT 'staff';
UPDATE users SET role = 'staff' WHERE role = 'customer';

ALTER TABLE orders ADD COLUMN IF NOT EXISTS order_ref VARCHAR(20) NULL;
ALTER TABLE orders ADD COLUMN IF NOT EXISTS table_id INT NULL;
ALTER TABLE orders ADD COLUMN IF NOT EXISTS cashier_id INT NULL;
ALTER TABLE orders ADD COLUMN IF NOT EXISTS payment_status ENUM('pending', 'paid') DEFAULT 'pending';
ALTER TABLE orders ADD COLUMN IF NOT EXISTS payment_method VARCHAR(50) NULL;

UPDATE orders SET order_ref = CONCAT('ORD-', 1000 + order_id) WHERE order_ref IS NULL OR order_ref = '';

INSERT IGNORE INTO users (full_name, email, password, role) VALUES
('Main Cashier', 'cashier@restaurant.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cashier');

INSERT IGNORE INTO restaurant_tables (table_number, capacity, status) VALUES
('Table 01', 2, 'Available'),
('Table 02', 4, 'Available'),
('Table 03', 4, 'Available'),
('Table 04', 6, 'Available'),
('Table 05', 2, 'Available'),
('Table 06', 8, 'Available'),
('Table 07', 4, 'Reserved'),
('Table 08', 4, 'Available');
