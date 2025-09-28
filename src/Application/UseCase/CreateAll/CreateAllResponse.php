<?php

declare(strict_types=1);

namespace Kamalo\BookStore\Application\UseCase\CreateAll;

class CreateAllResponse
{
    public function __construct(
        private readonly string $message
    ) {
    }
}