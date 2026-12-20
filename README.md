# PHP: «Глухая бабушка», CAPTCHA, интернет-магазин Eshop

Учебный репозиторий по дисциплине «Язык программирования PHP». Все три задания лежат в одном репозитории.

```
php_course/
├── task1_grandma/            Задание «Глухая бабушка» (PHP CLI)
│   └── grandma.php
├── task2_captcha/            Задание «Создание и использование CAPTCHA»
│   ├── index.php             форма с картинкой и полем ввода
│   ├── captcha.php           генерация картинки + запись строки в сессию
│   ├── check.php             проверка введённого кода
│   ├── config.php            настройки (размер, шрифт, алфавит, длина)
│   ├── noise.jpg             фон для картинки
│   └── fonts/DejaVuSans-Bold.ttf
└── eshop/                    Итоговое задание: интернет-магазин книг
    ├── init.php              сессия, автозагрузка классов, Eshop::init(), Basket::init()
    ├── config.php            настройки подключения к БД
    ├── catalog.php           каталог (Eshop::getItemsFromCatalog)
    ├── add_to_basket.php     добавление товара в корзину
    ├── basket.php            корзина: показ, удаление, «оформить»
    ├── orderform.php         форма данных покупателя
    ├── save_order.php        сохранение заказа (Eshop::saveOrder)
    ├── order_done.php        «спасибо за заказ»
    ├── enter.php / login.php / logout.php   вход/выход администратора
    ├── core/                 Book, Basket, Eshop, Order, User
    ├── admin/                index, add_item_to_catalog, save_item_to_catalog,
    │                         orders, add_user, save_user
    ├── templates/            header.php, footer.php
    ├── assets/style.css
    └── sql/eshop.sql         БД eshop: таблицы, 9 хранимых процедур, демо-данные
```

---

## 1. «Глухая бабушка» — `task1_grandma/grandma.php`

Запуск из консоли:

```
php grandma.php
```

Правила, которые реализованы:

| Ввод | Ответ бабушки |
| --- | --- |
| фраза **без** `!` на конце | `АСЬ?! ГОВОРИ ГРОМЧЕ, ВНУЧЕК!` |
| фраза с `!` на конце (крик) | `НЕТ, НИ РАЗУ С <год> ГОДА!` — год случайный из 1930–1950 и каждый раз другой |
| `ПОКА!` — три отдельные строки подряд | `ДО СВИДАНИЯ, МИЛЫЙ!` и выход из программы |
| `ПОКА!` один или два раза | бабушка «не расслышала»: `НЕТ, НИ РАЗУ С <год> ГОДА!`, счётчик продолжает считать |
| `ПОКА! ПОКА! ПОКА!` в одной строке | это один крик, а не прощание: `НЕТ, НИ РАЗУ С <год> ГОДА!`, счётчик сбрасывается |

Счётчик прощаний сбрасывается любой другой строкой: после `ПОКА!` → `который час?` → `ПОКА!` → `ПОКА!` разговор ещё продолжается.

Пример сеанса:

```
ЧЕГО СКАЗАТЬ-ТО ХОТЕЛ, МИЛОК?!
> который час?
АСЬ?! ГОВОРИ ГРОМЧЕ, ВНУЧЕК!
> который час?!
НЕТ, НИ РАЗУ С 1944 ГОДА!
> ПОКА!
НЕТ, НИ РАЗУ С 1937 ГОДА!
> ПОКА! ПОКА! ПОКА!
НЕТ, НИ РАЗУ С 1946 ГОДА!
> ПОКА!
НЕТ, НИ РАЗУ С 1941 ГОДА!
> ПОКА!
НЕТ, НИ РАЗУ С 1933 ГОДА!
> ПОКА!
ДО СВИДАНИЯ, МИЛЫЙ!
```

Требования к PHP: только CLI и расширение `mbstring`.

---

## 2. CAPTCHA — `task2_captcha/`

Как работает:

1. `index.php` показывает форму; `<img src="captcha.php?…">` запрашивает картинку.
2. `captcha.php`:
    - берёт случайную строку из 5–6 символов (`ABCDEFGHJKLMNPQRSTUVWXYZ23456789` — без похожих `I`, `O`, `0`, `1`);
    - сохраняет её в сессию: `$_SESSION['captcha']`;
    - рисует фон из `noise.jpg` (растягивается под размер картинки), добавляет шум-точки и пишет символы шрифтом 20–30 pt с шагом 40 px (случайный наклон и цвет).
3. `check.php` сравнивает ввод пользователя (без учёта регистра) со строкой из сессии и возвращает на форму с сообщением «Верно» / «Неверно». После проверки код удаляется из сессии — он одноразовый.

Локальный запуск:

```
php -S 127.0.0.1:8001 -t task2_captcha
http://127.0.0.1:8001/index.php
```

---

## 3. Интернет-магазин Eshop — `eshop/`

### Установка

1. Создать БД и импортировать `sql/eshop.sql` (схема, 9 хранимых процедур, 8 книг и администратор `admin` / `admin123`):\
   mysql -u root -p \< eshop/sql/eshop.sql
2. Указать доступы к БД в `eshop/config.php` (по умолчанию `127.0.0.1`, `eshop`, `root`, пустой пароль — как в XAMPP). Допускается через переменные окружения `ESHOP_DB_HOST`, `ESHOP_DB_PORT`, `ESHOP_DB_NAME`, `ESHOP_DB_USER`, `ESHOP_DB_PASS`.
3. Положить папку `eshop` в корень сайта (например, `htdocs/eshop`) и открыть `http://localhost/eshop/catalog.php`. Путь относительно корня вычисляется автоматически (`url()` в `init.php`), переделывать ссылки не нужно.
4. Админка: `http://localhost/eshop/enter.php` → `admin` / `admin123`.

Требования: PHP 8.0+ (`pdo_mysql`, `session`, `mbstring`), MySQL 8 или MariaDB 10.4+.

### Как устроено

- **`init.php`** — общий инициализатор: `session_start()`, автозагрузка классов из `core/`, `Eshop::init()`, `Basket::init()`. Если страница объявила `define('ES_ADMIN', true)` (это делают только страницы админки) и в сессии нет ключа `admin` — переадресация на `enter.php`.
- **`Book`** — товар каталога: `id`, `title`, `author`, `price`, `pubyear` + `quantity` для корзины; `Book::fromArray()`.
- **`Basket`** — корзина в cookie `eshop` (`{"order-id":"…","2":1,"15":2}`): `init()`, `create()`, `read()`, `save()`, `add()`, `remove()`, `clear()`, `items()`, `orderId()`.
- **`Eshop`** — статические обёртки над хранимыми процедурами:
    - `addItemToCatalog(Book)`, `getItemsFromCatalog(): Iterator`;
    - `addItemToBasket()`, `removeItemFromBasket()`, `getItemsFromBasket(): Iterator`;
    - `saveOrder(Order)` — `spSaveOrder` + `spSaveOrderedItems` в транзакции, затем очистка корзины; `getOrders(): Iterator`;
    - `userAdd(User)`, `userGet(User): User`, `userCheck(User): bool`, `createHash(string): string`, `isAdmin()`, `logIn(User)`, `logOut()`.
- **`Order`** — `customer`, `email`, `phone`, `address`, `id` (строковый номер заказа `orders.order_id`), `dbId`, `created`, `items`, `total()`.
- **`User`** — `id`, `login`, `password` (в БД — `password_hash`), `email`, `created`.

### Хранимые процедуры (`sql/eshop.sql`)

| Процедура | Назначение |
| --- | --- |
| `spAddItemToCatalog(title, author, price, pubyear)` | добавить товар |
| `spGetCatalog()` | все товары каталога |
| `spGetItemsForBasket(ids)` | товары корзины по списку id (`FIND_IN_SET`) |
| `spSaveOrder(order_id, customer, email, phone, address, created)` | шапка заказа |
| `spSaveOrderedItems(order_id, item_id, quantity)` | позиция заказа |
| `spGetOrders()` | все заказы |
| `spGetOrderedItems(order_id)` | позиции заказа + данные товара |
| `spSaveAdmin(login, password, email)` | добавить администратора |
| `spGetAdmin(login)` | администратор по логину |

### Сценарий работы

`catalog.php` → «В корзину» (`add_to_basket.php`) → `basket.php` → «Оформить заказ» (`orderform.php`) → `save_order.php` → заказ в `orders` + `ordered_items`, корзина очищается → `order_done.php`. В админке: `admin/orders.php` показывает заказы с позициями и итогом, `admin/add_item_to_catalog.php` → `admin/save_item_to_catalog.php` добавляет книги, `admin/add_user.php` → `admin/save_user.php` создаёт администратора.
