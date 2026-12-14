<?php

declare(strict_types=1);

namespace App\Http;

use App\Application\AccountService;
use App\Http\Controller\BalanceController;
use App\Http\Controller\EventController;
use App\Http\Controller\ResetController;

/**
 * Wires the routes of the API. The only place that knows every endpoint.
 */
final class Kernel
{
    private readonly Router $router;

    public function __construct(AccountService $service)
    {
        $this->router = (new Router())
            ->add('POST', '/reset', new ResetController($service))
            ->add('GET', '/balance', new BalanceController($service))
            ->add('POST', '/event', new EventController($service));
    }

    public function handle(Request $request): Response
    {
        return $this->router->dispatch($request);
    }
}
