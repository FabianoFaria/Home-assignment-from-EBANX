<?php

declare(strict_types=1);

namespace App\Http\Controller;

use App\Application\AccountService;
use App\Domain\Account;
use App\Domain\AccountNotFound;
use App\Http\Request;
use App\Http\Response;
use InvalidArgumentException;

/**
 * Translates POST /event payloads into AccountService calls and back into HTTP.
 */
final class EventController
{
    public function __construct(private readonly AccountService $service) {}

    public function __invoke(Request $request): Response
    {
        $body = $request->body;

        try {
            $data = match ($body['type'] ?? null) {
                'deposit' => [
                    'destination' => $this->service->deposit($this->id($body, 'destination'), $this->amount($body)),
                ],
                'withdraw' => [
                    'origin' => $this->service->withdraw($this->id($body, 'origin'), $this->amount($body)),
                ],
                'transfer' => $this->service->transfer(
                    $this->id($body, 'origin'),
                    $this->id($body, 'destination'),
                    $this->amount($body),
                ),
                default => throw new InvalidArgumentException('Unknown event type'),
            };
        } catch (AccountNotFound) {
            return Response::text(404, 0);
        } catch (InvalidArgumentException $e) {
            return Response::text(400, $e->getMessage());
        }

        return Response::json(201, array_map($this->present(...), $data));
    }

    /** @return array{id: string, balance: int} */
    private function present(Account $account): array
    {
        return ['id' => $account->id, 'balance' => $account->balance()];
    }

    /** @param array<string, mixed> $body */
    private function id(array $body, string $field): string
    {
        $value = $body[$field] ?? null;

        if (! is_string($value) || $value === '') {
            throw new InvalidArgumentException("{$field} is required");
        }

        return $value;
    }

    /** @param array<string, mixed> $body */
    private function amount(array $body): int
    {
        $amount = $body['amount'] ?? null;

        if (! is_int($amount) || $amount <= 0) {
            throw new InvalidArgumentException('amount must be a positive integer');
        }

        return $amount;
    }
}
