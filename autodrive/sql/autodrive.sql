DROP DATABASE IF EXISTS autodrive;
CREATE DATABASE autodrive
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE autodrive;

CREATE TABLE categories (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name        VARCHAR(50)  NOT NULL,
    description TEXT         NULL,
    image       VARCHAR(100) NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_categories_name (name)
) ENGINE=InnoDB;

CREATE TABLE brands (
    id      INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name    VARCHAR(50)  NOT NULL,
    country VARCHAR(50)  NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_brands_name (name)
) ENGINE=InnoDB;

CREATE TABLE cars (
    id           INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    category_id  INT UNSIGNED  NOT NULL,
    brand_id     INT UNSIGNED  NOT NULL,
    model        VARCHAR(100)  NOT NULL,
    year         SMALLINT      NOT NULL,
    price        DECIMAL(10,2) NOT NULL,
    engine       VARCHAR(30)   NOT NULL,
    power_hp     SMALLINT      NOT NULL,
    fuel         ENUM('Бензин','Дизель','Гібрид','Електро') NOT NULL,
    transmission ENUM('Механічна','Автоматична')            NOT NULL,
    drive        ENUM('Передній','Задній','Повний')         NOT NULL,
    color        VARCHAR(30)   NOT NULL,
    description  TEXT          NULL,
    image        VARCHAR(100)  NULL,
    created_at   TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_cars_category (category_id),
    KEY idx_cars_brand (brand_id),
    KEY idx_cars_model (model),
    KEY idx_cars_price (price),
    CONSTRAINT fk_cars_category FOREIGN KEY (category_id)
        REFERENCES categories (id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_cars_brand FOREIGN KEY (brand_id)
        REFERENCES brands (id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE users (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    login      VARCHAR(30)  NOT NULL,
    email      VARCHAR(100) NOT NULL,
    full_name  VARCHAR(100) NOT NULL,
    password   VARCHAR(255) NOT NULL,
    role       ENUM('user','admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_login (login),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

INSERT INTO categories (id, name, description, image) VALUES
(1, 'Седани',        'Класичні автомобілі з окремим багажним відділенням. Комфорт і простір для щоденних поїздок.', 'camry.jpg'),
(2, 'Хетчбеки',      'Компактні та практичні автомобілі для міста з об''єднаним салоном і багажником.',            'golf.jpg'),
(3, 'Кросовери',     'Автомобілі з високим кліренсом, що поєднують комфорт легковика та прохідність позашляховика.', 'rav4.jpg'),
(4, 'Електромобілі', 'Автомобілі з електричним двигуном: тиха їзда, нульові викиди та низька вартість обслуговування.', 'tesla3.jpg');

INSERT INTO brands (id, name, country) VALUES
(1,  'Toyota',     'Японія'),
(2,  'Honda',      'Японія'),
(3,  'Chevrolet',  'США'),
(4,  'Volkswagen', 'Німеччина'),
(5,  'Ford',       'США'),
(6,  'Peugeot',    'Франція'),
(7,  'Kia',        'Південна Корея'),
(8,  'Nissan',     'Японія'),
(9,  'Tesla',      'США'),
(10, 'Hyundai',    'Південна Корея');

INSERT INTO cars (category_id, brand_id, model, year, price, engine, power_hp, fuel, transmission, drive, color, description, image) VALUES
(1, 1,  'Camry',    2023, 34500.00, '2.5 л',  203, 'Бензин',  'Автоматична', 'Передній', 'Синій',
 'Toyota Camry - бізнес-седан D-класу з просторим салоном, тихим ходом та високою надійністю. Оснащений системою безпеки Toyota Safety Sense.', 'camry.jpg'),
(1, 2,  'Civic',    2021, 22900.00, '1.5 л',  182, 'Бензин',  'Автоматична', 'Передній', 'Білий',
 'Honda Civic - динамічний автомобіль гольф-класу з турбованим двигуном, точним кермуванням та економічною витратою пального.', 'civic.jpg'),
(1, 3,  'Lanos',    2008,  4200.00, '1.5 л',   86, 'Бензин',  'Механічна',   'Передній', 'Сріблястий',
 'Chevrolet Lanos - простий і недорогий в обслуговуванні седан, популярний в Україні завдяки доступності запчастин.', 'lanos.jpg'),
(2, 4,  'Golf GTI', 2022, 31800.00, '2.0 л',  245, 'Бензин',  'Автоматична', 'Передній', 'Червоний',
 'Volkswagen Golf GTI - спортивна версія легендарного хетчбека з потужним турбодвигуном і роботизованою коробкою DSG.', 'golf.jpg'),
(2, 5,  'Focus',    2020, 15700.00, '1.5 л',  150, 'Бензин',  'Автоматична', 'Передній', 'Синій',
 'Ford Focus четвертого покоління - комфортний хетчбек з якісною підвіскою та сучасною мультимедійною системою SYNC 3.', 'focus.jpg'),
(2, 6,  '308 SW',   2021, 18400.00, '1.5 л',  130, 'Дизель',  'Автоматична', 'Передній', 'Синій',
 'Peugeot 308 - економічний автомобіль з дизельним двигуном BlueHDi, фірмовим i-Cockpit та великим багажником.', 'peugeot308.jpg'),
(3, 1,  'RAV4',     2024, 41200.00, '2.5 л',  222, 'Гібрид',  'Автоматична', 'Повний',   'Сірий',
 'Toyota RAV4 Hybrid - кросовер з гібридною силовою установкою, повним приводом AWD-i та низькою витратою пального.', 'rav4.jpg'),
(3, 7,  'Sportage', 2023, 32600.00, '1.6 л',  180, 'Бензин',  'Автоматична', 'Повний',   'Сріблястий',
 'Kia Sportage п''ятого покоління - стильний кросовер з вигнутим дисплеєм, просторим салоном і багатим оснащенням.', 'sportage.jpg'),
(3, 8,  'Qashqai',  2022, 29300.00, '1.3 л',  158, 'Гібрид',  'Автоматична', 'Передній', 'Зелений',
 'Nissan Qashqai - родоначальник класу компактних кросоверів з м''якою гібридною системою та асистентом ProPilot.', 'qashqai.jpg'),
(4, 9,  'Model 3',  2022, 36900.00, 'Електро', 283, 'Електро', 'Автоматична', 'Задній',   'Сірий',
 'Tesla Model 3 - електричний седан із запасом ходу до 490 км, автопілотом та оновленнями програмного забезпечення "по повітрю".', 'tesla3.jpg'),
(4, 8,  'Leaf',     2021, 17500.00, 'Електро', 150, 'Електро', 'Автоматична', 'Передній', 'Бірюзовий',
 'Nissan Leaf - один із найпопулярніших електромобілів у світі. Батарея 40 кВт·год забезпечує до 270 км пробігу.', 'leaf.jpg'),
(4, 10, 'Ioniq 5',  2023, 45800.00, 'Електро', 325, 'Електро', 'Автоматична', 'Повний',   'Білий',
 'Hyundai Ioniq 5 - електрокросовер на платформі E-GMP з підтримкою швидкої зарядки 800 В (10-80% за 18 хв).', 'ioniq5.jpg'),
(1, 10, 'Elantra',  2024, 24300.00, '2.0 л',  147, 'Бензин',  'Автоматична', 'Передній', 'Бронзовий',
 'Hyundai Elantra сьомого покоління - седан з виразним дизайном, двома 10,25-дюймовими екранами та економічним атмосферним двигуном.', 'elantra.jpg');

INSERT INTO users (login, email, full_name, password, role) VALUES
('admin', 'admin@autodrive.ua', 'Адміністратор сайту', '$2y$10$NjmyY6m6fYsDB.DUCNwCeeXxdrf7vNdoPDp8UxbEIeQ4TcY/LVDuW', 'admin'),
('user',  'user@autodrive.ua',  'Тестовий Користувач', '$2y$10$st7lHxlHT7FGcl6W2aHa6eNbmVwBh1gMK6BRjEN7FgRhltJj8Lwzy', 'user');
