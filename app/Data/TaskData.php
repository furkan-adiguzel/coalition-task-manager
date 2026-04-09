<?php

namespace App\Data;

final readonly class TaskData
{
    public function __construct(
        public int $projectId,
        public string $name
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            projectId: (int) $data['project_id'],
            name: trim($data['name'])
        );
    }
}
