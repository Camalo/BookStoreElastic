<?php

declare(strict_types=1);

namespace Kamalo\BookStore;

use Kamalo\BookStore\Presentation\Application;

require  __DIR__ . '/../vendor/autoload.php';

$app = new Application();

$exitCode = $app($argv);

exit($exitCode);

