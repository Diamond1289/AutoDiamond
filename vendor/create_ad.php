<?php
session_start();
require_once '../db.php';
$db = (new Database())->getConnection();

if (!isset($_SESSION['user_id'])) exit("Авторизуйтесь!");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $sql = "INSERT INTO cars (user_id, brand, model, year, price, fuel_type, mileage, tank_capacity, city, description) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            $_SESSION['user_id'], $_POST['brand'], $_POST['model'], $_POST['year'], 
            $_POST['price'], $_POST['fuel_type'], $_POST['mileage'] ?? 0, 
            $_POST['tank_capacity'] ?? 0, $_POST['city'], $_POST['description'] ?? ''
        ]);
        
        $car_id = $db->lastInsertId();

        if (!empty($_FILES['image']['name'])) {
            if (!is_dir('../uploads')) mkdir('../uploads');
            $path = 'uploads/' . time() . '_' . $_FILES['image']['name'];
            if (move_uploaded_file($_FILES['image']['tmp_name'], '../' . $path)) {
                $db->prepare("INSERT INTO images (car_id, file_path) VALUES (?, ?)")->execute([$car_id, $path]);
            }
        }
        header('Location: ../index.php');
    } catch (Exception $e) { echo "Ошибка: " . $e->getMessage(); }
}