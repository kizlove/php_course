<?php
/**
 * Заказ покупателя.
 *
 * $id      — строковый номер заказа (orders.order_id), он же ключ «order-id» в корзине;
 * $dbId    — технический первичный ключ orders.id (для отчётов);
 * $items   — позиции заказа: [['item_id' => int, 'quantity' => int], ...] или строки
 *            из spGetOrderedItems.
 */
declare(strict_types=1);

class Order
{
    public string $id = '';
    public ?int $dbId = null;
    public string $customer = '';
    public string $email = '';
    public string $phone = '';
    public string $address = '';
    public string $created = '';

    /** @var array<int, array<string, mixed>> */
    public array $items = [];

    public function __construct(
        string $customer = '',
        string $email = '',
        string $phone = '',
        string $address = ''
    ) {
        $this->customer = $customer;
        $this->email    = $email;
        $this->phone    = $phone;
        $this->address  = $address;
    }

    /**
     * Создать заказ из строки результата spGetOrders.
     */
    public static function fromArray(array $row): self
    {
        $order = new self();
        $order->dbId     = isset($row['id']) ? (int)$row['id'] : null;
        $order->id       = (string)($row['order_id'] ?? '');
        $order->customer = (string)($row['customer'] ?? '');
        $order->email    = (string)($row['email'] ?? '');
        $order->phone    = (string)($row['phone'] ?? '');
        $order->address  = (string)($row['address'] ?? '');
        $order->created  = (string)($row['created'] ?? '');

        return $order;
    }

    /**
     * Сумма заказа по загруженным позициям.
     */
    public function total(): float
    {
        $sum = 0.0;
        foreach ($this->items as $item) {
            $sum += (float)($item['price'] ?? 0) * (int)($item['quantity'] ?? 0);
        }
        return $sum;
    }
}
