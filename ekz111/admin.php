<?php
session_start();
// XAMPP: пароль пустой "". OpenServer: обычно тоже "" (если у root задан пароль — впиши его в кавычки)
$pdo = new PDO("mysql:host=localhost;dbname=ekz;charset=utf8mb4", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$msg = '';
if (isset($_GET['logout'])) {
  unset($_SESSION['admin']);
  header('Location: admin.php');
  exit;
}
if (isset($_POST['enter'])) {
  if ($_POST['login'] === 'adminka' && $_POST['password'] === 'password') {
    $_SESSION['admin'] = true;
  } else {
    $msg = 'Неверные данные';
  }
}
if (!empty($_SESSION['admin'])) {
  if (isset($_POST['add_service'])) {
    $pdo->prepare("INSERT INTO services (name, price) VALUES (?, ?)")->execute([$_POST['name'], $_POST['price']]);
  }
  if (isset($_POST['edit_service'])) {
    $pdo->prepare("UPDATE services SET name = ?, price = ? WHERE id = ?")->execute([$_POST['name'], $_POST['price'], $_POST['id']]);
  }
  if (isset($_POST['del_service'])) {
    $pdo->prepare("DELETE FROM services WHERE id = ?")->execute([$_POST['id']]);
  }
  if (isset($_POST['add_user'])) {
    $check = $pdo->prepare("SELECT id FROM users WHERE login = ?");
    $check->execute([$_POST['login']]);
    if ($check->fetch()) {
      $msg = 'Логин уже занят';
    } else {
      $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
      $pdo->prepare("INSERT INTO users (login, password, fio, phone, email) VALUES (?, ?, ?, ?, ?)")
          ->execute([$_POST['login'], $hash, $_POST['fio'], $_POST['phone'], $_POST['email']]);
    }
  }
  if (isset($_POST['edit_user'])) {
    $pdo->prepare("UPDATE users SET fio = ?, phone = ?, email = ? WHERE id = ?")
        ->execute([$_POST['fio'], $_POST['phone'], $_POST['email'], $_POST['id']]);
  }
  if (isset($_POST['del_user'])) {
    $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$_POST['id']]);
  }
  if (isset($_POST['add_request'])) {
    $pdo->prepare("INSERT INTO requests (user_login, address, phone, service, pay, wish_date) VALUES (?, ?, ?, ?, ?, ?)")
        ->execute([$_POST['user_login'], $_POST['address'], $_POST['phone'], $_POST['service'], $_POST['pay'], $_POST['wish_date']]);
  }
  if (isset($_POST['edit_request'])) {
    $pdo->prepare("UPDATE requests SET status = ?, reason = ? WHERE id = ?")->execute([$_POST['status'], $_POST['reason'], $_POST['id']]);
  }
  if (isset($_POST['del_request'])) {
    $pdo->prepare("DELETE FROM requests WHERE id = ?")->execute([$_POST['id']]);
  }
  $services = $pdo->query("SELECT * FROM services ORDER BY id")->fetchAll();
  $users = $pdo->query("SELECT * FROM users ORDER BY id")->fetchAll();
  $requests = $pdo->query("SELECT * FROM requests ORDER BY id DESC")->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Админ</title>
<style>
/* ===== ОБЩИЙ ВИД СТРАНИЦЫ ===== */
body { font-family: Arial, sans-serif; max-width: 900px; margin: 20px auto; padding: 0 15px; }

/* ===== ПОЛЯ И КНОПКИ ===== */
input, select, button { margin: 3px 0; padding: 6px; box-sizing: border-box; }

/* ===== КНОПКА: цвет тут ===== */
button {
  background: #2c3e50;         /* цвет кнопки */
  color: #fff;                 /* цвет текста */
  border: none;
  cursor: pointer;
  transition: background 0.3s; /* плавность анимации */
}
button:hover { background: #1a252f; } /* подсветка при наведении */

/* ===== ТАБЛИЦЫ ===== */
table { border-collapse: collapse; width: 100%; margin-bottom: 30px; }
td, th { border: 1px solid #ccc; padding: 6px; text-align: left; } /* цвет рамки тут */

/* ===== СООБЩЕНИЕ ===== */
.msg { color: #c0392b; }

/* ===== ЛЁГКАЯ КНОПКА "ВЫЙТИ" (цвет фона и текста тут) ===== */
.logout {
  display: inline-block;
  background: #f0f2f5;
  color: #2c3e50;
  padding: 6px 14px;
  border-radius: 6px;
  text-decoration: none;
  border: 1px solid #d0d5da;
  transition: background 0.3s;
}
.logout:hover { background: #e2e6ea; }
</style>
</head>
<body>
<?php if (empty($_SESSION['admin'])): ?>
<h2>Вход администратора</h2>
<?php if ($msg): ?><p class="msg"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
<form method="post">
<input name="login" placeholder="Логин" required>
<input name="password" type="password" placeholder="Пароль" required>
<button name="enter">Войти</button>
</form>
<?php else: ?>
<p><a class="logout" href="admin.php?logout=1">Выйти</a></p>
<?php if ($msg): ?><p class="msg"><?= htmlspecialchars($msg) ?></p><?php endif; ?>

<h2>Услуги</h2>
<table>
<tr><th>ID</th><th>Название и цена</th><th>Удалить</th></tr>
<?php foreach ($services as $s): ?>
<tr>
<td><?= $s['id'] ?></td>
<td>
<form method="post" style="display:flex;gap:5px">
<input type="hidden" name="id" value="<?= $s['id'] ?>">
<input name="name" value="<?= htmlspecialchars($s['name']) ?>" required>
<input name="price" type="number" step="0.01" value="<?= htmlspecialchars($s['price']) ?>" required>
<button name="edit_service">Сохранить</button>
</form>
</td>
<td>
<form method="post" onsubmit="return confirm('Удалить?')">
<input type="hidden" name="id" value="<?= $s['id'] ?>">
<button name="del_service">Удалить</button>
</form>
</td>
</tr>
<?php endforeach; ?>
<tr>
<td>+</td>
<td colspan="2">
<form method="post" style="display:flex;gap:5px">
<input name="name" placeholder="Название услуги" required>
<input name="price" type="number" step="0.01" placeholder="Цена" required>
<button name="add_service">Добавить</button>
</form>
</td>
</tr>
</table>

<h2>Пользователи</h2>
<table>
<tr><th>ID</th><th>Логин</th><th>ФИО / Телефон / Email</th><th>Удалить</th></tr>
<?php foreach ($users as $u): ?>
<tr>
<td><?= $u['id'] ?></td>
<td><?= htmlspecialchars($u['login']) ?></td>
<td>
<form method="post" style="display:flex;gap:5px;flex-wrap:wrap">
<input type="hidden" name="id" value="<?= $u['id'] ?>">
<input name="fio" value="<?= htmlspecialchars($u['fio']) ?>" required>
<input name="phone" value="<?= htmlspecialchars($u['phone']) ?>" required>
<input name="email" value="<?= htmlspecialchars($u['email']) ?>" required>
<button name="edit_user">Сохранить</button>
</form>
</td>
<td>
<form method="post" onsubmit="return confirm('Удалить?')">
<input type="hidden" name="id" value="<?= $u['id'] ?>">
<button name="del_user">Удалить</button>
</form>
</td>
</tr>
<?php endforeach; ?>
<tr>
<td>+</td>
<td colspan="3">
<form method="post" style="display:flex;gap:5px;flex-wrap:wrap">
<input name="login" placeholder="Логин" required>
<input name="password" placeholder="Пароль" required>
<input name="fio" placeholder="ФИО" required>
<input name="phone" placeholder="Телефон" required>
<input name="email" type="email" placeholder="Email" required>
<button name="add_user">Добавить</button>
</form>
</td>
</tr>
</table>

<h2>Заявки</h2>
<table>
<tr><th>ID</th><th>Пользователь</th><th>Адрес</th><th>Услуга</th><th>Статус</th><th>Изменить</th><th>Удалить</th></tr>
<?php foreach ($requests as $r): ?>
<tr>
<td><?= $r['id'] ?></td>
<td><?= htmlspecialchars($r['user_login']) ?></td>
<td><?= htmlspecialchars($r['address']) ?></td>
<td><?= htmlspecialchars($r['service']) ?></td>
<td><?= htmlspecialchars($r['status']) ?></td>
<td>
<form method="post" style="display:flex;gap:5px">
<input type="hidden" name="id" value="<?= $r['id'] ?>">
<select name="status">
<option>новая</option>
<option>в работе</option>
<option>выполнено</option>
<option>отменено</option>
</select>
<input name="reason" placeholder="Причина" value="<?= htmlspecialchars($r['reason']) ?>">
<button name="edit_request">Сохранить</button>
</form>
</td>
<td>
<form method="post" onsubmit="return confirm('Удалить?')">
<input type="hidden" name="id" value="<?= $r['id'] ?>">
<button name="del_request">Удалить</button>
</form>
</td>
</tr>
<?php endforeach; ?>
<tr>
<td>+</td>
<td colspan="6">
<form method="post" style="display:flex;gap:5px;flex-wrap:wrap">
<input name="user_login" placeholder="Логин клиента" required>
<input name="address" placeholder="Адрес" required>
<input name="phone" placeholder="Телефон" required>
<select name="service" required>
<option value="">Услуга</option>
<?php foreach ($services as $s): ?>
<option><?= htmlspecialchars($s['name']) ?></option>
<?php endforeach; ?>
</select>
<select name="pay" required>
<option value="">Оплата</option>
<option>Наличные</option>
<option>Карта</option>
</select>
<input name="wish_date" type="datetime-local" required>
<button name="add_request">Добавить</button>
</form>
</td>
</tr>
</table>
<?php endif; ?>
</body>
</html>
