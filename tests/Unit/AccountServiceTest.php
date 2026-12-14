<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Application\AccountService;
use App\Domain\AccountNotFound;
use App\Infrastructure\InMemoryAccountRepository;
use PHPUnit\Framework\TestCase;

final class AccountServiceTest extends TestCase
{
    private AccountService $service;

    protected function setUp(): void
    {
        $this->service = new AccountService(new InMemoryAccountRepository());
    }

    public function test_balance_of_unknown_account_throws(): void
    {
        $this->expectException(AccountNotFound::class);

        $this->service->balance('1234');
    }

    public function test_deposit_creates_account_with_initial_balance(): void
    {
        $account = $this->service->deposit('100', 10);

        $this->assertSame('100', $account->id);
        $this->assertSame(10, $account->balance());
        $this->assertSame(10, $this->service->balance('100'));
    }

    public function test_deposit_adds_to_existing_account(): void
    {
        $this->service->deposit('100', 10);

        $this->assertSame(20, $this->service->deposit('100', 10)->balance());
    }

    public function test_withdraw_from_unknown_account_throws(): void
    {
        $this->expectException(AccountNotFound::class);

        $this->service->withdraw('200', 10);
    }

    public function test_withdraw_from_existing_account(): void
    {
        $this->service->deposit('100', 20);

        $this->assertSame(15, $this->service->withdraw('100', 5)->balance());
    }

    public function test_transfer_moves_money_and_creates_destination(): void
    {
        $this->service->deposit('100', 15);

        $result = $this->service->transfer('100', '300', 15);

        $this->assertSame(0, $result['origin']->balance());
        $this->assertSame('300', $result['destination']->id);
        $this->assertSame(15, $result['destination']->balance());
        $this->assertSame(15, $this->service->balance('300'));
    }

    public function test_transfer_from_unknown_account_throws_and_creates_nothing(): void
    {
        try {
            $this->service->transfer('200', '300', 15);
            $this->fail('Expected AccountNotFound');
        } catch (AccountNotFound) {
        }

        $this->expectException(AccountNotFound::class);
        $this->service->balance('300');
    }

    public function test_reset_removes_all_accounts(): void
    {
        $this->service->deposit('100', 10);

        $this->service->reset();

        $this->expectException(AccountNotFound::class);
        $this->service->balance('100');
    }
}
