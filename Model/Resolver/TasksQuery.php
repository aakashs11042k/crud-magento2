<?php
declare(strict_types=1);

namespace Colan\Task\Model\Resolver;

use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Colan\Task\Api\TaskRepositoryInterface;

class TasksQuery implements ResolverInterface
{
    public function __construct(
        private TaskRepositoryInterface $repo,
        private SearchCriteriaBuilder $criteriaBuilder
    ) {}

    public function resolve(Field $field, $context, ResolveInfo $info, array $value = null, array $args = null)
    {
        $this->criteriaBuilder->setCurrentPage((int)($args['currentPage'] ?? 1));
        $this->criteriaBuilder->setPageSize((int)($args['pageSize'] ?? 20));
        $result = $this->repo->getList($this->criteriaBuilder->create());

        $items = [];
        foreach ($result->getItems() as $task) {
            $items[] = [
                'task_id' => (int)$task->getId(),
                'task_name' => $task->getTaskName(),
                'task_eta' => $task->getTaskEta(),
            ];
        }

        return [
            'items' => $items,
            'total_count' => $result->getTotalCount(),
        ];
    }
}
