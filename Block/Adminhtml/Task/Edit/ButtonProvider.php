<?php
namespace Colan\Task\Block\Adminhtml\Task\Edit;

use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\UrlInterface;

class ButtonProvider implements ButtonProviderInterface
{
    protected $urlBuilder;
    protected $request;

    public function __construct(
        UrlInterface $urlBuilder,
        RequestInterface $request
    ) {
        $this->urlBuilder = $urlBuilder;
        $this->request = $request;
    }

    public function getButtonData()
    {
        $buttons = [];
        $taskId = $this->request->getParam('task_id');

        // Back Button
        $buttons[] = [
            'label' => __('Back'),
            'on_click' => sprintf("location.href = '%s';", $this->urlBuilder->getUrl('*/*/')),
            'class' => 'back',
            'sort_order' => 10
        ];

        // Delete Button (Only if editing an existing task)
        if ($taskId) {
            $buttons[] = [
                'label' => __('Delete'),
                'on_click' => 'deleteConfirm(\'' . __('Are you sure you want to delete this?') . '\', \'' . $this->urlBuilder->getUrl('*/*/delete', ['task_id' => $taskId]) . '\')',
                'class' => 'delete',
                'sort_order' => 20
            ];
        }

        // Save Button
        $buttons[] = [
            'label' => __('Save Task'),
            'class' => 'save primary',
            'data_attribute' => [
                'mage-init' => ['button' => ['event' => 'save']],
                'form-role' => 'save',
            ],
            'sort_order' => 90
        ];

        return $buttons;
    }
}