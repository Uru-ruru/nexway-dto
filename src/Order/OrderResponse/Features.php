<?php

namespace Uru\NexWayDTO\Order\OrderResponse;

use Uru\NexWayDTO\BaseDtoResponse;

class Features extends BaseDtoResponse
{
    protected ?bool $createInvoice = null;
    protected ?bool $sendOrderConfirmationEmail = null;
    protected ?bool $usingFulfillmentV1 = null;
    protected ?bool $usingSubscriptionV1 = null;

    public function getCreateInvoice(): ?bool
    {
        return $this->createInvoice;
    }

    public function setCreateInvoice(?bool $createInvoice): void
    {
        $this->createInvoice = $createInvoice;
    }

    public function getSendOrderConfirmationEmail(): ?bool
    {
        return $this->sendOrderConfirmationEmail;
    }

    public function setSendOrderConfirmationEmail(?bool $sendOrderConfirmationEmail): void
    {
        $this->sendOrderConfirmationEmail = $sendOrderConfirmationEmail;
    }

    public function getUsingFulfillmentV1(): ?bool
    {
        return $this->usingFulfillmentV1;
    }

    public function setUsingFulfillmentV1(?bool $usingFulfillmentV1): void
    {
        $this->usingFulfillmentV1 = $usingFulfillmentV1;
    }

    public function getUsingSubscriptionV1(): ?bool
    {
        return $this->usingSubscriptionV1;
    }

    public function setUsingSubscriptionV1(?bool $usingSubscriptionV1): void
    {
        $this->usingSubscriptionV1 = $usingSubscriptionV1;
    }
}
