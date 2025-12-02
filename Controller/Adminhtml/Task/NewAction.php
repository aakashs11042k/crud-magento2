<?php
declare(strict_types=1);

namespace Colan\Task\Controller\Adminhtml\Task;

use Magento\Backend\App\Action;

class NewAction extends Action
{
    public function execute()
    {
        return $this->_forward('edit');
    }

    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Colan_Task::task');
    }
}
