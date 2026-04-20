<?php
require_once '../db.php';
require_once '../Auth.php';

$db = (new Database())->getConnection();
$auth = new Auth($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($auth->register($_POST['name'], $_POST['email'], $_POST['password'], $_POST['phone'])) {
        header('Location: ../login.php?success=1');
    } else {
        echo "Ошибка регистрации!";
    }
}