<?php
declare(strict_types=1);

namespace Colan\Task\Controller\Adminhtml\Task;

use Magento\Backend\App\Action;
use Magento\Framework\View\Result\PageFactory;

class Index extends Action
{
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        private PageFactory $resultPageFactory
    ) {
        parent::__construct($context);
    }

    public function execute()
    {
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('Colan_Task::task');
        $resultPage->getConfig()->getTitle()->prepend(__('Tasks'));
        return $resultPage;
    }

    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Colan_Task::task');
    }
}
