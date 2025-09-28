<?php

declare(strict_types=1);

namespace Kamalo\BookStore\Domain\Repository;

/**
 * Интерфейс репозитория книг.
 * Определяет контракты для работы с источником данных (например, Elasticsearch).
 */
interface BookRepositoryInterface
{
    /**
     * Создать индекс для хранения книг.
     *
     * @return void
     */
    public function createIndex(): void;

    /**
     * Найти книги по фильтрам.
     *
     * Поддерживаемые ключи фильтров:
     * - query (string) обязательный
     * - category (string|null)
     * - minPrice (int|null)
     * - maxPrice (int|null)
     *
     * @param array $filters
     * @return Book[] Массив сущностей Book
     */
    public function findByParams(array $filters): array;

    /**
     * Сохранить массив книг в хранилище.
     *
     * @param Book[] $books
     * @return void
     */
    public function createAll($books): void;
}
