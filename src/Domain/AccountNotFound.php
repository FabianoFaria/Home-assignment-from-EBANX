<?php

declare(strict_types=1);

namespace App\Domain;

use RuntimeException;

final class AccountNotFound extends RuntimeException
{
    public static function withId(string $id): self
    {
        return new self("Account {$id} not found.");
    }
}
