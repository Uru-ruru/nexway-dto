<?php

namespace Uru\NexWayDTO\Order\OrderResponse;

use Uru\NexWayDTO\BaseDtoResponse;

class Company extends BaseDtoResponse
{
    protected ?string $apeCode = null;
    protected ?string $cnpj = null;
    protected ?string $companyName = null;
    protected ?string $fullRegistrationNumber = null;
    protected ?string $registrationNumber = null;
    protected ?string $vatNumber = null;
    protected ?bool $validVatNumber = null;

    public function getApeCode(): ?string
    {
        return $this->apeCode;
    }

    public function setApeCode(?string $apeCode): void
    {
        $this->apeCode = $apeCode;
    }

    public function getCnpj(): ?string
    {
        return $this->cnpj;
    }

    public function setCnpj(?string $cnpj): void
    {
        $this->cnpj = $cnpj;
    }

    public function getCompanyName(): ?string
    {
        return $this->companyName;
    }

    public function setCompanyName(?string $companyName): void
    {
        $this->companyName = $companyName;
    }

    public function getFullRegistrationNumber(): ?string
    {
        return $this->fullRegistrationNumber;
    }

    public function setFullRegistrationNumber(?string $fullRegistrationNumber): void
    {
        $this->fullRegistrationNumber = $fullRegistrationNumber;
    }

    public function getRegistrationNumber(): ?string
    {
        return $this->registrationNumber;
    }

    public function setRegistrationNumber(?string $registrationNumber): void
    {
        $this->registrationNumber = $registrationNumber;
    }

    public function getVatNumber(): ?string
    {
        return $this->vatNumber;
    }

    public function setVatNumber(?string $vatNumber): void
    {
        $this->vatNumber = $vatNumber;
    }

    public function getValidVatNumber(): ?bool
    {
        return $this->validVatNumber;
    }

    public function setValidVatNumber(?bool $validVatNumber): void
    {
        $this->validVatNumber = $validVatNumber;
    }
}
