<?php

namespace Uru\NexWayDTO\Order\OrderResponse;

use Uru\NexWayDTO\BaseDtoResponse;

class FullPrice extends BaseDtoResponse
{
    protected Currency|string|null $currency = null;
    protected ?DiscountedPrice $discountedPrice = null;
    protected float|int|null $grossPrice = null;
    protected float|int|null $initialGrossPrice = null;
    protected float|int|null $initialNetPrice = null;
    protected float|int|null $initialVatAmount = null;
    protected float|int|null $mandateValue = null;
    protected ?string $marketingCampaignId = null;
    protected mixed $netPrice = null;
    protected ?RemotePrice $remotePrice = null;
    protected ?string $source = null;
    protected float|int|null $vatAmount = null;
    protected ?bool $vatIncluded = null;
    protected float|int|null $vatRate = null;

    public function getCurrency(): Currency|string|null
    {
        return $this->currency;
    }

    public function setCurrency(array|Currency|string|null $currency): void
    {
        $this->currency = is_array($currency) ? new Currency($currency) : $currency;
    }

    public function getDiscountedPrice(): ?DiscountedPrice
    {
        return $this->discountedPrice;
    }

    public function setDiscountedPrice(?array $discountedPrice): void
    {
        $this->discountedPrice = null === $discountedPrice ? null : new DiscountedPrice($discountedPrice);
    }

    public function getGrossPrice(): float|int|null
    {
        return $this->grossPrice;
    }

    public function setGrossPrice(float|int|null $grossPrice): void
    {
        $this->grossPrice = $grossPrice;
    }

    public function getInitialGrossPrice(): float|int|null
    {
        return $this->initialGrossPrice;
    }

    public function setInitialGrossPrice(float|int|null $initialGrossPrice): void
    {
        $this->initialGrossPrice = $initialGrossPrice;
    }

    public function getInitialNetPrice(): float|int|null
    {
        return $this->initialNetPrice;
    }

    public function setInitialNetPrice(float|int|null $initialNetPrice): void
    {
        $this->initialNetPrice = $initialNetPrice;
    }

    public function getInitialVatAmount(): float|int|null
    {
        return $this->initialVatAmount;
    }

    public function setInitialVatAmount(float|int|null $initialVatAmount): void
    {
        $this->initialVatAmount = $initialVatAmount;
    }

    public function getMandateValue(): float|int|null
    {
        return $this->mandateValue;
    }

    public function setMandateValue(float|int|null $mandateValue): void
    {
        $this->mandateValue = $mandateValue;
    }

    public function getMarketingCampaignId(): ?string
    {
        return $this->marketingCampaignId;
    }

    public function setMarketingCampaignId(?string $marketingCampaignId): void
    {
        $this->marketingCampaignId = $marketingCampaignId;
    }

    public function getNetPrice(): mixed
    {
        return $this->netPrice;
    }

    public function setNetPrice(mixed $netPrice): void
    {
        $this->netPrice = $netPrice;
    }

    public function getRemotePrice(): ?RemotePrice
    {
        return $this->remotePrice;
    }

    public function setRemotePrice(?array $remotePrice): void
    {
        $this->remotePrice = null === $remotePrice ? null : new RemotePrice($remotePrice);
    }

    public function getSource(): ?string
    {
        return $this->source;
    }

    public function setSource(?string $source): void
    {
        $this->source = $source;
    }

    public function getVatAmount(): float|int|null
    {
        return $this->vatAmount;
    }

    public function setVatAmount(float|int|null $vatAmount): void
    {
        $this->vatAmount = $vatAmount;
    }

    public function getVatIncluded(): ?bool
    {
        return $this->vatIncluded;
    }

    public function setVatIncluded(?bool $vatIncluded): void
    {
        $this->vatIncluded = $vatIncluded;
    }

    public function getVatRate(): float|int|null
    {
        return $this->vatRate;
    }

    public function setVatRate(float|int|null $vatRate): void
    {
        $this->vatRate = $vatRate;
    }
}
