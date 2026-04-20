<?php
require_once 'db.php';
$db = (new Database())->getConnection();
$seller_id = (int)($_GET['id'] ?? 0);

$u_stmt = $db->prepare("SELECT name, phone FROM users WHERE id = ?");
$u_stmt->execute([$seller_id]);
$seller = $u_stmt->fetch(PDO::FETCH_ASSOC);

$stmt = $db->prepare("SELECT c.*, i.file_path FROM cars c LEFT JOIN (SELECT car_id, MIN(file_path) as file_path FROM images GROUP BY car_id) i ON c.id = i.car_id WHERE c.user_id = ?");
$stmt->execute([$seller_id]);
$cars = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Профиль продавца — AutoDiamond</title>
    <link rel="stylesheet" href="style.css?v=<?=time()?>">
</head>
<body>
    <header><div class="container header-flex"><a href="index.php" class="logo">Auto<span>Diamond</span></a></div></header>
    <div class="container">
        <div class="filter-section" style="text-align:center;">
            <h1 style="font-size:32px;"><?= htmlspecialchars($seller['name'] ?? 'Продавец') ?></h1>
            <p style="color:var(--accent); font-size:18px; margin-top:10px;">📞 <?= htmlspecialchars($seller['phone'] ?? '') ?></p>
        </div>

        <h2 style="margin-bottom:20px;">Объявления автора:</h2>
        <div class="grid">
            <?php foreach($cars as $c): ?>
            <div class="card">
                <img src="<?= $c['file_path'] ?? 'img/default.jpg' ?>" class="card-img">
                <div class="card-body">
                    <h3><?= htmlspecialchars($c['brand']) ?> <?= htmlspecialchars($c['model']) ?></h3>
                    <div class="price"><?= number_format((float)$c['price'], 0, '', ' ') ?> ₽</div>
                    <a href="view_car.php?id=<?= $c['id'] ?>" class="btn btn-outline" style="width:100%; margin-top:10px;">Смотреть</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>