DROP DATABASE IF EXISTS catalog_auth;
CREATE DATABASE catalog_auth
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE catalog_auth;

CREATE TABLE categories (
    catid   INT UNSIGNED NOT NULL AUTO_INCREMENT,
    catname VARCHAR(50)  NOT NULL,
    PRIMARY KEY (catid),
    UNIQUE KEY uq_categories_catname (catname)
) ENGINE=InnoDB;

CREATE TABLE goods (
    goodsid     INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    namemodel   VARCHAR(100)  NOT NULL,
    catid       INT UNSIGNED  NOT NULL,
    image       VARCHAR(100)  NULL,
    price       DECIMAL(10,2) NOT NULL,
    description TEXT          NULL,
    PRIMARY KEY (goodsid),
    CONSTRAINT fk_goods_categories FOREIGN KEY (catid)
        REFERENCES categories (catid)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO categories (catid, catname) VALUES
(1, 'Седани'),
(2, 'Хетчбеки'),
(3, 'Кросовери'),
(4, 'Електромобілі'),
(5, 'Бюджетні авто');

INSERT INTO goods (namemodel, catid, image, price, description) VALUES
('Toyota Camry',        1, 'camry.jpg',      34500.00, 'Бізнес-седан D-класу з просторим салоном, тихим ходом та високою надійністю.'),
('Honda Civic',         1, 'civic.jpg',      22900.00, 'Динамічний автомобіль гольф-класу з турбованим двигуном та економічною витратою пального.'),
('Hyundai Elantra',     1, 'elantra.jpg',    24300.00, 'Седан сьомого покоління з виразним дизайном та двома 10,25-дюймовими екранами.'),
('Volkswagen Golf GTI', 2, 'golf.jpg',       31800.00, 'Спортивна версія легендарного хетчбека з потужним турбодвигуном і коробкою DSG.'),
('Ford Focus',          2, 'focus.jpg',      15700.00, 'Комфортний хетчбек із якісною підвіскою та мультимедійною системою SYNC 3.'),
('Peugeot 308 SW',      2, 'peugeot308.jpg', 18400.00, 'Економічний автомобіль з дизельним двигуном BlueHDi та великим багажником.'),
('Toyota RAV4',         3, 'rav4.jpg',       41200.00, 'Кросовер з гібридною силовою установкою, повним приводом та низькою витратою пального.'),
('Kia Sportage',        3, 'sportage.jpg',   32600.00, 'Стильний кросовер п''ятого покоління з вигнутим дисплеєм і просторим салоном.'),
('Nissan Qashqai',      3, 'qashqai.jpg',    29300.00, 'Компактний кросовер з м''якою гібридною системою та асистентом ProPilot.'),
('Tesla Model 3',       4, 'tesla3.jpg',     36900.00, 'Електричний седан із запасом ходу до 490 км та автопілотом.'),
('Nissan Leaf',         4, 'leaf.jpg',       17500.00, 'Один із найпопулярніших електромобілів у світі, запас ходу до 270 км.'),
('Hyundai Ioniq 5',     4, 'ioniq5.jpg',     45800.00, 'Електрокросовер із підтримкою швидкої зарядки 800 В.'),
('Chevrolet Lanos',     5, 'lanos.jpg',       4200.00, 'Простий і недорогий в обслуговуванні седан із доступними запчастинами.'),
('Daewoo Sens',         5, NULL,              2300.00, 'Бюджетний седан для міста з простою механічною коробкою.'),
('Renault Logan',       5, NULL,              5100.00, 'Практичний седан з великим багажником і невисокою вартістю обслуговування.');

CREATE TABLE users (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name       VARCHAR(50)  NOT NULL,
    password   VARCHAR(255) NOT NULL,
    email      VARCHAR(100) NOT NULL,
    role       ENUM('admin','user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_name (name),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

INSERT INTO users (name, password, email, role) VALUES
('admin', '$2y$10$EXBTzixIU.e22bvNv46NUuVxtyxiF3Vhjv7LibUskMyTCDOfXPtMq', 'admin@autodrive.ua', 'admin'),
('user',  '$2y$10$3TuekPFypX2DALE7JoVxo.al18u3a3gMJINV2/tGBxFpzmsWCJ2Ju', 'user@autodrive.ua',  'user'),
('ivan',  '$2y$10$cIpldD2/KhTdPcLypwD7a.fVxgfo6t9g9IRjdjOzUJyta4RF06T2.', 'ivan@autodrive.ua',  'user');
