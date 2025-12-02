<?php
declare(strict_types=1);

namespace Colan\Task\Controller\Adminhtml\Task;

use Magento\Backend\App\Action;
use Magento\Framework\App\Request\DataPersistorInterface;
use Colan\Task\Api\TaskRepositoryInterface;

class Save extends Action
{
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        private TaskRepositoryInterface $taskRepository,
        private DataPersistorInterface $dataPersistor
    ) {
        parent::__construct($context);
    }

    public function execute()
    {
        $data = $this->getRequest()->getPostValue() ?? [];
        if (!$data) {
            return $this->_redirect('*/*/index');
        }

        $id = (int)($data['task_id'] ?? $this->getRequest()->getParam('task_id'));
        try {
            $task = $id ? $this->taskRepository->getById($id) : $this->taskRepository->create();

            // Map fields explicitly
            $task->setTaskName((string)$data['task_name']);
            $task->setTaskEta($data['task_eta'] ?? null);

            $this->taskRepository->save($task);
            $this->messageManager->addSuccessMessage(__('Task saved.'));
            $this->dataPersistor->clear('colan_task_task');

            if ($this->getRequest()->getParam('back')) {
                return $this->_redirect('*/*/edit', ['task_id' => $task->getId()]);
            }
            return $this->_redirect('*/*/index');
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage(__('Error saving task: %1', $e->getMessage()));
            $this->dataPersistor->set('colan_task_task', $data);
            return $this->_redirect('*/*/edit', ['task_id' => $id]);
        }
    }

    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Colan_Task::task');
    }
}
