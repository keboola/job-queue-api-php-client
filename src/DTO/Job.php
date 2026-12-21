<?php

declare(strict_types=1);

namespace Keboola\JobQueueClient\DTO;

use DateTimeImmutable;
use Keboola\ApiClientBase\ResponseModelInterface;
use Keboola\JobQueueClient\JobStatuses;

final readonly class Job implements ResponseModelInterface
{
    private function __construct(
        public string $id,
        public string $runId,
        public string $parentRunId,
        public Project $project,
        public Token $token,
        /** The credential the job was created with; null for jobs created before the field existed. */
        public ?Creator $creator,
        /** @var string JobStatuses::* */
        public string $status,
        /** @var string "processing"|"terminating" */
        public string $desiredStatus,
        /** @var string "run"|"forceRun"|"debug"  */
        public string $mode,
        public string $component,
        public ?string $config,
        public ?array $configData,
        public ?array $configRowIds,
        public ?string $tag,
        public DateTimeImmutable $createdTime,
        public ?DateTimeImmutable $startTime,
        public ?DateTimeImmutable $endTime,
        public ?int $durationSeconds,
        public ?array $result,
        public ?array $usageData,
        public bool $isFinished,
        /** Whether a finished job delivered; `null` until finished, or from an older API. */
        public ?bool $isSuccess,
        public string $url,
        public ?string $branchId,
        public ?string $variableValuesId,
        public ?VariableValuesData $variableValuesData,
        public ?Backend $backend,
        public ?string $executor,
        public ?array $metrics,
        public ?Behavior $behavior,
        public ?string $parallelism,
        /** @var string "standard"|"container"|"phaseContainer"|"orchestrationContainer" */
        public string $type,
        public ?string $orchestrationJobId,
        public ?string $orchestrationTaskId,
        /** @deprecated Use $onlyFlowTaskIds */
        public ?array $onlyOrchestrationTaskIds,
        public ?array $onlyFlowTaskIds,
        public ?string $previousJobId,
        /** Timezone the job was triggered in (e.g. the schedule's cron timezone), null when not provided. */
        public ?string $runtimeTimezone,
    ) {
    }

    public static function fromResponseData(array $data): static
    {
        return new self(
            id: $data['id'],
            runId: $data['runId'],
            parentRunId: $data['parentRunId'],
            project: Project::fromResponseData($data['project']),
            token: Token::fromResponseData($data['token']),
            creator: isset($data['creator']) && is_array($data['creator'])
                ? Creator::fromResponseData($data['creator'])
                : null,
            status: $data['status'],
            desiredStatus: $data['desiredStatus'],
            mode: $data['mode'],
            component: $data['component'],
            config: $data['config'],
            configData: $data['configData'],
            configRowIds: $data['configRowIds'],
            tag: $data['tag'],
            createdTime: new DateTimeImmutable($data['createdTime']),
            startTime: is_string($data['startTime']) ? new DateTimeImmutable($data['startTime']) : null,
            endTime: is_string($data['endTime']) ? new DateTimeImmutable($data['endTime']) : null,
            durationSeconds: $data['durationSeconds'],
            result: $data['result'],
            usageData: $data['usageData'],
            isFinished: $data['isFinished'],
            isSuccess: $data['isSuccess'] ?? null,
            url: $data['url'],
            branchId: $data['branchId'],
            variableValuesId: $data['variableValuesId'],
            variableValuesData: VariableValuesData::fromResponseData($data['variableValuesData']),
            backend: Backend::fromResponseData($data['backend']),
            executor: $data['executor'],
            metrics: $data['metrics'],
            behavior: Behavior::fromResponseData($data['behavior']),
            parallelism: $data['parallelism'],
            type: $data['type'],
            orchestrationJobId: $data['orchestrationJobId'],
            orchestrationTaskId: $data['orchestrationTaskId'],
            onlyOrchestrationTaskIds: $data['onlyOrchestrationTaskIds'],
            onlyFlowTaskIds: $data['onlyFlowTaskIds'] ?? $data['onlyOrchestrationTaskIds'],
            previousJobId: $data['previousJobId'],
            runtimeTimezone: $data['runtimeTimezone'] ?? null,
        );
    }

    /** Strictly `success`; unlike `$isSuccess`, `false` for `warning`. */
    public function isSuccess(): bool
    {
        return $this->status === JobStatuses::SUCCESS->value;
    }

    /** Strictly `error`; `$isSuccess === false` also covers `cancelled` and `terminated`. */
    public function isError(): bool
    {
        return $this->status === JobStatuses::ERROR->value;
    }
}
