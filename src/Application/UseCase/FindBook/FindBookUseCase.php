<?php

declare(strict_types=1);

namespace Kamalo\BookStore\Application\UseCase\FindBook;

use Kamalo\BookStore\Domain\Factory\BookFactoryInterface;
use Kamalo\BookStore\Domain\Repository\BookRepositoryInterface;

/**
 * Сценарий поиска книг по параметрам.
 *
 * Обращается к репозиторию, передаёт параметры поиска
 * и преобразует результат в доменные объекты Book.
 */
class FindBookUseCase
{
    public function __construct(
        private BookRepositoryInterface $bookRepository,
        private BookFactoryInterface $bookFactory
    ) {}

    /**
     * Выполняет поиск книг по переданным параметрам.
     *
     * @param FindBookRequest $request Запрос с параметрами поиска
     *
     * @return FindBookResponse Результат поиска (список найденных книг)
     */
    public function __invoke(FindBookRequest $request): FindBookResponse
    {
        $queryResult = $this->bookRepository->findByParams([
            'query' => $request->query,
            'category' => $request->category,
            'minPrice' => $request->minPrice,
            'maxPrice' => $request->maxPrice,
            'inStock' => true
        ]);

        $books = [];

        if ($queryResult['hits']['total']['value'] > 0) {
            foreach ($queryResult['hits']['hits'] as $item) {
                $books[] = $this->bookFactory->createFromArray($item['_source']);
            }
        }

        return new FindBookResponse(
            $books
        );
    }
}
