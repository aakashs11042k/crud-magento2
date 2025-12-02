<?php
declare(strict_types=1);

namespace Colan\Task\Api\Data;

interface TaskInterface
{
    public const TASK_ID   = 'task_id';
    public const TASK_NAME = 'task_name';
    public const TASK_ETA  = 'task_eta';

    public function getId(): ?int;

    public function getTaskName(): ?string;
    public function setTaskName(string $name): self;

    public function getTaskEta(): ?string; // Y-m-d H:i:s
    public function setTaskEta(?string $eta): self;
}
