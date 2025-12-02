<?php
namespace Colan\Task\Ui\DataProvider\Form;

use Magento\Ui\DataProvider\AbstractDataProvider;
use Colan\Task\Model\ResourceModel\Task\CollectionFactory;
// Import the ButtonProvider
use Colan\Task\Block\Adminhtml\Task\Edit\ButtonProvider;

class TaskFormDataProvider extends AbstractDataProvider
{
    protected $loadedData;
    
    /**
     * @var ButtonProvider
     */
    protected $buttonProvider;

    /**
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param CollectionFactory $collectionFactory
     * @param ButtonProvider $buttonProvider  <-- Add this
     * @param array $meta
     * @param array $data
     */
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $collectionFactory,
        ButtonProvider $buttonProvider, // <-- Inject this
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $collectionFactory->create();
        $this->buttonProvider = $buttonProvider; // <-- Assign this
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    public function getData()
    {
        if (isset($this->loadedData)) {
            return $this->loadedData;
        }

        $items = $this->collection->getItems();
        foreach ($items as $item) {
            $this->loadedData[$item->getId()] = $item->getData();
        }

        return $this->loadedData;
    }

    /**
     * Overriding getMeta to inject buttons
     */
    public function getMeta()
    {
        $meta = parent::getMeta();
        
        // This injects the buttons array directly into the form configuration
        // bypassing the XML validation issues.
        $meta['buttons'] = $this->buttonProvider->getButtonData();
        
        return $meta;
    }
}