<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['user_id'])) exit('Доступ запрещен');

$db = (new Database())->getConnection();
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars(strip_tags($_POST['name']));
    $email = htmlspecialchars(strip_tags($_POST['email']));
    $phone = htmlspecialchars(strip_tags($_POST['phone']));
    $password = $_POST['password'];

    // Базовый запрос на обновление
    $sql = "UPDATE users SET name = ?, email = ?, phone = ? WHERE id = ?";
    $params = [$name, $email, $phone, $user_id];

    // Если пользователь ввел новый пароль, добавляем его в запрос
    if (!empty($password)) {
        $sql = "UPDATE users SET name = ?, email = ?, phone = ?, password = ? WHERE id = ?";
        $password_hash = password_hash($password, PASSWORD_BCRYPT);
        $params = [$name, $email, $phone, $password_hash, $user_id];
    }

    $stmt = $db->prepare($sql);
    if ($stmt->execute($params)) {
        // Обновляем имя в сессии, чтобы оно сразу изменилось в шапке сайта
        $_SESSION['user_name'] = $name;
        header('Location: ../profile.php?status=updated');
    } else {
        echo "Ошибка при обновлении профиля.";
    }
}