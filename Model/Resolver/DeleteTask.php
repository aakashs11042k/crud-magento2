<?php
declare(strict_types=1);

namespace Colan\Task\Model\Resolver;

use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Colan\Task\Api\TaskRepositoryInterface;

class DeleteTask implements ResolverInterface
{
    public function __construct(private TaskRepositoryInterface $repo) {}

    public function resolve(Field $field, $context, ResolveInfo $info, array $value = null, array $args = null)
    {
        return $this->repo->deleteById((int)$args['id']);
    }
}
