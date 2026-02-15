--  users

CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(250) NOT NULL,
    email VARCHAR(250) NOT NULL,
    password VARCHAR(250) NOT NULL,
    user_type ENUM("user", "admin") DEFAULT "user",
    profile VARCHAR(250) NOT NULL
);

-- user_details

CREATE TABLE IF NOT EXISTS user_details (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    country VARCHAR(250) DEFAULT NULL,
    state VARCHAR(250) DEFAULT NULL,
    district VARCHAR(250) DEFAULT NULL,
    pincode VARCHAR(120) DEFAULT NULL,
    mobile VARCHAR(15) DEFAULT NULL,
    local_address VARCHAR(250) DEFAULT NULL,
    permanent_address VARCHAR(250) DEFAULT NULL,
    FOREIGN KEY(user_id) REFERENCES users(id)
);

-- product_categorys 

CREATE TABLE IF NOT EXISTS product_categorys (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(250) NOT NULL,
    image VARCHAR(250) NOT NULL,
    status ENUM ("unavailable" , "available") DEFAULT "unavailable"
);

-- products

CREATE TABLE IF NOT EXISTS products(
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(250) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    sale_price DECIMAL(10, 2) NOT NULL,
    qty INT(11) NOT NULL,
    details TEXT DEFAULT NULL,
    image VARCHAR(250) NOT NULL
);

-- product_ratings

CREATE TABLE IF NOT EXISTS product_ratings (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    product_id INT(11) NOT NULL,
    rate ENUM ('1','2','3','4','5') DEFAULT '1',
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- product_reviews

CREATE TABLE IF NOT EXISTS product_reviews (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    product_id INT(11) NOT NULL,
    review TEXT DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- product_carts

CREATE TABLE IF NOT EXISTS product_carts (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    product_id INT(11) NOT NULL,
    qty INT(11) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- payment_request_details 

CREATE TABLE IF NOT EXISTS payment_request_details (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    phone INT(11) NOT NULL,
    buyer_name VARCHAR(250) NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    purpose VARCHAR(250) NOT NULL,
    payment_request_status VARCHAR(150) DEFAULT NULL,
    payment_id VARCHAR(120) DEFAULT NULL,
    payment_status VARCHAR(120) DEFAULT NULL
);

-- order_payments

CREATE TABLE IF NOT EXISTS order_payments (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    payment_request_id INT(11) DEFAULT NULL,
    FOREIGN KEY (payment_request_id) REFERENCES payment_request_details(id)
);

-- product_orders 

CREATE TABLE IF NOT EXISTS product_orders (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    payment_id INT(11) NOT NULL,
    FOREIGN KEY (payment_id) REFERENCES order_payments(id)
);

-- product_order_details

CREATE TABLE IF NOT EXISTS product_order_details (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    order_id INT(11) NOT NULL,
    product_id INT(11) NOT NULL,
    user_id INT(11) NOT NULL,
    qty INT(11) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES product_orders(id)
);

