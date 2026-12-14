<?php

declare(strict_types=1);

namespace App\Infrastructure;

use App\Domain\Account;
use App\Domain\AccountRepository;

/**
 * Keeps accounts in a JSON file ({"<id>": <balance>, ...}).
 *
 * Durability is not a requirement, but PHP is share-nothing: every request
 * runs in a fresh process, so the state must live somewhere between requests.
 * A scratch file is the simplest option with no extra extension or service.
 * Swap it for any other AccountRepository without touching the domain.
 */
final class JsonFileAccountRepository implements AccountRepository
{
    public function __construct(private readonly string $path) {}

    public function find(string $id): ?Account
    {
        $balances = $this->read();

        return array_key_exists($id, $balances) ? new Account($id, $balances[$id]) : null;
    }

    public function save(Account ...$accounts): void
    {
        $balances = $this->read();

        foreach ($accounts as $account) {
            $balances[$account->id] = $account->balance();
        }

        $this->write($balances);
    }

    public function clear(): void
    {
        $this->write([]);
    }

    /** @return array<string, int> */
    private function read(): array
    {
        if (! is_file($this->path)) {
            return [];
        }

        $data = json_decode((string) file_get_contents($this->path), true);

        // JSON turns numeric ids like "100" into int keys; restore them as strings.
        return is_array($data) ? array_combine(array_map('strval', array_keys($data)), $data) : [];
    }

    /** @param array<string, int> $balances */
    private function write(array $balances): void
    {
        if (! is_dir(dirname($this->path))) {
            mkdir(dirname($this->path), 0777, true);
        }

        file_put_contents($this->path, json_encode((object) $balances, JSON_THROW_ON_ERROR), LOCK_EX);
    }
}
