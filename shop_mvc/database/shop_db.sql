-- Yêu cầu 1: Tạo cơ sở dữ liệu shop_db, bảng categories và products, dữ liệu mẫu
CREATE DATABASE IF NOT EXISTS shop_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE shop_db;

DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;

CREATE TABLE categories (
    id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE products (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name        VARCHAR(150) NOT NULL,
    price       DECIMAL(12,2) NOT NULL DEFAULT 0,
    quantity    INT UNSIGNED NOT NULL DEFAULT 0,
    category_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_products_category
        FOREIGN KEY (category_id) REFERENCES categories (id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dữ liệu mẫu: 2 danh mục
INSERT INTO categories (id, name) VALUES
    (1, 'Điện thoại'),
    (2, 'Laptop');

-- Dữ liệu mẫu: 4 sản phẩm (category_id hợp lệ)
INSERT INTO products (name, price, quantity, category_id) VALUES
    ('iPhone 15',           22990000, 10, 1),
    ('Samsung Galaxy S24',  19990000, 15, 1),
    ('MacBook Air M2',      26990000,  8, 2),
    ('Dell XPS 13',         29990000,  5, 2);
