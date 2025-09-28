<?php

declare(strict_types=1);

namespace Kamalo\BookStore\Domain\Factory;

use Kamalo\BookStore\Domain\Entity\Book;

/**
 * Интерфейс фабрики книг.
 * Отвечает за создание сущностей Book.
 */
interface BookFactoryInterface
{
    /**
     * Создать книгу из массива данных (например, после выборки из БД или Elasticsearch).
     *
     * @param array $data
     * @return Book
     */
    public function createFromArray(array $data): Book;
}
