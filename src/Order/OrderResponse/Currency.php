<?php

namespace Uru\NexWayDTO\Order\OrderResponse;

use Uru\NexWayDTO\BaseDtoResponse;

class Currency extends BaseDtoResponse
{
    protected ?string $currencyCode = null;
    protected ?int $defaultFractionDigits = null;
    protected ?string $displayName = null;
    protected ?int $numericCode = null;
    protected ?string $numericCodeAsString = null;
    protected ?string $symbol = null;

    public function getCurrencyCode(): ?string
    {
        return $this->currencyCode;
    }

    public function setCurrencyCode(?string $currencyCode): void
    {
        $this->currencyCode = $currencyCode;
    }

    public function getDefaultFractionDigits(): ?int
    {
        return $this->defaultFractionDigits;
    }

    public function setDefaultFractionDigits(?int $defaultFractionDigits): void
    {
        $this->defaultFractionDigits = $defaultFractionDigits;
    }

    public function getDisplayName(): ?string
    {
        return $this->displayName;
    }

    public function setDisplayName(?string $displayName): void
    {
        $this->displayName = $displayName;
    }

    public function getNumericCode(): ?int
    {
        return $this->numericCode;
    }

    public function setNumericCode(?int $numericCode): void
    {
        $this->numericCode = $numericCode;
    }

    public function getNumericCodeAsString(): ?string
    {
        return $this->numericCodeAsString;
    }

    public function setNumericCodeAsString(?string $numericCodeAsString): void
    {
        $this->numericCodeAsString = $numericCodeAsString;
    }

    public function getSymbol(): ?string
    {
        return $this->symbol;
    }

    public function setSymbol(?string $symbol): void
    {
        $this->symbol = $symbol;
    }
}
