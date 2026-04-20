<?php
require_once '../db.php';
require_once '../Auth.php';

$db = (new Database())->getConnection();
$auth = new Auth($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($auth->login($_POST['email'], $_POST['password'])) {
        header('Location: ../index.php'); // Успешный вход
    } else {
        echo "Неверный логин или пароль!";
    }
}