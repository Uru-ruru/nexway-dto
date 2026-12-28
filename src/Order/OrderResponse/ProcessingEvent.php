<?php

namespace Uru\NexWayDTO\Order\OrderResponse;

use Uru\NexWayDTO\BaseDtoResponse;

class ProcessingEvent extends BaseDtoResponse
{
    protected ?int $createDate = null;
    protected ?string $message = null;
    protected array $metadata = [];
    protected ?string $name = null;
    protected ?string $source = null;
    protected ?string $status = null;

    public function getCreateDate(): ?int
    {
        return $this->createDate;
    }

    public function setCreateDate(?int $createDate): void
    {
        $this->createDate = $createDate;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function setMessage(?string $message): void
    {
        $this->message = $message;
    }

    public function getMetadata(): array
    {
        return $this->metadata;
    }

    public function setMetadata(?array $metadata): void
    {
        $this->metadata = $metadata ?? [];
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getSource(): ?string
    {
        return $this->source;
    }

    public function setSource(?string $source): void
    {
        $this->source = $source;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): void
    {
        $this->status = $status;
    }
}
