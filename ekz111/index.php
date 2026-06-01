<?php
session_start();
// XAMPP: пароль пустой "". OpenServer: обычно тоже "" (если у root задан пароль — впиши его в кавычки)
$pdo = new PDO("mysql:host=localhost;dbname=ekz;charset=utf8mb4", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Пример</title>
<style>
/* ===== ОБЩИЙ ВИД (тут меняй шрифт и цвет текста) ===== */
body { font-family: Arial, sans-serif; margin: 0; color: #222; }

/* ===== ВЕРХНЯЯ ПЛАШКА: цвет фона и текста тут ===== */
header { background: #2c3e50; color: #fff; padding: 15px; }

/* ===== МЕСТО ПОД ЛОГОТИП: замени текст внутри .logo на <img src="logo.png" alt=""> ===== */
.logo { display: inline-block; background: #fff; color: #2c3e50; padding: 8px 14px; font-weight: bold; border-radius: 4px; margin-bottom: 10px; }
/* ===== МЕНЮ В ВИДЕ ЛЁГКИХ КНОПОК (цвет фона и текста тут) ===== */
nav a {
  display: inline-block;
  background: #fff;            /* светлый фон кнопки */
  color: #2c3e50;             /* цвет текста */
  padding: 6px 14px;
  margin-right: 8px;
  border-radius: 6px;
  text-decoration: none;
  transition: background 0.3s; /* плавность анимации */
}
nav a:hover { background: #dfe6ec; } /* подсветка при наведении */

/* ===== ОСНОВНОЙ БЛОК ===== */
main { max-width: 800px; margin: 20px auto; padding: 0 15px; }

/* ===== ФОТО НА ГЛАВНОЙ: замени foto.jpg на свою картинку, скругление меняй в border-radius ===== */
.foto { display: block; width: 100%; border-radius: 16px; margin-bottom: 20px; }

/* ===== ФУТЕР: оформлен как шапка (цвет фона тут такой же, как у header) ===== */
footer { background: #2c3e50; color: #fff; text-align: center; padding: 15px; margin-top: 40px; }
</style>
</head>
<body>
<header>
<div class="logo">ЛОГОТИП</div>
<h1>Заголовок</h1>
<nav>
<a href="index.php">Главная</a>
<a href="auth.php">Вход</a>
<a href="cabinet.php">Кабинет</a>
<a href="admin.php">Админ</a>
</nav>
</header>
<main>
<img class="foto" src="foto.jpg" alt="">
<h2>Текст один</h2>
<p>Текст два</p>
<?php if (!empty($_SESSION['user'])): ?>
<p>Вы вошли как <?= htmlspecialchars($_SESSION['user']) ?></p>
<?php endif; ?>
</main>
<footer>Название</footer>
</body>
</html>
