<?php

namespace Uru\NexWayDTO\Order\OrderResponse;

use Uru\NexWayDTO\BaseDtoResponse;

class Voucher extends BaseDtoResponse
{
    /** @var Discount[] */
    protected array $discounts = [];
    protected float|int|null $totalAmount = null;

    /** @return Discount[] */
    public function getDiscounts(): array
    {
        return $this->discounts;
    }

    public function setDiscounts(?array $discounts): void
    {
        $items = [];
        foreach ($discounts ?? [] as $discount) {
            $items[] = new Discount($discount);
        }
        $this->discounts = $items;
    }

    public function getTotalAmount(): float|int|null
    {
        return $this->totalAmount;
    }

    public function setTotalAmount(float|int|null $totalAmount): void
    {
        $this->totalAmount = $totalAmount;
    }
}
