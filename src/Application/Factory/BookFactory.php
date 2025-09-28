<?php

declare(strict_types=1);

namespace Kamalo\BookStore\Application\Factory;

use Kamalo\BookStore\Domain\Collection\StockCollection;
use Kamalo\BookStore\Domain\Entity\Book;
use Kamalo\BookStore\Domain\Entity\Stock;
use Kamalo\BookStore\Domain\Factory\BookFactoryInterface;
use Kamalo\BookStore\Domain\ValueObject\Sku;

/**
 * Фабрика для создания сущностей Book.
 */
class BookFactory implements BookFactoryInterface
{
    /**
     * Создать книгу из массива данных (после выборки из Elasticsearch).
     *
     * @param array{
     *     sku: string,
     *     title: string,
     *     category: string,
     *     price: int,
     *     stocks: array<int, array{
     *         shop: int,
     *         stock: string
     *     }>
     * } $data Данные для создания книги
     * 
     * @return Book
     */
    public function createFromArray(array $data): Book
    {
        $stockCollection = new StockCollection();

        foreach ($data['stocks'] as $stock) {
            $stockCollection->add(new Stock(
                (int)$stock['shop'],
                (string)$stock['stock']
            ));
        }

        return new Book(
            new Sku((string)$data['sku']),
            $data['title'],
            $data['category'],
            (int)$data['price'],
            $stockCollection
        );
    }
}
