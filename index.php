<?php

try
{
    $db = new PDO("mysql:host=localhost:3306;dbname=aphp", "root", "mysql");
    echo "Соединение с MySQL установлено\n";
}
catch(PDOException $e)
{
    echo "Ошибка соединения: {$e->getMessage()}\n";
}

try
{
    $sql = $db->prepare("USE aphp");
    $sql = $db->prepare("CREATE TABLE shop (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name CHAR(20),
        adress CHAR(50))");
    $sql->execute();
    $sql = null;
    echo "Таблица магазинов создана\n";

    $sql = $db->prepare("USE aphp");
    $sql = $db->prepare("CREATE TABLE client (
        id INT AUTO_INCREMENT PRIMARY KEY,
        client_name CHAR(50),
        phone CHAR(25))");
    $sql->execute();
    $sql = null;
    echo "Таблица клиентов создана\n";

    $sql = $db->prepare("CREATE TABLE product (
        id INT AUTO_INCREMENT PRIMARY KEY,
        product_name CHAR(20),
        price INT,
        count INT)");
    $sql->execute();
    $sql = null;
    echo "Таблица продуктов создана\n";

    $sql = $db->prepare("CREATE TABLE orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        Shopid INT,
        FOREIGN KEY (Shopid)  REFERENCES shop (id),
        Clientid INT,
        FOREIGN KEY (Clientid)  REFERENCES client (id),
        created_date DATE),
        created_time TIME");
    $sql->execute();
    $sql = null;
    echo "Таблица заказов создана\n";

    $sql = $db->prepare("CREATE TABLE order_product (
        id INT AUTO_INCREMENT PRIMARY KEY,
        Ordersid INT,
        FOREIGN KEY (Ordersid) REFERENCES orders (id),
        Productid INT,
        FOREIGN KEY (Productid) REFERENCES product (id),
        count INT)");
    $sql->execute();
    $sql = null;
    echo "Таблица соответствий создана\n";

    $sql = $db->prepare("INSERT INTO shop (name, adress)".
    "VALUES (?, ?)");
    $sql->execute(array('Ромашка', 'ул.Уличная,1'));
    $sql->execute(array('Роза', 'ул.Фабричная,2'));
    $sql->execute(array('Колокольчик', 'ул.Совхозная,3'));
    $sql->execute(array('Фиалка', 'ул.Колхозная,4'));
    $sql->execute(array('Одуванчик', 'ул.Заводская,5'));
    $sql = null;
    echo "Таблица магазинов заполнена\n";

    $sql = $db->prepare("INSERT INTO client (client_name, phone)".
    "VALUES (?, ?)");
    $sql->execute(array('Иван Иванов', '+7 (999) 888-7766'));
    $sql->execute(array('Сидор Сидоров', '+7 (999) 888-6677'));
    $sql->execute(array('Николай Николаев', '+7 (999) 888-7667'));
    $sql->execute(array('Федор Федоров', '+7 (999) 888-6767'));
    $sql->execute(array('Олег Олегов', '+7 (999) 888-7676'));
    $sql = null;
    echo "Таблица клиентов заполнена\n";

    $sql = $db->prepare("INSERT INTO product (product_name, price, count)".
    "VALUES (?, ?, ?)");
    $sql->execute(array('Хлеб', 50, 100));
    $sql->execute(array('Батон', 60, 100));
    $sql->execute(array('Бублик', 30, 100));
    $sql->execute(array('Булка', 40, 100));
    $sql->execute(array('Кулич', 100, 100));
    $sql = null;
    echo "Таблица продуктов заполнена\n";

    $sql = $db->prepare("INSERT INTO orders (Shopid, Clientid, created_date, created_time)".
    "VALUES (?, ?, ?, ?)");
    $sql->execute(array(1, 3, '2025-09-01', '16:00'));
    $sql->execute(array(1, 3, '2025-09-01', '16:00'));
    $sql->execute(array(2, 5, '2025-09-01', '16:00'));
    $sql->execute(array(1, 3, '2025-09-01', '16:00'));
    $sql->execute(array(2, 5, '2025-09-01', '16:00'));
    $sql = null;
    echo "Таблица заказов заполнена\n";

    $sql = $db->prepare("INSERT INTO order_product (Ordersid, Productid, count)".
    "VALUES (?, ?, ?)");
    $sql->execute(array(1, 1, 2));
    $sql->execute(array(2, 2, 3));
    $sql->execute(array(3, 3, 1));
    $sql->execute(array(4, 4, 1));
    $sql->execute(array(5, 5, 2));
    $sql = null;
    echo "Таблица соответствий заполнена\n";


}
catch(PDOException $e)
{
    echo "Ошибка создания или заполнения таблицы: {$e->getMessage()}\n";
}