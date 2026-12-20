<?php
/**
 * Корзина покупателя.
 *
 * Хранится в cookie с именем eshop в виде JSON-массива:
 *     {"order-id":"567fhgfhr6","2":1,"15":2}
 *
 * Ключ «order-id» — идентификатор заказа (строковый, генерируется при создании
 * корзины), остальные ключи — id товаров, значения — количество.
 */
declare(strict_types=1);

class Basket
{
    public const ORDER_ID_KEY = 'order-id';

    /** @var array<string|int, string|int>|null */
    private static ?array $items = null;

    /**
     * Вызывается из init.php после Eshop::init():
     * создаёт корзину, если cookie нет, иначе зачитывает её.
     */
    public static function init(): void
    {
        if (self::$items !== null) {
            return;
        }

        if (isset($_COOKIE[ES_COOKIE]) && $_COOKIE[ES_COOKIE] !== '') {
            self::read();
        } else {
            self::create();
        }
    }

    /**
     * Создаёт новую пустую корзину со случайным order-id.
     */
    public static function create(): void
    {
        self::$items = [self::ORDER_ID_KEY => self::generateOrderId()];
        self::save();
    }

    /**
     * Читает корзину из cookie в массив.
     */
    public static function read(): void
    {
        $raw  = (string)($_COOKIE[ES_COOKIE] ?? '');
        $data = json_decode(rawurldecode($raw), true);

        if (!is_array($data)) {
            $data = [];
        }

        $items = [
            self::ORDER_ID_KEY => isset($data[self::ORDER_ID_KEY]) && $data[self::ORDER_ID_KEY] !== ''
                ? (string)$data[self::ORDER_ID_KEY]
                : self::generateOrderId(),
        ];

        foreach ($data as $key => $value) {
            if ((string)$key === self::ORDER_ID_KEY) {
                continue;
            }
            $id  = (int)$key;
            $qty = (int)$value;
            if ($id > 0 && $qty > 0) {
                $items[$id] = $qty;
            }
        }

        self::$items = $items;
    }

    /**
     * Сохраняет корзину в cookie.
     */
    public static function save(): void
    {
        $value = rawurlencode((string)json_encode(self::$items, JSON_UNESCAPED_UNICODE));
        $_COOKIE[ES_COOKIE] = $value;

        if (PHP_SAPI === 'cli') {
            return; // в консольных скриптах cookie отправить некуда
        }

        setcookie(ES_COOKIE, $value, [
            'expires'  => time() + ES_COOKIE_LIFE,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    /**
     * Добавляет товар в корзину (или увеличивает его количество).
     */
    public static function add(int $id, int $quantity = 1): void
    {
        self::init();

        if ($id <= 0) {
            return;
        }

        $quantity = max(1, $quantity);
        self::$items[$id] = (int)(self::$items[$id] ?? 0) + $quantity;
        self::save();
    }

    /**
     * Удаляет товар из корзины.
     */
    public static function remove(int $id): void
    {
        self::init();
        unset(self::$items[$id]);
        self::save();
    }

    /**
     * Очищает корзину (после оформления заказа) и начинает новую.
     */
    public static function clear(): void
    {
        self::$items = [self::ORDER_ID_KEY => self::generateOrderId()];
        self::save();
    }

    /**
     * Текущее содержимое корзины.
     *
     * @return array<string|int, string|int>
     */
    public static function items(): array
    {
        self::init();
        return self::$items ?? [];
    }

    /**
     * Идентификатор текущего заказа.
     */
    public static function orderId(): string
    {
        $items = self::items();
        return (string)($items[self::ORDER_ID_KEY] ?? '');
    }

    /**
     * Случайный строковый идентификатор заказа: 16 шестнадцатеричных символов.
     */
    public static function generateOrderId(): string
    {
        return bin2hex(random_bytes(8));
    }
}
