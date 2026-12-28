<?php

namespace Uru\NexWayDTO\Order\OrderResponse;

use Uru\NexWayDTO\BaseDtoResponse;

class Customer extends BaseDtoResponse
{
    protected ?Features $features = null;
    protected ?string $id = null;
    protected ?int $multiplePaymentsValidityDuration = null;
    protected ?string $name = null;
    protected ?int $quoteSubscriptionValidityDuration = null;
    protected ?int $quoteValidityDuration = null;
    protected ?int $retryPaymentValidityDuration = null;
    protected ?string $status = null;
    protected ?RemotePriceFiltering $remotePriceFiltering = null;

    public function getFeatures(): ?Features
    {
        return $this->features;
    }

    public function setFeatures(?array $features): void
    {
        $this->features = null === $features ? null : new Features($features);
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getMultiplePaymentsValidityDuration(): ?int
    {
        return $this->multiplePaymentsValidityDuration;
    }

    public function setMultiplePaymentsValidityDuration(?int $multiplePaymentsValidityDuration): void
    {
        $this->multiplePaymentsValidityDuration = $multiplePaymentsValidityDuration;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getQuoteSubscriptionValidityDuration(): ?int
    {
        return $this->quoteSubscriptionValidityDuration;
    }

    public function setQuoteSubscriptionValidityDuration(?int $quoteSubscriptionValidityDuration): void
    {
        $this->quoteSubscriptionValidityDuration = $quoteSubscriptionValidityDuration;
    }

    public function getQuoteValidityDuration(): ?int
    {
        return $this->quoteValidityDuration;
    }

    public function setQuoteValidityDuration(?int $quoteValidityDuration): void
    {
        $this->quoteValidityDuration = $quoteValidityDuration;
    }

    public function getRetryPaymentValidityDuration(): ?int
    {
        return $this->retryPaymentValidityDuration;
    }

    public function setRetryPaymentValidityDuration(?int $retryPaymentValidityDuration): void
    {
        $this->retryPaymentValidityDuration = $retryPaymentValidityDuration;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): void
    {
        $this->status = $status;
    }

    public function getRemotePriceFiltering(): ?RemotePriceFiltering
    {
        return $this->remotePriceFiltering;
    }

    public function setRemotePriceFiltering(?array $remotePriceFiltering): void
    {
        $this->remotePriceFiltering = null === $remotePriceFiltering ? null : new RemotePriceFiltering($remotePriceFiltering);
    }
}
