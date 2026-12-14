<?php

declare(strict_types=1);

namespace App\Domain;

interface AccountRepository
{
    public function find(string $id): ?Account;

    public function save(Account ...$accounts): void;

    public function clear(): void;
}
