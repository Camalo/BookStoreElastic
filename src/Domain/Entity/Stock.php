<?php

declare(strict_types=1);

namespace Kamalo\BookStore\Domain\Entity;

use JsonSerializable;

/**
 * Магазин, где доступна книга.
 * Содержит идентификатор и адрес.
 */
class Stock implements JsonSerializable
{
    /**
     * @param int $id Уникальный идентификатор склада
     * @param string $address Адрес склада
     */
    public function __construct(
        private int $id,
        private string $address
    ) {}

    /**
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * @return string
     */
    public function getAddress(): string
    {
        return $this->address;
    }

    public function jsonSerialize(): array
    {
        return [
            'shop' => $this->id,
            'stock' => $this->address,
        ];
    }
}
