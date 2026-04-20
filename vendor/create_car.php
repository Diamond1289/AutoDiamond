<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['user_id'])) {
    die("Ошибка: вы не авторизованы.");
}

$db = (new Database())->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $brand = $_POST['brand'] ?? '';
    $model = $_POST['model'] ?? '';
    $year = (int)$_POST['year'];
    $price = (float)$_POST['price'];
    $mileage = (int)$_POST['mileage'];
    $fuel = $_POST['fuel_type'] ?? '';
    $u_id = $_SESSION['user_id'];

    // 1. Добавляем тачку
    $stmt = $db->prepare("INSERT INTO cars (user_id, brand, model, year, price, mileage, fuel_type) VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    if ($stmt->execute([$u_id, $brand, $model, $year, $price, $mileage, $fuel])) {
        $car_id = $db->lastInsertId();

        // 2. Работаем с картинкой
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $upload_dir = '../uploads/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

            $file_name = time() . '_' . $_FILES['image']['name'];
            $target_path = $upload_dir . $file_name;
            $db_path = 'uploads/' . $file_name; // Путь для базы

            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                $db->prepare("INSERT INTO images (car_id, file_path) VALUES (?, ?)")->execute([$car_id, $db_path]);
            }
        }
        header('Location: ../index.php');
    } else {
        echo "Ошибка базы данных.";
    }
}