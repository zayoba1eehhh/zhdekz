<?php
session_start();
// XAMPP: пароль пустой "". OpenServer: обычно тоже "" (если у root задан пароль — впиши его в кавычки)
$pdo = new PDO("mysql:host=localhost;dbname=ekz;charset=utf8mb4", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
if (isset($_GET['logout'])) {
  session_destroy();
  header('Location: index.php');
  exit;
}
if (empty($_SESSION['user'])) {
  header('Location: auth.php');
  exit;
}
if (isset($_POST['create'])) {
  $stmt = $pdo->prepare("INSERT INTO requests (user_login, address, phone, service, pay, wish_date) VALUES (?, ?, ?, ?, ?, ?)");
  $stmt->execute([$_SESSION['user'], $_POST['address'], $_POST['phone'], $_POST['service'], $_POST['pay'], $_POST['wish_date']]);
}
$stmt = $pdo->prepare("SELECT * FROM requests WHERE user_login = ? ORDER BY id DESC");
$stmt->execute([$_SESSION['user']]);
$requests = $stmt->fetchAll();
$services = $pdo->query("SELECT name FROM services ORDER BY id")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Кабинет</title>
<style>
/* ===== ОБЩИЙ ВИД СТРАНИЦЫ ===== */
body { font-family: Arial, sans-serif; max-width: 600px; margin: 20px auto; padding: 0 15px; }

/* ===== ПОЛЯ И КНОПКИ ===== */
input, select, button { display: block; width: 100%; margin: 6px 0; padding: 8px; box-sizing: border-box; }

/* ===== КНОПКА: цвет тут ===== */
button {
  background: #2c3e50;         /* цвет кнопки */
  color: #fff;                 /* цвет текста */
  border: none;
  cursor: pointer;
  transition: background 0.3s; /* плавность анимации */
}
button:hover { background: #1a252f; } /* подсветка при наведении */

/* ===== ТАБЛИЦА ЗАЯВОК ===== */
table { border-collapse: collapse; width: 100%; margin-top: 15px; }
td, th { border: 1px solid #ccc; padding: 6px; text-align: left; } /* цвет рамки тут */
</style>
</head>
<body>
<h2>Новая заявка</h2>
<form method="post">
<input name="address" placeholder="Адрес" required>
<input name="phone" placeholder="+7(XXX)-XXX-XX-XX" pattern="\+7\(\d{3}\)-\d{3}-\d{2}-\d{2}" required>
<select name="service" required>
<option value="">Выберите услугу</option>
<?php foreach ($services as $s): ?>
<option><?= htmlspecialchars($s['name']) ?></option>
<?php endforeach; ?>
</select>
<select name="pay" required>
<option value="">Тип оплаты</option>
<option>Наличные</option>
<option>Карта</option>
</select>
<input name="wish_date" type="datetime-local" required>
<button name="create">Создать заявку</button>
</form>

<h2>Мои заявки</h2>
<table>
<tr><th>Услуга</th><th>Дата</th><th>Оплата</th><th>Статус</th></tr>
<?php foreach ($requests as $r): ?>
<tr>
<td><?= htmlspecialchars($r['service']) ?></td>
<td><?= htmlspecialchars($r['wish_date']) ?></td>
<td><?= htmlspecialchars($r['pay']) ?></td>
<td><?= htmlspecialchars($r['status']) ?></td>
</tr>
<?php endforeach; ?>
</table>

<p><a href="index.php">На главную</a> | <a href="cabinet.php?logout=1">Выйти</a></p>
</body>
</html>
