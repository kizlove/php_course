<?php
/**
 * Книга (товар каталога).
 */
declare(strict_types=1);

class Book
{
    public int $id = 0;
    public string $title = '';
    public string $author = '';
    public float $price = 0.0;
    public int $pubyear = 0;

    /** Количество — заполняется только для товаров корзины */
    public int $quantity = 1;

    public function __construct(
        string $title = '',
        string $author = '',
        float $price = 0.0,
        int $pubyear = 0
    ) {
        $this->title   = $title;
        $this->author  = $author;
        $this->price   = $price;
        $this->pubyear = $pubyear;
    }

    /**
     * Создать книгу из строки результата хранимой процедуры.
     */
    public static function fromArray(array $row): self
    {
        $book = new self();
        $book->id      = (int)($row['id'] ?? 0);
        $book->title   = (string)($row['title'] ?? '');
        $book->author  = (string)($row['author'] ?? '');
        $book->price   = (float)($row['price'] ?? 0);
        $book->pubyear = (int)($row['pubyear'] ?? 0);

        return $book;
    }

    public function __toString(): string
    {
        return $this->title;
    }
}
