<?php

namespace Uru\NexWayDTO\Order\OrderResponse;

use Uru\NexWayDTO\BaseDtoResponse;

class Remitted extends BaseDtoResponse
{
    protected ?string $id = null;
    protected ?string $name = null;
    protected float|int|null $remittanceAmount = null;
    protected float|int|null $remittanceRate = null;
    protected ?int $round = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getRemittanceAmount(): float|int|null
    {
        return $this->remittanceAmount;
    }

    public function setRemittanceAmount(float|int|null $remittanceAmount): void
    {
        $this->remittanceAmount = $remittanceAmount;
    }

    public function getRemittanceRate(): float|int|null
    {
        return $this->remittanceRate;
    }

    public function setRemittanceRate(float|int|null $remittanceRate): void
    {
        $this->remittanceRate = $remittanceRate;
    }

    public function getRound(): ?int
    {
        return $this->round;
    }

    public function setRound(?int $round): void
    {
        $this->round = $round;
    }
}
