<?php
session_start();
require_once 'db.php';
$db = (new Database())->getConnection();

// Фильтрация
$brand = $_GET['brand'] ?? '';
$fuel = $_GET['fuel_type'] ?? '';

$sql = "SELECT c.*, i.file_path FROM cars c 
        LEFT JOIN (SELECT car_id, MIN(file_path) as file_path FROM images GROUP BY car_id) i ON c.id = i.car_id 
        WHERE 1=1";
if($brand) $sql .= " AND c.brand LIKE :brand";
if($fuel) $sql .= " AND c.fuel_type = :fuel";

$stmt = $db->prepare($sql . " ORDER BY c.created_at DESC");
if($brand) $stmt->bindValue(':brand', "%$brand%");
if($fuel) $stmt->bindValue(':fuel', $fuel);
$stmt->execute();
$cars = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>AutoDiamond — Маркетплейс</title>
    <link rel="stylesheet" href="style.css?v=<?=time()?>">
</head>
<body>
    <header>
        <div class="container header-flex">
            <a href="index.php" class="logo">Auto<span>Diamond</span></a>
            <nav style="display:flex; align-items:center; gap:15px;">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="add_car.php" class="btn btn-diamond">Продать авто</a>
                    <a href="vendor/logout.php" style="color:var(--text-dim); text-decoration:none; font-size:12px;">Выйти (<?=htmlspecialchars($_SESSION['user_name'])?>)</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline">Войти</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <div class="container">
        <div style="background:var(--card); padding:25px; border-radius:15px; margin:30px 0; border:1px solid var(--border);">
            <form action="index.php" method="GET" style="display:flex; gap:15px; align-items:flex-end; flex-wrap:wrap;">
                <div class="input-group" style="margin:0; flex:1;"><label>Марка</label><input type="text" name="brand" value="<?=htmlspecialchars($brand)?>" placeholder="BMW"></div>
                <div class="input-group" style="margin:0; flex:1;"><label>Топливо</label>
                    <select name="fuel_type">
                        <option value="">Все</option>
                        <option value="Бензин" <?=$fuel=='Бензин'?'selected':''?>>Бензин</option>
                        <option value="Дизель" <?=$fuel=='Дизель'?'selected':''?>>Дизель</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-diamond">Показать результаты</button>
            </form>
        </div>

        <div class="grid">
            <?php foreach($cars as $c): ?>
            <div class="card">
                <img src="<?= $c['file_path'] ?? 'img/default.jpg' ?>" class="card-img">
                <div class="card-body">
                    <h3><?= htmlspecialchars($c['brand'] . ' ' . $c['model']) ?></h3>
                    <div class="price"><?= number_format((float)$c['price'], 0, '', ' ') ?> ₽</div>
                    <a href="view_car.php?id=<?= $c['id'] ?>" class="btn btn-outline" style="width:100%">Смотреть</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>