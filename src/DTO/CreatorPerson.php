<?php

declare(strict_types=1);

namespace Keboola\JobQueueClient\DTO;

readonly class CreatorPerson
{
    private function __construct(
        public int $id,
        public string $name,
        public string $email,
    ) {
    }

    public static function fromResponseData(array $response): self
    {
        return new self(
            id: (int) $response['id'],
            name: $response['name'],
            email: $response['email'],
        );
    }
}
