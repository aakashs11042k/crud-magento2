<?php
declare(strict_types=1);

namespace Colan\Task\Model\ResourceModel\Task;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use Colan\Task\Model\Task as Task;
use Colan\Task\Model\ResourceModel\Task as TaskResource;

class Collection extends AbstractCollection
{
    protected function _construct()
    {
        $this->_init(Task::class, TaskResource::class);
    }
}
