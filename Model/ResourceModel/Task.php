<?php
declare(strict_types=1);

namespace Colan\Task\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Task extends AbstractDb
{
    protected function _construct()
    {
        $this->_init('task_manage', 'task_id');
    }
}
