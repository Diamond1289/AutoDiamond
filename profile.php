<?php
session_start();
require_once 'db.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$db = (new Database())->getConnection();
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $db->prepare("UPDATE users SET name = ?, phone = ? WHERE id = ?");
    $stmt->execute([$_POST['name'], $_POST['phone'], $user_id]);
    $_SESSION['user_name'] = $_POST['name'];
    $success = "Данные обновлены!";
}

$user = $db->prepare("SELECT * FROM users WHERE id = ?");
$user->execute([$user_id]);
$u = $user->fetch(PDO::FETCH_ASSOC);

$my_cars = $db->prepare("SELECT c.*, MIN(i.file_path) as file_path FROM cars c LEFT JOIN images i ON c.id = i.car_id WHERE c.user_id = ? GROUP BY c.id");
$my_cars->execute([$user_id]);
$cars = $my_cars->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мой профиль — AutoDiamond</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container header-flex">
            <a href="index.php" class="logo">Auto<span>Diamond</span></a>
            <a href="vendor/logout.php" class="btn btn-outline">Выйти</a>
        </div>
    </header>
    <div class="container">
        <div class="form-card">
            <h2 style="color:var(--accent); margin-bottom:20px;">Настройки профиля</h2>
            <?php if(isset($success)) echo "<p style='color:var(--accent); margin-bottom:15px;'>$success</p>"; ?>
            <form action="profile.php" method="POST">
                <div class="input-box"><label>Имя</label><input type="text" name="name" value="<?= htmlspecialchars($u['name']) ?>"></div>
                <div class="input-box"><label>Телефон</label><input type="text" name="phone" value="<?= htmlspecialchars($u['phone']) ?>"></div>
                <button type="submit" class="btn btn-diamond" style="width:100%;">Сохранить</button>
            </form>
        </div>
        <h2 style="text-align:center; margin: 40px 0;">Мои объявления (<?= count($cars) ?>)</h2>
        <div class="grid">
            <?php foreach($cars as $c): ?>
                <div class="card">
                    <img src="<?= $c['file_path'] ?>" class="card-img">
                    <div class="card-body">
                        <h3><?= htmlspecialchars($c['brand']) ?></h3>
                        <div class="price"><?= number_format($c['price'], 0, '', ' ') ?> ₽</div>
                        <a href="view_car.php?id=<?= $c['id'] ?>" class="btn btn-outline" style="width:100%; margin-top:15px;">Просмотр</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>