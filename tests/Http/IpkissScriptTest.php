<?php

declare(strict_types=1);

namespace Tests\Http;

use App\Application\AccountService;
use App\Http\Kernel;
use App\Http\Request;
use App\Infrastructure\InMemoryAccountRepository;
use PHPUnit\Framework\TestCase;

/**
 * Replays the official script from https://ipkiss.ebanx.ninja through the HTTP kernel,
 * step by step and in order (each step depends on the previous state).
 */
final class IpkissScriptTest extends TestCase
{
    public function test_official_script(): void
    {
        $kernel = new Kernel(new AccountService(new InMemoryAccountRepository()));

        $steps = [
            // Reset state before starting tests
            ['POST', '/reset', [], [], 200, 'OK'],
            // Get balance for non-existing account
            ['GET', '/balance', ['account_id' => '1234'], [], 404, '0'],
            // Create account with initial balance
            ['POST', '/event', [], ['type' => 'deposit', 'destination' => '100', 'amount' => 10],
                201, '{"destination":{"id":"100","balance":10}}'],
            // Deposit into existing account
            ['POST', '/event', [], ['type' => 'deposit', 'destination' => '100', 'amount' => 10],
                201, '{"destination":{"id":"100","balance":20}}'],
            // Get balance for existing account
            ['GET', '/balance', ['account_id' => '100'], [], 200, '20'],
            // Withdraw from non-existing account
            ['POST', '/event', [], ['type' => 'withdraw', 'origin' => '200', 'amount' => 10], 404, '0'],
            // Withdraw from existing account
            ['POST', '/event', [], ['type' => 'withdraw', 'origin' => '100', 'amount' => 5],
                201, '{"origin":{"id":"100","balance":15}}'],
            // Transfer from existing account
            ['POST', '/event', [], ['type' => 'transfer', 'origin' => '100', 'amount' => 15, 'destination' => '300'],
                201, '{"origin":{"id":"100","balance":0},"destination":{"id":"300","balance":15}}'],
            // Transfer from non-existing account
            ['POST', '/event', [], ['type' => 'transfer', 'origin' => '200', 'amount' => 15, 'destination' => '300'],
                404, '0'],
        ];

        foreach ($steps as $i => [$method, $path, $query, $body, $status, $expected]) {
            $response = $kernel->handle(new Request($method, $path, $query, $body));

            $this->assertSame($status, $response->status, "step {$i}: status");
            $this->assertSame($expected, $response->body, "step {$i}: body");
        }
    }
}
