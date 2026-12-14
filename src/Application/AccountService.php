<?php

declare(strict_types=1);

namespace App\Application;

use App\Domain\Account;
use App\Domain\AccountNotFound;
use App\Domain\AccountRepository;

/**
 * Use cases of the API. Knows nothing about HTTP.
 */
final class AccountService
{
    public function __construct(private readonly AccountRepository $accounts) {}

    public function reset(): void
    {
        $this->accounts->clear();
    }

    /** @throws AccountNotFound */
    public function balance(string $accountId): int
    {
        return $this->get($accountId)->balance();
    }

    /** Creates the destination account if it does not exist yet. */
    public function deposit(string $destinationId, int $amount): Account
    {
        $destination = $this->accounts->find($destinationId) ?? new Account($destinationId);
        $destination->deposit($amount);
        $this->accounts->save($destination);

        return $destination;
    }

    /** @throws AccountNotFound */
    public function withdraw(string $originId, int $amount): Account
    {
        $origin = $this->get($originId);
        $origin->withdraw($amount);
        $this->accounts->save($origin);

        return $origin;
    }

    /**
     * @return array{origin: Account, destination: Account}
     *
     * @throws AccountNotFound when the origin does not exist
     */
    public function transfer(string $originId, string $destinationId, int $amount): array
    {
        $origin = $this->get($originId);
        $destination = $this->accounts->find($destinationId) ?? new Account($destinationId);

        $origin->withdraw($amount);
        $destination->deposit($amount);
        $this->accounts->save($origin, $destination);

        return ['origin' => $origin, 'destination' => $destination];
    }

    private function get(string $id): Account
    {
        return $this->accounts->find($id) ?? throw AccountNotFound::withId($id);
    }
}
