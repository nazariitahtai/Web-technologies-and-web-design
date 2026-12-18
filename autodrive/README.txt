AutoDrive - електронний каталог легкових автомобілів
Курсова робота з дисципліни «Web-програмування та web-дизайн», варіант 17
Розробник: Тахтай Н.В., група ІТ-41/1

ЯК ЗАПУСТИТИ (XAMPP)
1. Встановіть XAMPP (https://www.apachefriends.org) і запустіть модулі Apache та MySQL.
2. Скопіюйте папку autodrive у C:\xampp\htdocs\ (вийде C:\xampp\htdocs\autodrive).
3. Відкрийте http://localhost/phpmyadmin -> вкладка «Імпорт» -> оберіть файл
   autodrive\sql\autodrive.sql -> «Імпорт». Буде створено базу autodrive з даними.
4. Відкрийте у браузері http://localhost/autodrive/

Якщо у MySQL є пароль або папка називається інакше - змініть config.php
(DB_USER, DB_PASS, BASE_URL).

ОБЛІКОВІ ЗАПИСИ ДЛЯ ПЕРЕВІРКИ
  Адміністратор:  admin / admin123   (доступна «Адмін-панель»)
  Користувач:     user  / user123
Також можна зареєструвати нового користувача на сторінці «Реєстрація».

СТРУКТУРА
  index.php          головна сторінка (доступна всім)
  register.php       реєстрація
  login.php          авторизація
  logout.php         вихід
  catalog.php        каталог: категорії, пошук, фільтрування, сортування
  car.php            докладна інформація про автомобіль
  admin/             модуль адміністратора (автомобілі, категорії, виробники, користувачі)
  includes/          службові модулі (db, auth, functions, header, footer)
  css/style.css      таблиця стилів
  js/validate.js     валідація форм на клієнті
  js/main.js         допоміжні сценарії інтерфейсу
  images/            фотографії
  sql/autodrive.sql  сценарій створення бази даних
