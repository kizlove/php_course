-- =====================================================================
--  Учебный проект Eshop: база данных, таблицы, хранимые процедуры, демо-данные
--  MySQL 8 / MariaDB 10.4+.
--
--  Импорт:  mysql -u root -p < eshop.sql
--  (или через phpMyAdmin: вкладка «Импорт»)
-- =====================================================================

CREATE DATABASE IF NOT EXISTS eshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eshop;

-- Кодировка соединения на время импорта: файл в UTF-8, база в utf8mb4
SET NAMES utf8mb4;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS ordered_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS catalog;
DROP TABLE IF EXISTS admins;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------
--  Таблицы
-- ---------------------------------------------------------------------

CREATE TABLE catalog (
    id      INT UNSIGNED   NOT NULL AUTO_INCREMENT,
    title   VARCHAR(120)   NOT NULL,
    author  VARCHAR(80)    NOT NULL,
    price   DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    pubyear SMALLINT UNSIGNED NOT NULL,
    PRIMARY KEY (id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE orders (
    id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
    order_id VARCHAR(64)  NOT NULL,
    customer VARCHAR(120) NOT NULL,
    email    VARCHAR(120) NOT NULL,
    phone    VARCHAR(32)  NOT NULL,
    address  VARCHAR(255) NOT NULL,
    created  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_orders_order_id (order_id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE ordered_items (
    id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
    order_id VARCHAR(64)  NOT NULL,
    item_id  INT UNSIGNED NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    PRIMARY KEY (id),
    KEY ix_ordered_items_order_id (order_id),
    KEY ix_ordered_items_item_id (item_id),
    CONSTRAINT fk_ordered_items_order
        FOREIGN KEY (order_id) REFERENCES orders (order_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_ordered_items_item
        FOREIGN KEY (item_id) REFERENCES catalog (id)
        ON UPDATE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE admins (
    id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
    login    VARCHAR(40)  NOT NULL,
    password VARCHAR(255) NOT NULL,
    email    VARCHAR(120) NOT NULL,
    created  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_admins_login (login)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
--  Хранимые процедуры
-- ---------------------------------------------------------------------

DELIMITER $$

-- Добавление товара в таблицу catalog
DROP PROCEDURE IF EXISTS spAddItemToCatalog$$
CREATE PROCEDURE spAddItemToCatalog(
    IN p_title   VARCHAR(120),
    IN p_author  VARCHAR(80),
    IN p_price   DECIMAL(10, 2),
    IN p_pubyear SMALLINT UNSIGNED
)
BEGIN
    INSERT INTO catalog (title, author, price, pubyear)
    VALUES (p_title, p_author, p_price, p_pubyear);
END$$

-- Выборка всех товаров из таблицы catalog
DROP PROCEDURE IF EXISTS spGetCatalog$$
CREATE PROCEDURE spGetCatalog()
BEGIN
    SELECT id, title, author, price, pubyear
    FROM catalog
    ORDER BY id;
END$$

-- Выборка товаров корзины и таблицы catalog.
-- p_ids — список id товаров через запятую: '2,15,7'
DROP PROCEDURE IF EXISTS spGetItemsForBasket$$
CREATE PROCEDURE spGetItemsForBasket(IN p_ids VARCHAR(255))
BEGIN
    SELECT c.id, c.title, c.author, c.price, c.pubyear
    FROM catalog AS c
    WHERE FIND_IN_SET(c.id, p_ids) > 0
    ORDER BY c.id;
END$$

-- Добавление заказа в таблицу orders
DROP PROCEDURE IF EXISTS spSaveOrder$$
CREATE PROCEDURE spSaveOrder(
    IN p_order_id VARCHAR(64),
    IN p_customer VARCHAR(120),
    IN p_email    VARCHAR(120),
    IN p_phone    VARCHAR(32),
    IN p_address  VARCHAR(255),
    IN p_created  DATETIME
)
BEGIN
    INSERT INTO orders (order_id, customer, email, phone, address, created)
    VALUES (p_order_id, p_customer, p_email, p_phone, p_address, p_created);
END$$

-- Добавление позиций заказа в таблицу ordered_items
DROP PROCEDURE IF EXISTS spSaveOrderedItems$$
CREATE PROCEDURE spSaveOrderedItems(
    IN p_order_id VARCHAR(64),
    IN p_item_id  INT UNSIGNED,
    IN p_quantity INT UNSIGNED
)
BEGIN
    INSERT INTO ordered_items (order_id, item_id, quantity)
    VALUES (p_order_id, p_item_id, p_quantity);
END$$

-- Выборка позиций из таблицы orders
DROP PROCEDURE IF EXISTS spGetOrders$$
CREATE PROCEDURE spGetOrders()
BEGIN
    SELECT id, order_id, customer, email, phone, address, created
    FROM orders
    ORDER BY created DESC, id DESC;
END$$

-- Выборка товаров заказа из таблиц ordered_items и catalog
DROP PROCEDURE IF EXISTS spGetOrderedItems$$
CREATE PROCEDURE spGetOrderedItems(IN p_order_id VARCHAR(64))
BEGIN
    SELECT oi.id,
           oi.order_id,
           oi.item_id,
           c.title,
           c.author,
           c.price,
           c.pubyear,
           oi.quantity
    FROM ordered_items AS oi
    JOIN catalog AS c ON c.id = oi.item_id
    WHERE oi.order_id = p_order_id
    ORDER BY oi.id;
END$$

-- Добавление админа в таблицу admins
DROP PROCEDURE IF EXISTS spSaveAdmin$$
CREATE PROCEDURE spSaveAdmin(
    IN p_login    VARCHAR(40),
    IN p_password VARCHAR(255),
    IN p_email    VARCHAR(120)
)
BEGIN
    INSERT INTO admins (login, password, email)
    VALUES (p_login, p_password, p_email);
END$$

-- Выборка админа из таблицы admins
DROP PROCEDURE IF EXISTS spGetAdmin$$
CREATE PROCEDURE spGetAdmin(IN p_login VARCHAR(40))
BEGIN
    SELECT id, login, password, email, created
    FROM admins
    WHERE login = p_login COLLATE utf8mb4_unicode_ci;
END$$

DELIMITER ;

-- ---------------------------------------------------------------------
--  Демо-данные
-- ---------------------------------------------------------------------

INSERT INTO catalog (title, author, price, pubyear) VALUES
    ('Мастер и Маргарита',                              'Михаил Булгаков',        890.00, 1967),
    ('Преступление и наказание',                        'Фёдор Достоевский',      540.00, 1866),
    ('Война и мир',                                     'Лев Толстой',           1290.00, 1869),
    ('Чистый код',                                      'Роберт Мартин',         1490.00, 2008),
    ('Алгоритмы. Построение и анализ',                  'Томас Кормен',          3200.00, 2013),
    ('PHP. Объекты, шаблоны и методики программирования', 'Мэтт Зандстра',       1990.00, 2019),
    ('Изучаем SQL',                                     'Алан Бьюли',            1750.00, 2018),
    ('Совершенный код',                                 'Стив Макконнелл',       2500.00, 2004);

-- Стартовый администратор: логин admin, пароль admin123
-- (в password лежит хеш password_hash('admin123', PASSWORD_DEFAULT))
INSERT INTO admins (login, password, email) VALUES
    ('admin',
     '$2y$12$972LCU5.7UMbuOCol.liuuAIcNNcJrp1I7A4WiFEz7wUFpQ1pJpa.',
     'admin@example.com');
