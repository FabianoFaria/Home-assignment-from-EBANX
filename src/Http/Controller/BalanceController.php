<?php

declare(strict_types=1);

namespace App\Http\Controller;

use App\Application\AccountService;
use App\Domain\AccountNotFound;
use App\Http\Request;
use App\Http\Response;

final class BalanceController
{
    public function __construct(private readonly AccountService $service) {}

    public function __invoke(Request $request): Response
    {
        $accountId = $request->query['account_id'] ?? null;

        if (! is_string($accountId) || $accountId === '') {
            return Response::text(400, 'account_id is required');
        }

        try {
            return Response::text(200, $this->service->balance($accountId));
        } catch (AccountNotFound) {
            return Response::text(404, 0);
        }
    }
}
