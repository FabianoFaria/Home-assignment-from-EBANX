<?php

declare(strict_types=1);

namespace App\Http\Controller;

use App\Application\AccountService;
use App\Http\Request;
use App\Http\Response;

final class ResetController
{
    public function __construct(private readonly AccountService $service) {}

    public function __invoke(Request $request): Response
    {
        $this->service->reset();

        return Response::text(200, 'OK');
    }
}
