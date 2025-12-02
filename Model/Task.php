<?php
declare(strict_types=1);

namespace Colan\Task\Model;

use Magento\Framework\Model\AbstractModel;
use Colan\Task\Api\Data\TaskInterface;

class Task extends AbstractModel implements TaskInterface
{
    protected function _construct()
    {
        $this->_init(\Colan\Task\Model\ResourceModel\Task::class);
    }

    public function getId(): ?int
    {
        $v = $this->getData(self::TASK_ID);
        return $v !== null ? (int)$v : null;
    }


    public function getTaskName(): ?string
    {
        return $this->getData(self::TASK_NAME);
    }

    public function setTaskName(string $name): self
    {
        return $this->setData(self::TASK_NAME, $name);
    }

    public function getTaskEta(): ?string
    {
        return $this->getData(self::TASK_ETA);
    }

    public function setTaskEta(?string $eta): self
    {
        return $this->setData(self::TASK_ETA, $eta);
    }
}
