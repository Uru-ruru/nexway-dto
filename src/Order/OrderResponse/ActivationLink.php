<?php

namespace Uru\NexWayDTO\Order\OrderResponse;

use Uru\NexWayDTO\BaseDtoResponse;

class ActivationLink extends BaseDtoResponse
{
    protected ?bool $enabled = null;
    protected ?string $providerId = null;
    protected array $qrCodeBase64 = [];
    protected ?string $url = null;

    public function getEnabled(): ?bool
    {
        return $this->enabled;
    }

    public function setEnabled(?bool $enabled): void
    {
        $this->enabled = $enabled;
    }

    public function getProviderId(): ?string
    {
        return $this->providerId;
    }

    public function setProviderId(?string $providerId): void
    {
        $this->providerId = $providerId;
    }

    /** @return string[] */
    public function getQrCodeBase64(): array
    {
        return $this->qrCodeBase64;
    }

    public function setQrCodeBase64(?array $qrCodeBase64): void
    {
        $this->qrCodeBase64 = $qrCodeBase64 ?? [];
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(?string $url): void
    {
        $this->url = $url;
    }
}
