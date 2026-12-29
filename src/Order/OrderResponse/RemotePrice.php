<?php

namespace Uru\NexWayDTO\Order\OrderResponse;

use Uru\NexWayDTO\BaseDtoResponse;

class RemotePrice extends BaseDtoResponse
{
    protected ?string $response = null;
    protected ?string $url = null;

    public function getResponse(): ?string
    {
        return $this->response;
    }

    public function setResponse(?string $response): void
    {
        $this->response = $response;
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
