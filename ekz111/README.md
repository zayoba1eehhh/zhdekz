# Памятка по проекту

## Состав файлов
- `index.php` — главная страница, место под логотип, подключение к БД.
- `auth.php` — регистрация и авторизация, проверки (дубль логина, длина пароля, email).
- `cabinet.php` — личный кабинет: создание заявки (услуги берутся из таблицы `services`) и история своих заявок.
- `admin.php` — панель администратора: управление тремя таблицами (услуги, пользователи, заявки) — добавление, редактирование, удаление.
- `db.sql` — создание базы `ekz` и таблиц `users`, `services`, `requests` + начальные данные.
- `foto.jpg` — картинка-заглушка для главной (фото перед текстом). Заменить на свою с тем же именем или поменять имя в `index.php` (`<img class="foto" src="foto.jpg">`).

## Данные для входа
Админка: логин `adminka`, пароль `password`.
Готовый пользователь (из `db.sql`): логин `user1`, пароль `123456`.

## Под какую тему подходит
Проект нейтральный (магазин, салон, библиотека, любые услуги). Чтобы сменить тему — переименовать услуги в таблице `services` (через админку или в `db.sql`) и подписи на страницах.

## Запуск на XAMPP
1. Папку `ekz111` положить в `C:\xampp\htdocs\`.
2. В XAMPP Control Panel запустить Apache и MySQL.
3. Открыть `http://localhost/phpmyadmin` → вкладка «Импорт» → выбрать `db.sql` → выполнить.
4. Открыть сайт: `http://localhost/ekz111/index.php`

## Запуск на OpenServer
1. Папку `ekz111` положить в `C:\OpenServer\domains\`.
2. Запустить OpenServer, дождаться зелёного флажка.
3. Через меню OpenServer открыть phpMyAdmin → «Импорт» → выбрать `db.sql`.
4. Открыть сайт: `http://ekz111/index.php`
   (если папка лежит внутри домена localhost — то `http://localhost/ekz111/index.php`)

## Подключение к БД (что менять)
Строка в каждом php-файле наверху:
```php
$pdo = new PDO("mysql:host=localhost;dbname=ekz;charset=utf8mb4", "root", "");
```
- XAMPP: пользователь `root`, пароль пустой `""` (как сейчас).
- OpenServer: по умолчанию тоже `root` и пустой пароль `""`.
- Если у root задан пароль — вписать его в третьи кавычки.
- Имя базы `ekz` — должно совпадать с тем, что в `db.sql`.

## Если переименовать базу данных
Имя базы прописано в двух местах — поменять нужно в обоих, иначе будет ошибка `Unknown database`.
1. В файле `db.sql` (две строки сверху):
   ```sql
   CREATE DATABASE IF NOT EXISTS ekz CHARACTER SET utf8mb4;
   USE ekz;
   ```
2. В строке подключения в каждом php-файле наверху (`index.php`, `auth.php`, `cabinet.php`, `admin.php`) — часть `dbname=ekz`:
   ```php
   $pdo = new PDO("mysql:host=localhost;dbname=ekz;charset=utf8mb4", "root", "");
   ```
Везде вместо `ekz` написать новое имя (одинаковое во всех 5 файлах). После этого заново импортировать `db.sql` через phpMyAdmin.

## Что делать при ошибке
- `SQLSTATE[HY000] [1045] Access denied for user 'root'` — неверный пароль. Поставить пустой `""` (XAMPP/OpenServer).
- `Unknown database 'ekz'` — не импортирован `db.sql`. Импортировать через phpMyAdmin.
- `[2002] Connection refused` или `No such file` — не запущен MySQL. Запустить MySQL в панели.
- Белая страница или ошибка 500 — чаще всего одна из причин выше; проверить запуск MySQL и импорт базы.
- Кириллица отображается как `?????` — проверить, что в строке подключения есть `charset=utf8mb4` (в коде уже есть).
- Apache не стартует (порт 80 занят) — сменить порт Apache или закрыть программу, занявшую порт.

## Где менять оформление
В каждом файле в блоке `<style>` стоят комментарии:
- цвет кнопки и текста кнопки;
- цвет верхней плашки и фона;
- цвет рамок таблицы;
- место под логотип на главной (заменить текст внутри `.logo` на `<img src="logo.png" alt="">`).
Анимация кнопок (плавная подсветка при наведении) уже работает, менять не нужно.

## Структура БД (можно дополнять)
Таблица `users`: `id, login, password (хеш), fio, phone, email`.
Таблица `services`: `id, name, price`.
Таблица `requests`: `id, user_login, address, phone, service, pay, wish_date, status, reason`.
Связи: `requests.user_login` ссылается на `users.login`; `requests.service` хранит название из `services`.
Чтобы расширить — добавить новый столбец через `ALTER TABLE` или новую таблицу в `db.sql`.

## Что умеет админка
- Услуги: добавить, изменить (название и цену), удалить.
- Пользователи: добавить (пароль сохраняется хешем), изменить (ФИО/телефон/email), удалить.
- Заявки: добавить, сменить статус (новая / в работе / выполнено / отменено + причина), удалить.

## Готовые шаблоны для вставки (копировать в код)
Все вставки самостоятельные, без сторонних библиотек. Вставлять внутрь `<body>` нужной страницы (если не указано иное). Картинки класть в папку проекта рядом с php-файлами.

### 1. Картинка
```html
<img src="foto.jpg" alt="описание" style="max-width:100%;border-radius:8px;">
```

### 2. Логотип-картинка (заменить текст в .logo на главной)
```html
<img src="logo.png" alt="логотип" style="height:50px;">
```

### 3. Слайдер картинок (автопрокрутка)
```html
<div id="slider" style="max-width:500px;margin:20px auto;">
  <img class="slide" src="1.jpg" style="width:100%;display:block;">
  <img class="slide" src="2.jpg" style="width:100%;display:none;">
  <img class="slide" src="3.jpg" style="width:100%;display:none;">
</div>
<script>
let i = 0, sl = document.querySelectorAll('#slider .slide');
setInterval(() => {
  sl[i].style.display = 'none';
  i = (i + 1) % sl.length;
  sl[i].style.display = 'block';
}, 2500); // скорость смены в мс
</script>
```

### 4. Кнопка «Наверх»
```html
<button onclick="scrollTo(0,0)" style="position:fixed;right:20px;bottom:20px;padding:10px 14px;">Наверх</button>
```

### 5. Модальное окно (всплывающее)
```html
<button onclick="document.getElementById('modal').style.display='flex'">Открыть окно</button>
<div id="modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);align-items:center;justify-content:center;">
  <div style="background:#fff;padding:20px;border-radius:8px;max-width:400px;">
    <p>Текст во всплывающем окне.</p>
    <button onclick="document.getElementById('modal').style.display='none'">Закрыть</button>
  </div>
</div>
```

### 6. Выпадающее меню
```html
<div style="position:relative;display:inline-block;">
  <button>Меню</button>
  <div style="display:none;position:absolute;background:#fff;border:1px solid #ccc;"
       onmouseleave="this.style.display='none'">
    <a href="#" style="display:block;padding:8px 15px;">Пункт 1</a>
    <a href="#" style="display:block;padding:8px 15px;">Пункт 2</a>
  </div>
</div>
<script>
document.currentScript.previousElementSibling
  .querySelector('button').onmouseenter = e => e.target.nextElementSibling.style.display='block';
</script>
```

### 7. Аккордеон (раскрывающийся блок / FAQ)
```html
<div onclick="this.nextElementSibling.style.display = this.nextElementSibling.style.display==='block'?'none':'block'"
     style="background:#eee;padding:10px;cursor:pointer;">Вопрос — нажми</div>
<div style="display:none;padding:10px;">Ответ на вопрос.</div>
```

### 8. Видео с YouTube
```html
<iframe width="500" height="280" src="https://www.youtube.com/embed/ID_ВИДЕО" frameborder="0" allowfullscreen></iframe>
```

### 9. Своё видео из файла
```html
<video src="video.mp4" controls style="max-width:100%;"></video>
```

### 10. Карта (Яндекс/Google через iframe)
```html
<iframe src="ССЫЛКА_С_КАРТЫ" width="100%" height="300" frameborder="0"></iframe>
```

### 11. Галерея картинок (сеткой)
```html
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;">
  <img src="1.jpg" style="width:100%;"><img src="2.jpg" style="width:100%;"><img src="3.jpg" style="width:100%;">
</div>
```

### 12. Бегущая строка / объявление
```html
<marquee style="background:#2c3e50;color:#fff;padding:6px;">Акция: текст объявления.</marquee>
```

### 13. Таймер обратного отсчёта
```html
<p id="timer"></p>
<script>
let sec = 60; // секунд
setInterval(() => { document.getElementById('timer').textContent = 'Осталось: ' + sec + ' сек'; if (sec>0) sec--; }, 1000);
</script>
```

### 14. Переключатель тёмной темы
```html
<button onclick="document.body.classList.toggle('dark')">Сменить тему</button>
<style>
body.dark { background:#222; color:#eee; }
</style>
```

### 15. Плавное появление при загрузке страницы
```html
<style>
@keyframes show { from { opacity:0; } to { opacity:1; } }
body { animation: show 0.8s; }
</style>
```

## Готовые улучшения дизайна (копировать в блок `<style>`)
Это оформление, без мобильного адаптива. Вставлять внутрь `<style>` нужной страницы. Цвета и размеры менять под свою тему.

### 1. Красивый шрифт (Google Fonts)
В `<head>` добавить ссылку:
```html
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
```
В `<style>` заменить шрифт:
```css
body { font-family: 'Montserrat', Arial, sans-serif; }
```

### 2. Все цвета в одном месте (CSS-переменные)
Меняешь два значения — перекрашивается вся страница.
```css
:root {
  --main: #2c3e50;   /* основной цвет (шапка, кнопки) */
  --hover: #1a252f;  /* цвет при наведении */
}
header, button { background: var(--main); }
nav a:hover, button:hover { background: var(--hover); }
```

### 3. Готовые цветовые темы (вставить значения в переменные выше)
```css
/* синяя */   --main:#2c3e50; --hover:#1a252f;
/* зелёная */ --main:#27ae60; --hover:#1e8449;
/* бордовая */--main:#8e2434; --hover:#5e1722;
/* тёмная */  --main:#111;    --hover:#333;
```

### 4. Тень у блоков и таблиц (объём)
```css
table, header { box-shadow: 0 2px 8px rgba(0,0,0,.15); }
```

### 5. Скругление углов
```css
input, button, table { border-radius: 8px; }
input, button { border-radius: 6px; }
```

### 6. Градиентная шапка
```css
header { background: linear-gradient(90deg, #2c3e50, #4ca1af); }
```

### 7. Фон страницы (цвет или картинка)
```css
body { background: #f4f6f8; }                 /* ровный цвет */
/* или картинкой: */
body { background: url('fon.jpg') center/cover fixed; }
```

### 8. Полосатые строки таблицы
```css
tr:nth-child(even) { background: #f2f2f2; }
```

### 9. Подсветка строки таблицы при наведении
```css
tbody tr:hover, table tr:hover { background: #eaf2ff; }
```

### 10. Поле ввода подсвечивается при фокусе
```css
input:focus, select:focus {
  outline: none;
  border: 1px solid #2c3e50;
  box-shadow: 0 0 4px rgba(44,62,80,.5);
}
```

### 11. Объёмная кнопка с тенью
```css
button {
  border-radius: 6px;
  box-shadow: 0 3px 6px rgba(0,0,0,.2);
  transition: transform .15s, box-shadow .15s;
}
button:hover { transform: translateY(-2px); box-shadow: 0 5px 10px rgba(0,0,0,.3); }
```

### 12. Карточка вокруг формы (по центру)
```css
form {
  max-width: 400px;
  margin: 20px auto;
  padding: 25px;
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 2px 12px rgba(0,0,0,.12);
}
```

### 13. Услуги карточками (вместо строк) — обернуть вывод в div
HTML:
```html
<div class="cards">
  <div class="card"><b>Услуга 1</b><p>1000 руб.</p></div>
  <div class="card"><b>Услуга 2</b><p>2000 руб.</p></div>
</div>
```
CSS:
```css
.cards { display: flex; gap: 15px; flex-wrap: wrap; }
.card {
  flex: 1 1 200px;
  padding: 20px;
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 2px 8px rgba(0,0,0,.12);
  text-align: center;
}
```

### 14. Подчёркивание ссылок навигации при наведении (анимация)
```css
nav a { position: relative; text-decoration: none; }
nav a::after {
  content: ''; position: absolute; left: 0; bottom: -3px;
  width: 0; height: 2px; background: #fff; transition: width .3s;
}
nav a:hover::after { width: 100%; }
```

### 15. Заголовок с акцентной полосой слева
```css
h2 {
  border-left: 5px solid #2c3e50;
  padding-left: 10px;
}
```

### 16. Footer внизу страницы
```html
<footer style="background:#2c3e50;color:#fff;text-align:center;padding:15px;margin-top:40px;">
  Текст в подвале сайта
</footer>
```

