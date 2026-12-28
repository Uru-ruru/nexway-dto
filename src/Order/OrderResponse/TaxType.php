<?php

namespace Uru\NexWayDTO\Order\OrderResponse;

use Uru\NexWayDTO\BaseDtoResponse;

class TaxType extends BaseDtoResponse
{
    protected float|int|null $amount = null;
    protected float|int|null $rate = null;
    protected ?string $taxName = null;

    public function getAmount(): float|int|null
    {
        return $this->amount;
    }

    public function setAmount(float|int|null $amount): void
    {
        $this->amount = $amount;
    }

    public function getRate(): float|int|null
    {
        return $this->rate;
    }

    public function setRate(float|int|null $rate): void
    {
        $this->rate = $rate;
    }

    public function getTaxName(): ?string
    {
        return $this->taxName;
    }

    public function setTaxName(?string $taxName): void
    {
        $this->taxName = $taxName;
    }
}
