<?php

declare(strict_types=1);

namespace Kamalo\BookStore\Presentation;

use Kamalo\BookStore\Application\Factory\BookFactory;
use Kamalo\BookStore\Application\UseCase\FindBook\FindBookUseCase;
use Kamalo\BookStore\Infrastructure\Repository\ElasticBookRepository;
use Kamalo\BookStore\Presentation\Command\FindBookCommand;
use Kamalo\BookStore\Presentation\Parser\ConsoleArgvInputParser;
use Kamalo\BookStore\Presentation\Renderer\ConsoleRenderer;
use Throwable;

class Application
{
    public function __invoke(array $argv): int
    {
        try {
            $useCase = new FindBookUseCase(
                new ElasticBookRepository(),
                new BookFactory()
            );

            $parser = new ConsoleArgvInputParser($argv);
            $renderer = new ConsoleRenderer();

            $command = new FindBookCommand($useCase, $parser, $renderer);
            $command($argv);
            return 0;
        } catch (Throwable $e) {
            echo "ERROR: " . $e->getMessage() . PHP_EOL;
            print_r($e->getTraceAsString());
            return 1;
        }
    }
}
