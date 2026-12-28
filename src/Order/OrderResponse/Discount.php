<?php

namespace Uru\NexWayDTO\Order\OrderResponse;

use Uru\NexWayDTO\BaseDtoResponse;

class Discount extends BaseDtoResponse
{
    protected float|int|null $amount = null;
    protected ?string $code = null;
    protected ?string $discountExternalContext = null;
    protected ?string $id = null;
    protected ?string $label = null;

    public function getAmount(): float|int|null
    {
        return $this->amount;
    }

    public function setAmount(float|int|null $amount): void
    {
        $this->amount = $amount;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(?string $code): void
    {
        $this->code = $code;
    }

    public function getDiscountExternalContext(): ?string
    {
        return $this->discountExternalContext;
    }

    public function setDiscountExternalContext(?string $discountExternalContext): void
    {
        $this->discountExternalContext = $discountExternalContext;
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getLabel(): ?string
    {
        return $this->label;
    }

    public function setLabel(?string $label): void
    {
        $this->label = $label;
    }
}
