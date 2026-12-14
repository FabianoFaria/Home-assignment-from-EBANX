<?php

declare(strict_types=1);

namespace Tests\Http;

use App\Application\AccountService;
use App\Http\Kernel;
use App\Http\Request;
use App\Infrastructure\InMemoryAccountRepository;
use PHPUnit\Framework\TestCase;

final class InvalidRequestTest extends TestCase
{
    private Kernel $kernel;

    protected function setUp(): void
    {
        $this->kernel = new Kernel(new AccountService(new InMemoryAccountRepository()));
    }

    public function test_unknown_route_returns_404(): void
    {
        $this->assertSame(404, $this->kernel->handle(new Request('GET', '/nope'))->status);
    }

    public function test_balance_without_account_id_returns_400(): void
    {
        $this->assertSame(400, $this->kernel->handle(new Request('GET', '/balance'))->status);
    }

    public function test_unknown_event_type_returns_400(): void
    {
        $response = $this->kernel->handle(new Request('POST', '/event', body: ['type' => 'refund']));

        $this->assertSame(400, $response->status);
    }

    public function test_event_without_valid_amount_returns_400(): void
    {
        $response = $this->kernel->handle(
            new Request('POST', '/event', body: ['type' => 'deposit', 'destination' => '100', 'amount' => '10']),
        );

        $this->assertSame(400, $response->status);
    }
}
