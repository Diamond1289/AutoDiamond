<?php
session_start();
require_once '../db.php';

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    die("Доступ запрещен");
}

$db = (new Database())->getConnection();
$car_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = $_SESSION['user_id'];

// Проверяем, принадлежит ли машина текущему пользователю
$check = $db->prepare("SELECT id FROM cars WHERE id = ? AND user_id = ?");
$check->execute([$car_id, $user_id]);
$car = $check->fetch();

if ($car) {
    // 1. Сначала удаляем файл картинки из папки
    $img_stmt = $db->prepare("SELECT file_path FROM images WHERE car_id = ?");
    $img_stmt->execute([$car_id]);
    $images = $img_stmt->fetchAll();
    
    foreach ($images as $img) {
        $full_path = '../' . $img['file_path'];
        if (file_exists($full_path)) {
            unlink($full_path);
        }
    }

    // 2. Удаляем запись из БД (связанные картинки удалятся сами из-за ON DELETE CASCADE)
    $stmt = $db->prepare("DELETE FROM cars WHERE id = ?");
    $stmt->execute([$car_id]);

    header('Location: ../index.php?deleted=1');
} else {
    die("Вы не можете удалить чужое объявление.");
}