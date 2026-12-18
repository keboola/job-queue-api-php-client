<?php

declare(strict_types=1);

namespace Keboola\JobQueueClient\DTO;

/**
 * The actor that created a job (AuthZ 2.5, DMD-3524), in the shape of the Connection actor: a `session`
 * or `pat` (named by the person's e-mail, `adminId` is the person) or a Storage `token` (named by its
 * description, `adminId` is set for a master token).
 */
readonly class Creator
{
    private function __construct(
        /** @var string "session"|"pat"|"token" */
        public string $type,
        public string $id,
        public string $name,
        public ?int $adminId,
    ) {
    }

    public static function fromResponseData(array $response): self
    {
        return new self(
            type: $response['type'],
            id: $response['id'],
            name: $response['name'],
            adminId: isset($response['adminId']) ? (int) $response['adminId'] : null,
        );
    }
}
