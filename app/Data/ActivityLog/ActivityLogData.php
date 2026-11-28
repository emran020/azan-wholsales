<?php

declare(strict_types=1);

namespace App\Data\ActivityLog;

final readonly class ActivityLogData
{
    public function __construct(
        public string $logName,
        public string $event,
        public string $description,
        public ?string $subjectType = null,
        public int|string|null $subjectId = null,
        public ?string $causerType = null,
        public int|string|null $causerId = null,
        public array $properties = [],
        public ?string $batchUuid = null,
    ) {}

    public function toRecordArray(): array
    {
        return [
            'log_name'     => $this->logName,
            'event'        => $this->event,
            'description'  => $this->description,
            'subject_type' => $this->subjectType,
            'subject_id'   => $this->subjectId,
            'causer_type'  => $this->causerType,
            'causer_id'    => $this->causerId,
            'properties'   => $this->properties,
            'batch_uuid'   => $this->batchUuid,
        ];
    }
}
