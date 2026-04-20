<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация — AutoDiamond</title>
    <link rel="stylesheet" href="style.css?v=<?=time()?>">
</head>
<body>
    <header>
        <div class="container header-flex">
            <a href="index.php" class="logo">Auto<span>Diamond</span></a>
        </div>
    </header>

    <div class="container">
        <div class="form-card">
            <h2 style="text-align:center; margin-bottom:25px;">Создать профиль</h2>
            <form action="vendor/signup.php" method="POST">
                <div class="input-group"><label>Имя</label><input type="text" name="name" required></div>
                <div class="input-group"><label>Email</label><input type="email" name="email" required></div>
                <div class="input-group"><label>Телефон</label><input type="text" name="phone" required></div>
                <div class="input-group"><label>Пароль</label><input type="password" name="password" required></div>
                <button type="submit" class="btn btn-diamond" style="width:100%">Зарегистрироваться</button>
            </form>
            <p style="text-align:center; margin-top:20px; font-size:14px; color:var(--text-dim);">Уже есть аккаунт? <a href="login.php" style="color:var(--accent); text-decoration:none;">Войти</a></p>
        </div>
    </div>
</body>
</html>