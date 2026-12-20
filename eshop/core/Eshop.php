<?php
/**
 * Ядро интернет-магазина.
 *
 * Статические методы-обёртки над хранимыми процедурами БД (sp*):
 *   каталог  — addItemToCatalog(), getItemsFromCatalog()
 *   корзина  — addItemToBasket(), removeItemFromBasket(), getItemsFromBasket()
 *   заказы   — saveOrder(), getOrders()
 *   админы   — userAdd(), userCheck(), userGet(), createHash(),
 *              isAdmin(), logIn(), logOut()
 */
declare(strict_types=1);

class Eshop
{
    public static ?PDO $pdo = null;

    /** Текст последней ошибки (для сообщений пользователю) */
    public static string $lastError = '';

    /**
     * Подключение к БД. Вызывается из init.php.
     */
    public static function init(): void
    {
        if (self::$pdo instanceof PDO) {
            return;
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            DB_HOST,
            DB_PORT,
            DB_NAME
        );

        try {
            self::$pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => true,
            ]);

            // Явно задаём collation соединения — иначе на MariaDB 11.x
            // сравнение параметров процедур с колонками utf8mb4_unicode_ci
            // падает с ошибкой «Illegal mix of collations».
            self::$pdo->exec('SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci');
        } catch (PDOException $e) {
            die('Нет соединения с базой данных: ' . h($e->getMessage()));
        }
    }

    /* ------------------------------------------------------------------
     *  Служебные методы работы с хранимыми процедурами
     * ------------------------------------------------------------------ */

    /**
     * Вызов хранимой процедуры с позиционными параметрами.
     */
    protected static function call(string $procedure, array $params = []): PDOStatement
    {
        $placeholders = implode(', ', array_fill(0, count($params), '?'));
        $sql = 'CALL ' . $procedure . '(' . $placeholders . ')';

        $stmt = self::$pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt;
    }

    /**
     * Вызов процедуры, возвращающей одну таблицу, с выборкой всех строк.
     */
    protected static function fetchAll(string $procedure, array $params = []): array
    {
        $stmt = self::call($procedure, $params);
        $rows = $stmt->fetchAll();
        $stmt->closeCursor();

        return $rows;
    }

    /* ------------------------------------------------------------------
     *  Каталог
     * ------------------------------------------------------------------ */

    /**
     * Добавить книгу в каталог (ХП spAddItemToCatalog).
     */
    public static function addItemToCatalog(Book $book): bool
    {
        try {
            $stmt = self::call('spAddItemToCatalog', [
                $book->title,
                $book->author,
                $book->price,
                $book->pubyear,
            ]);
            $stmt->closeCursor();
            $stmt = null;

            return true;
        } catch (PDOException $e) {
            self::$lastError = $e->getMessage();
            return false;
        }
    }

    /**
     * Все товары каталога в виде итератора объектов Book (ХП spGetCatalog).
     */
    public static function getItemsFromCatalog(): Iterator
    {
        $books = [];
        foreach (self::fetchAll('spGetCatalog') as $row) {
            $books[] = Book::fromArray($row);
        }

        return new IteratorIterator(new ArrayIterator($books));
    }

    /* ------------------------------------------------------------------
     *  Корзина
     * ------------------------------------------------------------------ */

    /**
     * Добавить товар в корзину.
     */
    public static function addItemToBasket(int $itemId, int $quantity = 1): bool
    {
        if ($itemId <= 0 || $quantity <= 0) {
            self::$lastError = 'Некорректный товар или количество.';
            return false;
        }

        $stmt = self::$pdo->prepare('SELECT 1 FROM catalog WHERE id = ?');
        $stmt->execute([$itemId]);
        $exists = (bool)$stmt->fetchColumn();
        $stmt->closeCursor();

        if (!$exists) {
            self::$lastError = 'Товар не найден в каталоге.';
            return false;
        }

        Basket::add($itemId, $quantity);
        return true;
    }

    /**
     * Удалить товар из корзины.
     */
    public static function removeItemFromBasket(int $itemId): bool
    {
        Basket::remove($itemId);
        return true;
    }

    /**
     * Товары корзины с количеством — итератор объектов Book (ХП spGetItemsForBasket).
     */
    public static function getItemsFromBasket(): Iterator
    {
        $basket = Basket::items();

        $ids = [];
        foreach (array_keys($basket) as $key) {
            if ($key !== Basket::ORDER_ID_KEY) {
                $ids[] = (int)$key;
            }
        }

        if (!$ids) {
            return new IteratorIterator(new ArrayIterator([]));
        }

        $books = [];
        foreach (self::fetchAll('spGetItemsForBasket', [implode(',', $ids)]) as $row) {
            $book = Book::fromArray($row);
            $book->quantity = (int)($basket[$book->id] ?? 1);
            $books[] = $book;
        }

        return new IteratorIterator(new ArrayIterator($books));
    }

    /**
     * Позиции корзины в виде массива для сохранения заказа.
     *
     * @return array<int, array{item_id:int, quantity:int}>
     */
    public static function getBasketItemsArray(): array
    {
        $items = [];
        foreach (Basket::items() as $key => $value) {
            if ($key === Basket::ORDER_ID_KEY) {
                continue;
            }
            $items[] = ['item_id' => (int)$key, 'quantity' => (int)$value];
        }

        return $items;
    }

    /* ------------------------------------------------------------------
     *  Заказы
     * ------------------------------------------------------------------ */

    /**
     * Сохранить заказ: шапка (spSaveOrder) + позиции (spSaveOrderedItems),
     * затем очистить корзину. Всё — в одной транзакции.
     */
    public static function saveOrder(Order $order): bool
    {
        if ($order->id === '') {
            $order->id = self::generateOrderId();
        }
        if ($order->created === '') {
            $order->created = date('Y-m-d H:i:s');
        }
        if (!$order->items) {
            $order->items = self::getBasketItemsArray();
        }
        if (!$order->items) {
            self::$lastError = 'Корзина пуста.';
            return false;
        }

        try {
            self::$pdo->beginTransaction();

            $stmt = self::call('spSaveOrder', [
                $order->id,
                $order->customer,
                $order->email,
                $order->phone,
                $order->address,
                $order->created,
            ]);
            $stmt->closeCursor();

            foreach ($order->items as $item) {
                $stmt = self::call('spSaveOrderedItems', [
                    $order->id,
                    (int)$item['item_id'],
                    (int)$item['quantity'],
                ]);
                $stmt->closeCursor();
            }

            self::$pdo->commit();
        } catch (PDOException $e) {
            if (self::$pdo->inTransaction()) {
                self::$pdo->rollBack();
            }
            self::$lastError = $e->getMessage();
            return false;
        }

        Basket::clear();
        return true;
    }

    /**
     * Все заказы с позициями — итератор объектов Order.
     * Позиции загружаются хранимой процедурой spGetOrderedItems.
     */
    public static function getOrders(): Iterator
    {
        $orders = [];

        foreach (self::fetchAll('spGetOrders') as $row) {
            $order = Order::fromArray($row);
            $order->items = self::fetchAll('spGetOrderedItems', [$order->id]);
            $orders[] = $order;
        }

        return new IteratorIterator(new ArrayIterator($orders));
    }

    /* ------------------------------------------------------------------
     *  Пользователи (администраторы)
     * ------------------------------------------------------------------ */

    /**
     * Добавить администратора (ХП spSaveAdmin).
     * В $user->password должен уже лежать хеш (см. createHash()).
     */
    public static function userAdd(User $user): bool
    {
        try {
            $stmt = self::call('spSaveAdmin', [
                $user->login,
                $user->password,
                $user->email,
            ]);
            $stmt->closeCursor();
            $stmt = null;

            return true;
        } catch (PDOException $e) {
            self::$lastError = $e->getMessage();
            return false;
        }
    }

    /**
     * Найти пользователя по логину (ХП spGetAdmin).
     * Если не найден — возвращает пустой объект User (id = 0).
     */
    public static function userGet(User $user): User
    {
        $rows = self::fetchAll('spGetAdmin', [$user->login]);

        if (!$rows) {
            return new User();
        }

        return User::fromArray($rows[0]);
    }

    /**
     * Проверяет логин и пароль: есть ли такой пользователь и подходит ли пароль.
     */
    public static function userCheck(User $user): bool
    {
        $dbUser = self::userGet($user);

        if ($dbUser->id === 0) {
            return false;
        }

        return password_verify($user->password, $dbUser->password);
    }

    /**
     * Хеш пароля для хранения в БД.
     */
    public static function createHash(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    /**
     * Залогинен ли администратор (ключ admin в сессии).
     */
    public static function isAdmin(): bool
    {
        return session_status() === PHP_SESSION_ACTIVE && !empty($_SESSION['admin']);
    }

    /**
     * Войти: запомнить логин в сессии.
     */
    public static function logIn(User $user): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }

        $_SESSION['admin'] = $user->login;
    }

    /**
     * Выйти из системы.
     */
    public static function logOut(): void
    {
        unset($_SESSION['admin']);

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }

    /**
     * Случайный строковый номер заказа.
     */
    public static function generateOrderId(): string
    {
        return bin2hex(random_bytes(8));
    }
}
