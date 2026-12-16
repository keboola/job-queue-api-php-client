<?php

declare(strict_types=1);

namespace Keboola\JobQueueClient\DTO;

/**
 * The credential of the person who created the job (AuthZ 2.5, DMD-3524): for a bearer caller
 * the `callingCredential` block of Connection's tokens/verify response.
 */
readonly class Creator
{
    private function __construct(
        /** @var string "session"|"pat"|"token" */
        public string $kind,
        public string $id,
        public ?string $patName,
        public CreatorPerson $person,
    ) {
    }

    public static function fromResponseData(array $response): self
    {
        return new self(
            kind: $response['kind'],
            id: $response['id'],
            patName: $response['patName'] ?? null,
            person: CreatorPerson::fromResponseData($response['person']),
        );
    }
}
