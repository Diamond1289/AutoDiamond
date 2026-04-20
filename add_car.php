<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit(); }
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Продать авто — AutoDiamond</title>
    <link rel="stylesheet" href="style.css?v=<?=time()?>">
</head>
<body>
    <header><div class="container"><a href="index.php" class="logo">Auto<span>Diamond</span></a></div></header>
    <div class="container">
        <div class="form-card" style="max-width:600px;">
            <h2 style="margin-bottom:25px;">Выставить автомобиль</h2>
            <form action="vendor/create_car.php" method="POST" enctype="multipart/form-data">
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
                    <div class="input-group"><label>Марка</label><input type="text" name="brand" required placeholder="BMW"></div>
                    <div class="input-group"><label>Модель</label><input type="text" name="model" required placeholder="M5"></div>
                    <div class="input-group"><label>Год</label><input type="number" name="year" required></div>
                    <div class="input-group"><label>Цена (₽)</label><input type="number" name="price" required></div>
                    <div class="input-group"><label>Пробег (км)</label><input type="number" name="mileage" required></div>
                    <div class="input-group"><label>Топливо</label>
                        <select name="fuel_type">
                            <option value="Бензин">Бензин</option>
                            <option value="Дизель">Дизель</option>
                        </select>
                    </div>
                </div>
                <div class="input-group"><label>Фото автомобиля</label><input type="file" name="image"></div>
                <button type="submit" class="btn btn-diamond" style="width:100%">Опубликовать объявление</button>
            </form>
        </div>
    </div>
</body>
</html>