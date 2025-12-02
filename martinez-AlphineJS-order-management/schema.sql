CREATE TABLE sbj_user_accounts (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(255),
    last_name VARCHAR(255),
    username VARCHAR(255),
    password VARCHAR(255),
    is_superadmin BOOLEAN DEFAULT 0,
    account_status ENUM('Active', 'Suspended') DEFAULT 'Active',
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE sbj_products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(255),
    product_price DECIMAL(10,2) NOT NULL,
    product_category VARCHAR(255),
    product_image_path VARCHAR(255),
    added_by INT,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
);


CREATE TABLE sbj_orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    order_items TEXT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    paid_amount DECIMAL(10,2) NOT NULL,
    change_amount DECIMAL(10,2) NOT NULL,
    cashier_id INT NOT NULL,
    date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
);
