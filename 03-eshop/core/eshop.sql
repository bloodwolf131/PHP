CREATE DATABASE IF NOT EXISTS eshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eshop;

CREATE TABLE IF NOT EXISTS catalog (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  author VARCHAR(255) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  pubyear SMALLINT UNSIGNED NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id CHAR(36) NOT NULL UNIQUE,
  customer VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(40) NOT NULL,
  address VARCHAR(500) NOT NULL,
  created DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ordered_items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id INT UNSIGNED NOT NULL,
  item_id INT UNSIGNED NOT NULL,
  quantity INT UNSIGNED NOT NULL,
  CONSTRAINT fk_ordered_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  CONSTRAINT fk_ordered_item FOREIGN KEY (item_id) REFERENCES catalog(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  login VARCHAR(80) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  email VARCHAR(190) NOT NULL,
  created DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

DELIMITER //
DROP PROCEDURE IF EXISTS spAddItemToCatalog//
CREATE PROCEDURE spAddItemToCatalog(IN p_title VARCHAR(255), IN p_author VARCHAR(255), IN p_price DECIMAL(10,2), IN p_pubyear SMALLINT UNSIGNED)
BEGIN
  INSERT INTO catalog(title, author, price, pubyear) VALUES(p_title, p_author, p_price, p_pubyear);
END//

DROP PROCEDURE IF EXISTS spGetCatalog//
CREATE PROCEDURE spGetCatalog()
BEGIN
  SELECT id, title, author, price, pubyear FROM catalog ORDER BY title;
END//

DROP PROCEDURE IF EXISTS spGetItemsForBasket//
CREATE PROCEDURE spGetItemsForBasket(IN p_ids TEXT)
BEGIN
  SELECT id, title, author, price, pubyear FROM catalog WHERE FIND_IN_SET(id, p_ids) > 0;
END//

DROP PROCEDURE IF EXISTS spSaveOrder//
CREATE PROCEDURE spSaveOrder(
  IN p_customer VARCHAR(120), IN p_email VARCHAR(190), IN p_phone VARCHAR(40),
  IN p_address VARCHAR(500), OUT p_order_id INT UNSIGNED
)
BEGIN
  INSERT INTO orders(order_id, customer, email, phone, address)
  VALUES(UUID(), p_customer, p_email, p_phone, p_address);
  SET p_order_id = LAST_INSERT_ID();
END//

DROP PROCEDURE IF EXISTS spSaveOrderedItems//
CREATE PROCEDURE spSaveOrderedItems(IN p_order_id INT UNSIGNED, IN p_item_id INT UNSIGNED, IN p_quantity INT UNSIGNED)
BEGIN
  INSERT INTO ordered_items(order_id, item_id, quantity) VALUES(p_order_id, p_item_id, p_quantity);
END//

DROP PROCEDURE IF EXISTS spGetOrders//
CREATE PROCEDURE spGetOrders()
BEGIN
  SELECT id, order_id, customer, email, phone, address, created FROM orders ORDER BY created DESC;
END//

DROP PROCEDURE IF EXISTS spGetOrderedItems//
CREATE PROCEDURE spGetOrderedItems(IN p_order_id INT UNSIGNED)
BEGIN
  SELECT c.id, c.title, c.author, c.price, c.pubyear, oi.quantity
  FROM ordered_items oi JOIN catalog c ON c.id = oi.item_id
  WHERE oi.order_id = p_order_id;
END//

DROP PROCEDURE IF EXISTS spSaveAdmin//
CREATE PROCEDURE spSaveAdmin(IN p_login VARCHAR(80), IN p_password VARCHAR(255), IN p_email VARCHAR(190))
BEGIN
  INSERT INTO admins(login, password, email) VALUES(p_login, p_password, p_email);
END//

DROP PROCEDURE IF EXISTS spGetAdmin//
CREATE PROCEDURE spGetAdmin(IN p_login VARCHAR(80))
BEGIN
  SELECT id, login, password, email FROM admins WHERE login = p_login LIMIT 1;
END//
DELIMITER ;

INSERT INTO catalog(title, author, price, pubyear)
SELECT 'Мастер и Маргарита', 'Михаил Булгаков', 650.00, 1967
WHERE NOT EXISTS (SELECT 1 FROM catalog);
