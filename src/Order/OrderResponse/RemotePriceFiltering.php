<?php

namespace Uru\NexWayDTO\Order\OrderResponse;

use Uru\NexWayDTO\BaseDtoResponse;

class RemotePriceFiltering extends BaseDtoResponse
{
    protected array $filteringFieldsForB2B = [];
    protected array $filteringFieldsForB2C = [];

    /** @return string[] */
    public function getFilteringFieldsForB2B(): array
    {
        return $this->filteringFieldsForB2B;
    }

    public function setFilteringFieldsForB2B(?array $filteringFieldsForB2B): void
    {
        $this->filteringFieldsForB2B = $filteringFieldsForB2B ?? [];
    }

    /** @return string[] */
    public function getFilteringFieldsForB2C(): array
    {
        return $this->filteringFieldsForB2C;
    }

    public function setFilteringFieldsForB2C(?array $filteringFieldsForB2C): void
    {
        $this->filteringFieldsForB2C = $filteringFieldsForB2C ?? [];
    }
}
