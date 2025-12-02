<?php
declare(strict_types=1);

namespace Colan\Task\Ui\Component\Listing;

use Magento\Ui\DataProvider\AbstractDataProvider;
use Colan\Task\Model\ResourceModel\Task\CollectionFactory;

class DataProvider extends AbstractDataProvider
{
    public function __construct(
        string $name,
        string $primaryFieldName,
        string $requestFieldName,
        CollectionFactory $collectionFactory,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $collectionFactory->create();
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }
}
