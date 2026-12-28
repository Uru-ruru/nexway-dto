<?php

namespace Uru\NexWayDTO\Order\OrderResponse;

use Uru\NexWayDTO\BaseDtoResponse;

class TaxTransaction extends BaseDtoResponse
{
    protected int|string|null $date = null;
    protected ?string $type = null;

    public function getDate(): int|string|null
    {
        return $this->date;
    }

    public function setDate(int|string|null $date): void
    {
        $this->date = $date;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): void
    {
        $this->type = $type;
    }
}
