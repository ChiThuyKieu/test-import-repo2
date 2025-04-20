CREATE TABLE products (
    ID INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    brand VARCHAR(100),
    color VARCHAR(100),
    price DECIMAL(10,2),
    discount_price DECIMAL(10,2),
    size INT,
    sex VARCHAR(20), -- e.g., 'men', 'women', 'unisex'
    category VARCHAR(100), -- e.g., 'running', 'basketball', 'fashion'
    quantity INT,
    image_url VARCHAR(255)
);
