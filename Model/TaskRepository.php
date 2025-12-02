<?php
declare(strict_types=1);

namespace Colan\Task\Model;

use Colan\Task\Api\TaskRepositoryInterface;
use Colan\Task\Api\Data\TaskInterface;
use Colan\Task\Model\ResourceModel\Task as TaskResource;
use Colan\Task\Model\ResourceModel\Task\CollectionFactory;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Api\SearchResults;
use Magento\Framework\Api\SearchResultsInterface;
use Magento\Framework\Exception\NoSuchEntityException;

class TaskRepository implements TaskRepositoryInterface
{
    public function __construct(
        private TaskFactory $taskFactory,
        private TaskResource $resource,
        private CollectionFactory $collectionFactory
    ) {}

    public function create(): TaskInterface
    {
        return $this->taskFactory->create();
    }

    public function getById(int $id): TaskInterface
    {
        $task = $this->taskFactory->create();
        $this->resource->load($task, $id);
        if (!$task->getId()) {
            throw new NoSuchEntityException(__('Task with ID %1 does not exist.', $id));
        }
        return $task;
    }

    public function save(TaskInterface $task): TaskInterface
    {
        $this->resource->save($task);
        return $task;
    }

    public function delete(TaskInterface $task): bool
    {
        $this->resource->delete($task);
        return true;
    }

    public function deleteById(int $id): bool
    {
        $task = $this->getById($id);
        return $this->delete($task);
    }

    public function getList(SearchCriteriaInterface $criteria): SearchResultsInterface
    {
        $collection = $this->collectionFactory->create();

        foreach ($criteria->getFilterGroups() as $group) {
            foreach ($group->getFilters() as $filter) {
                $condition = $filter->getConditionType() ?: 'eq';
                $collection->addFieldToFilter($filter->getField(), [$condition => $filter->getValue()]);
            }
        }

        foreach ((array)$criteria->getSortOrders() as $sortOrder) {
            $collection->addOrder(
                $sortOrder->getField(),
                $sortOrder->getDirection() === 'DESC' ? 'DESC' : 'ASC'
            );
        }

        $collection->setCurPage($criteria->getCurrentPage() ?: 1);
        $collection->setPageSize($criteria->getPageSize() ?: 20);

        $results = new SearchResults();
        $results->setSearchCriteria($criteria);
        $results->setItems($collection->getItems());
        $results->setTotalCount($collection->getSize());

        return $results;
    }
}
