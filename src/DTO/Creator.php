<?php

declare(strict_types=1);

namespace Keboola\JobQueueClient\DTO;

/**
 * The credential a job was created with (AuthZ 2.5, DMD-3524): a `session` or a `pat` with the
 * person behind it, or a Storage `token` (token id, no person).
 */
readonly class Creator
{
    private function __construct(
        /** @var string "session"|"pat"|"token" */
        public string $kind,
        public string $id,
        public ?string $patName,
        public ?CreatorPerson $person,
    ) {
    }

    public static function fromResponseData(array $response): self
    {
        return new self(
            kind: $response['kind'],
            id: $response['id'],
            patName: $response['patName'] ?? null,
            person: isset($response['person']) && is_array($response['person'])
                ? CreatorPerson::fromResponseData($response['person'])
                : null,
        );
    }
}
