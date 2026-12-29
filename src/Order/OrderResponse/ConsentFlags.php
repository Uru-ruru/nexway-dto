<?php

namespace Uru\NexWayDTO\Order\OrderResponse;

use Uru\NexWayDTO\BaseDtoResponse;

class ConsentFlags extends BaseDtoResponse
{
    protected ?bool $newsletterOptin = null;

    public function getNewsletterOptin(): ?bool
    {
        return $this->newsletterOptin;
    }

    public function setNewsletterOptin(?bool $newsletterOptin): void
    {
        $this->newsletterOptin = $newsletterOptin;
    }
}
