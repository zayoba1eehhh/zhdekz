<?php
session_start();
// XAMPP: пароль пустой "". OpenServer: обычно тоже "" (если у root задан пароль — впиши его в кавычки)
$pdo = new PDO("mysql:host=localhost;dbname=ekz;charset=utf8mb4", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['register'])) {
    $check = $pdo->prepare("SELECT id FROM users WHERE login = ?");
    $check->execute([$_POST['login']]);
    if ($check->fetch()) {
      $msg = 'Логин уже занят';
    } elseif (strlen($_POST['password']) < 6) {
      $msg = 'Пароль минимум 6 символов';
    } elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
      $msg = 'Некорректный email';
    } else {
      $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
      $stmt = $pdo->prepare("INSERT INTO users (login, password, fio, phone, email) VALUES (?, ?, ?, ?, ?)");
      $stmt->execute([$_POST['login'], $hash, $_POST['fio'], $_POST['phone'], $_POST['email']]);
      $msg = 'Регистрация успешна';
    }
  }
  if (isset($_POST['enter'])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE login = ?");
    $stmt->execute([$_POST['login']]);
    $u = $stmt->fetch();
    if ($u && password_verify($_POST['password'], $u['password'])) {
      $_SESSION['user'] = $u['login'];
      header('Location: cabinet.php');
      exit;
    }
    $msg = 'Неверный логин или пароль';
  }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Вход</title>
<style>
/* ===== ОБЩИЙ ВИД СТРАНИЦЫ (тут меняй шрифт и ширину) ===== */
body { font-family: Arial, sans-serif; max-width: 400px; margin: 20px auto; padding: 0 15px; }

/* ===== ПОЛЯ И КНОПКИ ===== */
input, button { display: block; width: 100%; margin: 6px 0; padding: 8px; box-sizing: border-box; }

/* ===== КНОПКА: цвет тут ===== */
button {
  background: #2c3e50;         /* цвет кнопки */
  color: #fff;                 /* цвет текста кнопки */
  border: none;
  cursor: pointer;
  transition: background 0.3s; /* плавность анимации */
}
/* подсветка кнопки при наведении (анимация) */
button:hover { background: #1a252f; }

/* ===== СООБЩЕНИЕ ОБ ОШИБКЕ (цвет тут) ===== */
.msg { color: #c0392b; }

/* ===== ЛЁГКАЯ КНОПКА-ССЫЛКА (цвет фона и текста тут) ===== */
.back {
  display: inline-block;
  background: #f0f2f5;
  color: #2c3e50;
  padding: 6px 14px;
  border-radius: 6px;
  text-decoration: none;
  border: 1px solid #d0d5da;
  width: auto;
  transition: background 0.3s;
}
.back:hover { background: #e2e6ea; }

h2 { margin-top: 25px; }
</style>
</head>
<body>
<a class="back" href="index.php">На главную</a>
<?php if ($msg): ?><p class="msg"><?= htmlspecialchars($msg) ?></p><?php endif; ?>

<h2>Регистрация</h2>
<form method="post">
<input name="login" placeholder="Логин" required>
<input name="password" type="password" placeholder="Пароль" pattern=".{6,}" title="Минимум 6 символов" required>
<input name="fio" placeholder="ФИО" pattern="[А-Яа-яЁё ]+" title="Только кириллица и пробелы" required>
<input name="phone" placeholder="+7(XXX)-XXX-XX-XX" pattern="\+7\(\d{3}\)-\d{3}-\d{2}-\d{2}" title="+7(XXX)-XXX-XX-XX" required>
<input name="email" type="email" placeholder="Email" required>
<button name="register">Зарегистрироваться</button>
</form>

<h2>Авторизация</h2>
<form method="post">
<input name="login" placeholder="Логин" required>
<input name="password" type="password" placeholder="Пароль" required>
<button name="enter">Войти</button>
</form>
</body>
</html>
