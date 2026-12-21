<?php

declare(strict_types=1);

namespace Keboola\JobQueueClient\Tests\DTO;

use Keboola\JobQueueClient\DTO\Creator;
use PHPUnit\Framework\TestCase;

class CreatorTest extends TestCase
{
    public function testPersonCreator(): void
    {
        $creator = Creator::fromResponseData([
            'type' => 'pat',
            'id' => 'pat-1',
            'name' => 'john.doe@keboola.com',
            'adminId' => '124',
        ]);

        self::assertSame('pat', $creator->type);
        self::assertSame('pat-1', $creator->id);
        self::assertSame('john.doe@keboola.com', $creator->name);
        self::assertSame(124, $creator->adminId);
    }

    public function testTokenCreatorWithoutAdmin(): void
    {
        $creator = Creator::fromResponseData([
            'type' => 'token',
            'id' => '4321',
            'name' => 'My token',
            'adminId' => null,
        ]);

        self::assertSame('token', $creator->type);
        self::assertSame('4321', $creator->id);
        self::assertSame('My token', $creator->name);
        self::assertNull($creator->adminId);
    }
}
