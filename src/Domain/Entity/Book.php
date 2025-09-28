<?php

declare(strict_types=1);

namespace Kamalo\BookStore\Domain\Entity;

use JsonSerializable;
use Kamalo\BookStore\Domain\Collection\StockCollection;
use Kamalo\BookStore\Domain\ValueObject\Sku;

/**
 * Книга как доменная сущность.
 * Содержит SKU, название, категорию, цену и коллекцию складов.
 */
class Book implements JsonSerializable
{
    /**
     * @param Sku $sku Уникальный идентификатор книги (артикул)
     * @param string $title Название книги
     * @param string $category Категория книги
     * @param int $price Цена книги
     * @param StockCollection $stockCollection Коллекция складов, где есть книга
     * @param int $inStock Количество экземпляров в наличии (по умолчанию пересчитывается по StockCollection)
     */
    public function __construct(
        private Sku $sku,
        private string $title,
        private string $category,
        private int $price,
        private StockCollection $stockCollection,
        private int $inStock = 0
    ) {
        $this->inStock = $this->stockCollection->getCount();
    }

    /**
     * @return Sku
     */
    public function getSku(): Sku
    {
        return $this->sku;
    }

    /**
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * @return string
     */
    public function getCategory(): string
    {
        return $this->category;
    }

    /**
     * @return int
     */
    public function getPrice(): int
    {
        return $this->price;
    }

    /**
     * Получить количество доступных книг.
     *
     * @return int
     */
    public function getInStock(): int
    {
        return $this->inStock;
    }

    /**
     * @return StockCollection
     */
    public function getStocks(): StockCollection
    {
        return $this->stockCollection;
    }

    public function jsonSerialize(): array
    {
        return [
            'sku' => (string) $this->sku,
            'title' => $this->title,
            'category' => $this->category,
            'price' => $this->price,
            'inStock' => $this->inStock,
            'stocks' => $this->stockCollection->getAll()
        ];
    }
}
