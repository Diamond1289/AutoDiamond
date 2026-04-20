<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход — AutoDiamond</title>
    <link rel="stylesheet" href="style.css?v=<?=time()?>">
</head>
<body>
    <header><div class="container"><a href="index.php" class="logo">Auto<span>Diamond</span></a></div></header>
    <div class="container">
        <div class="form-card">
            <h2 style="text-align:center; margin-bottom:10px;">С возвращением!</h2>
            <p style="text-align:center; color:var(--text-dim); font-size:13px; margin-bottom:30px;">Войдите в свой профиль для управления авто.</p>
            
            <form action="vendor/signin.php" method="POST">
                <div class="input-group">
                    <label>Электронная почта</label>
                    <input type="email" name="email" required placeholder="example@mail.ru">
                </div>
                <div class="input-group">
                    <label>Пароль</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-diamond" style="width:100%">Войти в систему</button>
            </form>
            
            <div style="text-align:center; margin-top:20px;">
                <p style="font-size:14px;">Впервые у нас? <a href="register.php" style="color:var(--accent)">Зарегистрироваться</a></p>
                <a href="index.php" style="display:inline-block; margin-top:15px; color:var(--text-dim); text-decoration:none; font-size:12px;">← На главную</a>
            </div>
        </div>
    </div>
</body>
</html>