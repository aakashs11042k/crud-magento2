<?php
declare(strict_types=1);

namespace Colan\Task\Model\Resolver;

use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Colan\Task\Api\TaskRepositoryInterface;

class UpdateTask implements ResolverInterface
{
    public function __construct(private TaskRepositoryInterface $repo) {}

    public function resolve(Field $field, $context, ResolveInfo $info, array $value = null, array $args = null)
    {
        $task = $this->repo->getById((int)$args['id']);
        $input = $args['input'] ?? [];
        if (isset($input['task_name'])) $task->setTaskName((string)$input['task_name']);
        if (array_key_exists('task_eta', $input)) $task->setTaskEta($input['task_eta']);

        $saved = $this->repo->save($task);
        return ['item' => [
            'task_id' => (int)$saved->getId(),
            'task_name' => $saved->getTaskName(),
            'task_eta' => $saved->getTaskEta(),
        ]];
    }
}
