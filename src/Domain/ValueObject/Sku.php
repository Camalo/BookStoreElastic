<?php

declare(strict_types=1);

namespace Kamalo\BookStore\Domain\ValueObject;

use InvalidArgumentException;

/**
 * Value Object для уникального идентификатора книги (артикул, SKU).
 * Формат: три цифры, дефис, три цифры (например, "123-456").
 */
class Sku
{
    /**
     * @var string Значение SKU
     */
    private string $value;

    /**
     * @param string $value SKU в формате "123-456"
     * @throws InvalidArgumentException Если значение не соответствует формату
     */
    public function __construct(
        string $value
    ) {
        $this->validate($value);
        $this->value = $value;
    }

    /**
     * Получить значение SKU.
     *
     * @return string
     */
    public function getValue(): string
    {
        return $this->value;
    }

    /**
     * Приведение объекта к строке.
     *
     * @return string
     */
    public function __toString(): string
    {
        return $this->value;
    }

    /**
     * Валидация формата SKU.
     *
     * @param string $value
     * @throws InvalidArgumentException
     */
    private function validate(string $value)
    {
        if (!preg_match('/^\d{3}-\d{3}$/', $value)) {
            throw new InvalidArgumentException("Sku $value не соответстует формату");
        }
    }
}
