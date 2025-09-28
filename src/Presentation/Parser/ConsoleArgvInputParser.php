<?php

declare(strict_types=1);

namespace Kamalo\BookStore\Presentation\Parser;

use InvalidArgumentException;

/**
 * Парсер аргументов командной строки.
 *
 * Преобразует массив argv в удобный ассоциативный массив параметров
 * для использования в сценариях приложения.
 *
 * Обязательный параметр: query
 * Дополнительные: category, minPrice, maxPrice
 */
class ConsoleArgvInputParser
{
    private array $argv;
    public function __construct(array $argv)
    {
        $this->argv = $argv;
    }

    /**
     * Разбирает аргументы командной строки в параметры поиска книг.
     *
     * Поддерживаемые аргументы:
     *   --query=STRING      Поисковая строка для поиска по названию (обязательный параметр)
     *   --category=STRING   Фильтр по категории (опционально)
     *   --minPrice=INT      Минимальная цена книги (опционально)
     *   --maxPrice=INT      Максимальная цена книги (опционально)
     *
     * Если обязательный аргумент (--query) не указан, рекомендуется выбросить исключение
     * или обработать ошибку на уровне вызывающего кода.
     *
     * @return array{
     *     query: string,
     *     category: string|null,
     *     minPrice: int|null,
     *     maxPrice: int|null
     * }
     * 
     * @throws InvalidArgumentException
     */
    public function parse(): array
    {
        $result = [
            'query' => null,
            'category' => null,
            'minPrice' => null,
            'maxPrice' => null
        ];

        foreach ($this->argv as $arg) {
            if (strpos($arg, '--query=') === 0) {
                $result['query'] = substr($arg, strlen('--query='));
            } elseif (strpos($arg, '--category=') === 0) {
                $result['category'] = substr($arg, strlen('--category='));
            } elseif (strpos($arg, '--minPrice=') === 0) {
                $result['minPrice'] = (int) substr($arg, strlen('--minPrice='));
            } elseif (strpos($arg, '--maxPrice=') === 0) {
                $result['maxPrice'] = (int) substr($arg, strlen('--maxPrice='));
            }
        }

        if ($result['query'] === null || $result['query'] === '') {
            throw new InvalidArgumentException("Необходимо указать обязательный параметр --query");
        }

        return $result;
    }
}
