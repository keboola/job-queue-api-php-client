<?php

declare(strict_types=1);

namespace Keboola\JobQueueClient\Tests\DTO;

use Keboola\JobQueueClient\DTO\Creator;
use PHPUnit\Framework\TestCase;

class CreatorTest extends TestCase
{
    public function testCreatorWithPerson(): void
    {
        $creator = Creator::fromResponseData([
            'kind' => 'pat',
            'id' => 'pat-1',
            'patName' => 'ci-deploy',
            'person' => ['id' => '124', 'name' => 'John Doe', 'email' => 'john.doe@keboola.com'],
        ]);

        self::assertSame('pat', $creator->kind);
        self::assertSame('ci-deploy', $creator->patName);
        self::assertNotNull($creator->person);
        self::assertSame(124, $creator->person->id);
        self::assertSame('john.doe@keboola.com', $creator->person->email);
    }

    public function testStorageTokenCreatorHasNoPerson(): void
    {
        $creator = Creator::fromResponseData(['kind' => 'token', 'id' => '4321', 'patName' => null]);

        self::assertSame('token', $creator->kind);
        self::assertSame('4321', $creator->id);
        self::assertNull($creator->person);

        self::assertNull(Creator::fromResponseData(['kind' => 'token', 'id' => '4321', 'person' => null])->person);
    }
}
