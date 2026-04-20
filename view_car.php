<?php
session_start();
require_once 'db.php';
$db = (new Database())->getConnection();

// Получаем ID из URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: index.php");
    exit;
}

// Тянем данные машины, фото и инфу о продавце
$stmt = $db->prepare("
    SELECT c.*, u.name as s_name, u.phone, i.file_path 
    FROM cars c 
    JOIN users u ON c.user_id = u.id 
    LEFT JOIN images i ON c.id = i.car_id 
    WHERE c.id = ?
");
$stmt->execute([$id]);
$car = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$car) {
    die("Автомобиль не найден в базе данных.");
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($car['brand'] . ' ' . $car['model']) ?> — AutoDiamond</title>
    <link rel="stylesheet" href="style.css?v=<?=time()?>">
    <style>
        .view-container { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 40px; margin-top: 40px; }
        .car-image-main { width: 100%; border-radius: 20px; border: 1px solid var(--border); box-shadow: 0 10px 30px rgba(0,0,0,0.5); object-fit: cover; }
        .info-panel { background: var(--card); border: 1px solid var(--border); border-radius: 20px; padding: 30px; position: sticky; top: 100px; height: fit-content; }
        .spec-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin: 20px 0; }
        .spec-item { background: #0a0f1d; padding: 15px; border-radius: 12px; border: 1px solid var(--border); }
        .spec-label { color: var(--text-dim); font-size: 11px; text-transform: uppercase; font-weight: 700; margin-bottom: 5px; }
        .spec-value { font-size: 16px; font-weight: 600; }
        @media (max-width: 900px) { .view-container { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <header>
        <div class="container header-flex">
            <a href="index.php" class="logo">Auto<span>Diamond</span></a>
            <a href="index.php" class="btn btn-outline">← Назад</a>
        </div>
    </header>

    <div class="container view-container">
        <div class="main-content">
            <img src="<?= $car['file_path'] ?? 'img/default.jpg' ?>" alt="Car" class="car-image-main">
        </div>

        <div class="info-panel">
            <h1 style="font-size: 32px; margin-bottom: 10px;"><?= htmlspecialchars($car['brand'] . ' ' . $car['model']) ?></h1>
            <div class="price" style="font-size: 36px; margin-bottom: 25px;">
                <?= number_format((float)$car['price'], 0, '', ' ') ?> ₽
            </div>

            <div class="spec-grid">
                <div class="spec-item">
                    <div class="spec-label">Год выпуска</div>
                    <div class="spec-value"><?= $car['year'] ?></div>
                </div>
                <div class="spec-item">
                    <div class="spec-label">Пробег</div>
                    <div class="spec-value"><?= number_format($car['mileage'], 0, '', ' ') ?> км</div>
                </div>
                <div class="spec-item">
                    <div class="spec-label">Топливо</div>
                    <div class="spec-value"><?= htmlspecialchars($car['fuel_type']) ?></div>
                </div>
            </div>

            <div style="background: rgba(0, 242, 255, 0.05); padding: 20px; border-radius: 15px; border: 1px solid var(--accent-glow); margin-top: 30px;">
                <div class="spec-label">Продавец</div>
                <div style="font-size: 18px; font-weight: 700; margin-bottom: 15px;"><?= htmlspecialchars($car['s_name']) ?></div>
                
                <a href="tel:<?= $car['phone'] ?>" class="btn btn-diamond" style="width: 100%; text-align: center; padding: 15px;">
                    📞 <?= htmlspecialchars($car['phone']) ?>
                </a>

                <?php if(isset($_SESSION['user_id']) && $_SESSION['user_id'] == $car['user_id']): ?>
                    <a href="vendor/delete_car.php?id=<?= $car['id'] ?>" 
                       class="btn" 
                       style="width: 100%; text-align: center; background: #ff4757; color: white; margin-top: 10px; padding: 12px;" 
                       onclick="return confirm('Удалить это объявление навсегда?')">
                       Удалить объявление
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>