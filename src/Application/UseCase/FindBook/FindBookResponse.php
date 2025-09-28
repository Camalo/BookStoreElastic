<?php

declare(strict_types=1);

namespace Kamalo\BookStore\Application\UseCase\FindBook;

class FindBookResponse
{
    public function __construct(
        public readonly array $books
    ) {}
}
