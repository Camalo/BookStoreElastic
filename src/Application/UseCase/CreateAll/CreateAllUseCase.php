<?php

declare(strict_types=1);

namespace Kamalo\BookStore\Application\UseCase\CreateAll;

use Kamalo\BookStore\Application\Provider\BookDataProviderInterface;
use Kamalo\BookStore\Domain\Repository\BookRepositoryInterface;

/**
 * Сценарий загрузки всех книг в репозиторий.
 *
 * Использует провайдер данных для получения книг и сохраняет их в репозиторий.
 */
class CreateAllUseCase
{
    public function __construct(
        private BookRepositoryInterface $bookRepository,
        private BookDataProviderInterface $dataProvider
    ) {}

    /**
     * Выполняет сценарий:
     *  - создаёт индекс в хранилище
     *  - загружает книги из источника данных
     *  - сохраняет их в репозитории
     *
     * @return CreateAllResponse (message) Результат выполнения сценария
     */
    public function __invoke(): CreateAllResponse
    {
        $this->bookRepository->createIndex();

        $this->bookRepository->createAll($this->dataProvider->getAll());

        return new CreateAllResponse('Данные загружены');
    }
}
