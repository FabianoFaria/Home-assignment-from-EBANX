<?php

declare(strict_types=1);

namespace App\Infrastructure;

use App\Domain\Account;
use App\Domain\AccountRepository;

final class InMemoryAccountRepository implements AccountRepository
{
    /** @var array<string, Account> */
    private array $accounts = [];

    public function find(string $id): ?Account
    {
        return $this->accounts[$id] ?? null;
    }

    public function save(Account ...$accounts): void
    {
        foreach ($accounts as $account) {
            $this->accounts[$account->id] = $account;
        }
    }

    public function clear(): void
    {
        $this->accounts = [];
    }
}
