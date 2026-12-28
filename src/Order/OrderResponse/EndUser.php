<?php

namespace Uru\NexWayDTO\Order\OrderResponse;

use Uru\NexWayDTO\BaseDtoResponse;

class EndUser extends BaseDtoResponse
{
    protected ?bool $accountCreated = null;
    protected ?bool $accountExists = null;
    protected int|string|null $birthDate = null;
    protected ?string $city = null;
    protected ?Company $company = null;
    protected ?string $consumerType = null;
    protected ?string $country = null;
    protected ?string $cpf = null;
    protected ?string $email = null;
    protected ?string $firstName = null;
    protected ?string $id = null;
    protected ?string $lastName = null;
    protected ?string $locale = null;
    protected ?string $phone = null;
    protected ?string $recipientCode = null;
    protected ?string $region = null;
    protected ?string $storeId = null;
    protected ?string $streetAddress = null;
    protected ?bool $taxExemptionEligible = null;
    protected ?string $title = null;
    protected ?string $token = null;
    protected ?string $type = null;
    protected ?string $zipCode = null;
    protected ?bool $addressError = null;
    protected array $availableCities = [];
    protected ?bool $maskedEmail = null;
    protected ?bool $newUser = null;
    protected ?string $regionName = null;
    protected ?bool $requiresVatCheck = null;
    protected ?bool $resellerTaxExemptionEligible = null;
    protected ?bool $taxExemptionChecked = null;
    protected ?bool $usingShippingAddress = null;

    public function getAccountCreated(): ?bool
    {
        return $this->accountCreated;
    }

    public function setAccountCreated(?bool $accountCreated): void
    {
        $this->accountCreated = $accountCreated;
    }

    public function getAccountExists(): ?bool
    {
        return $this->accountExists;
    }

    public function setAccountExists(?bool $accountExists): void
    {
        $this->accountExists = $accountExists;
    }

    public function getBirthDate(): int|string|null
    {
        return $this->birthDate;
    }

    public function setBirthDate(int|string|null $birthDate): void
    {
        $this->birthDate = $birthDate;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(?string $city): void
    {
        $this->city = $city;
    }

    public function getCompany(): ?Company
    {
        return $this->company;
    }

    public function setCompany(?array $company): void
    {
        $this->company = null === $company ? null : new Company($company);
    }

    public function getConsumerType(): ?string
    {
        return $this->consumerType;
    }

    public function setConsumerType(?string $consumerType): void
    {
        $this->consumerType = $consumerType;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(?string $country): void
    {
        $this->country = $country;
    }

    public function getCpf(): ?string
    {
        return $this->cpf;
    }

    public function setCpf(?string $cpf): void
    {
        $this->cpf = $cpf;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(?string $firstName): void
    {
        $this->firstName = $firstName;
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(?string $lastName): void
    {
        $this->lastName = $lastName;
    }

    public function getLocale(): ?string
    {
        return $this->locale;
    }

    public function setLocale(?string $locale): void
    {
        $this->locale = $locale;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): void
    {
        $this->phone = $phone;
    }

    public function getRecipientCode(): ?string
    {
        return $this->recipientCode;
    }

    public function setRecipientCode(?string $recipientCode): void
    {
        $this->recipientCode = $recipientCode;
    }

    public function getRegion(): ?string
    {
        return $this->region;
    }

    public function setRegion(?string $region): void
    {
        $this->region = $region;
    }

    public function getStoreId(): ?string
    {
        return $this->storeId;
    }

    public function setStoreId(?string $storeId): void
    {
        $this->storeId = $storeId;
    }

    public function getStreetAddress(): ?string
    {
        return $this->streetAddress;
    }

    public function setStreetAddress(?string $streetAddress): void
    {
        $this->streetAddress = $streetAddress;
    }

    public function getTaxExemptionEligible(): ?bool
    {
        return $this->taxExemptionEligible;
    }

    public function setTaxExemptionEligible(?bool $taxExemptionEligible): void
    {
        $this->taxExemptionEligible = $taxExemptionEligible;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): void
    {
        $this->title = $title;
    }

    public function getToken(): ?string
    {
        return $this->token;
    }

    public function setToken(?string $token): void
    {
        $this->token = $token;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): void
    {
        $this->type = $type;
    }

    public function getZipCode(): ?string
    {
        return $this->zipCode;
    }

    public function setZipCode(?string $zipCode): void
    {
        $this->zipCode = $zipCode;
    }

    public function getAddressError(): ?bool
    {
        return $this->addressError;
    }

    public function setAddressError(?bool $addressError): void
    {
        $this->addressError = $addressError;
    }

    /** @return string[] */
    public function getAvailableCities(): array
    {
        return $this->availableCities;
    }

    public function setAvailableCities(?array $availableCities): void
    {
        $this->availableCities = $availableCities ?? [];
    }

    public function getMaskedEmail(): ?bool
    {
        return $this->maskedEmail;
    }

    public function setMaskedEmail(?bool $maskedEmail): void
    {
        $this->maskedEmail = $maskedEmail;
    }

    public function getNewUser(): ?bool
    {
        return $this->newUser;
    }

    public function setNewUser(?bool $newUser): void
    {
        $this->newUser = $newUser;
    }

    public function getRegionName(): ?string
    {
        return $this->regionName;
    }

    public function setRegionName(?string $regionName): void
    {
        $this->regionName = $regionName;
    }

    public function getRequiresVatCheck(): ?bool
    {
        return $this->requiresVatCheck;
    }

    public function setRequiresVatCheck(?bool $requiresVatCheck): void
    {
        $this->requiresVatCheck = $requiresVatCheck;
    }

    public function getResellerTaxExemptionEligible(): ?bool
    {
        return $this->resellerTaxExemptionEligible;
    }

    public function setResellerTaxExemptionEligible(?bool $resellerTaxExemptionEligible): void
    {
        $this->resellerTaxExemptionEligible = $resellerTaxExemptionEligible;
    }

    public function getTaxExemptionChecked(): ?bool
    {
        return $this->taxExemptionChecked;
    }

    public function setTaxExemptionChecked(?bool $taxExemptionChecked): void
    {
        $this->taxExemptionChecked = $taxExemptionChecked;
    }

    public function getUsingShippingAddress(): ?bool
    {
        return $this->usingShippingAddress;
    }

    public function setUsingShippingAddress(?bool $usingShippingAddress): void
    {
        $this->usingShippingAddress = $usingShippingAddress;
    }
}
