<?php

namespace Uru\NexWayDTO\Order\OrderResponse;

use Uru\NexWayDTO\BaseDtoResponse;

class Invoice extends BaseDtoResponse
{
    protected int|string|null $date = null;
    protected ?string $id = null;
    protected ?string $type = null;

    public function getDate(): int|string|null
    {
        return $this->date;
    }

    public function setDate(int|string|null $date): void
    {
        $this->date = $date;
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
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
