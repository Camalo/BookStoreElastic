<?php

declare(strict_types=1);

namespace Kamalo\BookStore\Presentation\Command;

use Kamalo\BookStore\Application\UseCase\FindBook\FindBookRequest;
use Kamalo\BookStore\Application\UseCase\FindBook\FindBookUseCase;
use Kamalo\BookStore\Presentation\Parser\ConsoleArgvInputParser;
use Kamalo\BookStore\Presentation\Renderer\ConsoleRenderer;

/**
 * Команда поиска книг.
 *
 * Отвечает за запуск сценария поиска (FindBookUseCase)
 * с параметрами, полученными из пользовательского ввода,
 * и передачу результата на рендеринг.
 */
class FindBookCommand
{
    public function __construct(
        private FindBookUseCase $useCase,
        private ConsoleArgvInputParser $parser,
        private ConsoleRenderer $renderer
    ) {}

    /**
     * Выполнить команду.
     * 
     * @return exit code (0 success, >0 error).
     */
    public function __invoke(array $argv): int
    {
        try {
            $filters = $this->parser->parse($argv);

            $query = trim((string)($filters['query'] ?? ''));
            if ($query === '') {
                
                echo "Query is required. Use --query=\"...\" or run without args for interactive input.\n";
                return 2;
            }

            $category = $filters['category'] ?? null;
            $minPrice = isset($filters['minPrice']) ? (int)$filters['minPrice'] : null;
            $maxPrice = isset($filters['maxPrice']) ? (int)$filters['maxPrice'] : null;
          
            $request = new FindBookRequest(
                query: $query,
                category: $category,
                minPrice: $minPrice,
                maxPrice: $maxPrice
            );

            $response = ($this->useCase)($request);

            $this->renderer->render($response->books);

            return 0;
        } catch (\InvalidArgumentException $e) {
            
            fwrite(STDERR, "Invalid input: " . $e->getMessage() . PHP_EOL);
            return 3;
        } catch (\Throwable $e) {
            
            fwrite(STDERR, "Error: " . $e->getMessage() . PHP_EOL);
            fwrite(STDERR, "Error: " . $e->getTraceAsString() . PHP_EOL);
            return 1;
        }
    }
}
