<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Domain\Account;
use App\Infrastructure\JsonFileAccountRepository;
use PHPUnit\Framework\TestCase;

final class JsonFileAccountRepositoryTest extends TestCase
{
    private string $path;

    protected function setUp(): void
    {
        $this->path = sys_get_temp_dir() . '/ipkiss-test-' . bin2hex(random_bytes(4)) . '.json';
    }

    protected function tearDown(): void
    {
        @unlink($this->path);
    }

    public function test_state_is_shared_between_instances(): void
    {
        (new JsonFileAccountRepository($this->path))->save(new Account('100', 10), new Account('300', 5));

        $other = new JsonFileAccountRepository($this->path);

        $this->assertSame('100', $other->find('100')?->id);
        $this->assertSame(10, $other->find('100')?->balance());
        $this->assertSame(5, $other->find('300')?->balance());
        $this->assertSame(null, $other->find('200'));
    }

    public function test_clear_removes_everything(): void
    {
        $repository = new JsonFileAccountRepository($this->path);
        $repository->save(new Account('100', 10));

        $repository->clear();

        $this->assertSame(null, $repository->find('100'));
    }
}
