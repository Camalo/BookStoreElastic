<?php

declare(strict_types=1);

namespace Kamalo\BookStore\Infrastructure\Provider;

use Kamalo\BookStore\Application\Provider\BookDataProviderInterface;
use Kamalo\BookStore\Domain\Collection\StockCollection;
use Kamalo\BookStore\Domain\Entity\Book;
use Kamalo\BookStore\Domain\Entity\Stock;
use Kamalo\BookStore\Domain\ValueObject\Sku;
use RuntimeException;

/**
 * Провайдер книг, читающий данные из JSON-файла.
 */
class JsonBookDataProvider implements BookDataProviderInterface
{
    private const PATH = __DIR__ . './../../books.json';

    /**
     * Считывает JSON-файл построчно, парсит данные и создает объекты Book.
     *
     * @return Book[] Список книг, полученных из JSON-файла
     *
     * @throws RuntimeException Если файл не удается открыть
     */
    public function getAll(): array
    {
        $books = [];

        $handle = fopen(self::PATH, 'r');

        if (!$handle) {
            throw new RuntimeException("Не удается открыть файл: " . self::PATH);
        }

        while (($line = fgets($handle)) !== false) {
            $line = trim($line);

            if (empty($line)) {
                continue;
            }

            $data = json_decode($line, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                continue;
            }

            if (isset($data['create'])) {
                continue;
            }

            if (isset($data['title'])) {
                $stocks = new StockCollection();

                foreach ($data['stock'] as $stock) {
                    $stocks->add(new Stock(
                        $stock['stock'],
                        $stock['shop']
                    ));
                }

                $books[] = new Book(
                    new Sku($data['sku']),
                    $data['title'],
                    $data['category'],
                    $data['price'],
                    $stocks
                );
            }
        }

        fclose($handle);
        return $books;
    }
}
