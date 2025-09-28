<?php

declare(strict_types=1);

namespace Kamalo\BookStore\Domain\Collection;

use JsonSerializable;
use Kamalo\BookStore\Domain\Entity\Stock;

/**
 * Коллекция магазинов, где доступна книга.
 * Реализует интерфейс JsonSerializable для сериализации в JSON.
 */
class StockCollection implements JsonSerializable
{
    /**
     * @var Stock[] Массив складов, ключ — идентификатор склада
     */
    private array $stocks;

    /**
     * Добавить склад в коллекцию.
     *
     * @param Stock $stock
     */
    public function add(Stock $stock): void
    {
        $this->stocks[$stock->getId()] = $stock;
    }

    /**
     * Получить магазин по его идентификатору.
     *
     * @param int $stockId
     * 
     * @return Stock|null
     */
    public function get(int $stockId): ?Stock
    {
        if (!isset($this->stocks[$stockId])) {
            return null;
        }
        return $this->stocks[$stockId];
    }

    /**
     * Получить все склады.
     *
     * @return Stock[]
     */
    public function getAll(): array
    {
        return $this->stocks;
    }

    /**
     * Получить количество складов в коллекции.
     *
     * @return int
     */
    public function getCount(): int
    {
        return count($this->stocks);
    }

    /**
     * Получить список адресов всех складов.
     *
     * @return string[]
     */
    public function getAddresses(): array
    {
        return array_map(
            fn(Stock $stock) => $stock->getAddress(),
            $this->stocks
        );
    }

    /**
     * Получить список адресов всех складов в виде строки.
     *
     * @param string $separator Разделитель адресов
     * 
     * @return string
     */
    public function getAddressesAsString(string $separator = ", "): string
    {
        return implode($separator, $this->getAddresses());
    }

    public function jsonSerialize(): array
    {
        return $this->stocks;
    }
}
