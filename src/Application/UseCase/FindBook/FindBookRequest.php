<?php

declare(strict_types=1);

namespace Kamalo\BookStore\Application\UseCase\FindBook;

class FindBookRequest
{
    public function __construct(
        public readonly string $query,
        public readonly ?string $category,
        public readonly ?int $minPrice,
        public readonly ?int $maxPrice
    ) {
    }
}