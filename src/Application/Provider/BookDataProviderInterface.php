<?php

declare(strict_types=1);

namespace Kamalo\BookStore\Application\Provider;

/**
 * Источник данных для книг.
 * 
 * Абстракция для различных поставщиков данных (JSON, БД, API и т.д.).
 */
interface BookDataProviderInterface
{

    /**
     * Получить все книги из источника данных.
     *
     * @return Book[] Список книг
     */
    public function getAll(): array;
}
