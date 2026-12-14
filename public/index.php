<?php

declare(strict_types=1);

use App\Application\AccountService;
use App\Http\Kernel;
use App\Http\Request;
use App\Infrastructure\JsonFileAccountRepository;

require __DIR__ . '/../vendor/autoload.php';

$storage = getenv('IPKISS_STORAGE') ?: __DIR__ . '/../var/accounts.json';

$kernel = new Kernel(new AccountService(new JsonFileAccountRepository($storage)));

$kernel->handle(Request::fromGlobals())->send();
