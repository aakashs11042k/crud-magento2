<?php
declare(strict_types=1);

namespace Colan\Task\Api;

use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Api\SearchResultsInterface;
use Colan\Task\Api\Data\TaskInterface;

interface TaskRepositoryInterface
{
    public function create(): TaskInterface;
    public function getById(int $id): TaskInterface;
    public function save(TaskInterface $task): TaskInterface;
    public function delete(TaskInterface $task): bool;
    public function deleteById(int $id): bool;
    public function getList(SearchCriteriaInterface $criteria): SearchResultsInterface;
}
