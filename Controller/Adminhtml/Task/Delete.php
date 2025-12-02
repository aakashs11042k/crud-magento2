<?php
declare(strict_types=1);

namespace Colan\Task\Controller\Adminhtml\Task;

use Magento\Backend\App\Action;
use Colan\Task\Api\TaskRepositoryInterface;

class Delete extends Action
{
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        private TaskRepositoryInterface $taskRepository
    ) {
        parent::__construct($context);
    }

    public function execute()
    {
        $id = (int)$this->getRequest()->getParam('task_id');
        if (!$id) {
            $this->messageManager->addErrorMessage(__('No task ID provided.'));
            return $this->_redirect('*/*/index');
        }
        try {
            $this->taskRepository->deleteById($id);
            $this->messageManager->addSuccessMessage(__('Task deleted.'));
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage(__('Error deleting task: %1', $e->getMessage()));
        }
        return $this->_redirect('*/*/index');
    }

    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Colan_Task::task');
    }
}
