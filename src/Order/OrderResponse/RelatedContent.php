<?php

namespace Uru\NexWayDTO\Order\OrderResponse;

use Uru\NexWayDTO\BaseDtoResponse;

class RelatedContent extends BaseDtoResponse
{
    protected ?string $file = null;
    protected ?string $label = null;

    public function getFile(): ?string
    {
        return $this->file;
    }

    public function setFile(?string $file): void
    {
        $this->file = $file;
    }

    public function getLabel(): ?string
    {
        return $this->label;
    }

    public function setLabel(?string $label): void
    {
        $this->label = $label;
    }
}
