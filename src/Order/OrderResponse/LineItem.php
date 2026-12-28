<?php

namespace Uru\NexWayDTO\Order\OrderResponse;

use Uru\NexWayDTO\BaseDtoResponse;

class LineItem extends BaseDtoResponse
{
    protected array $shipping = [];

    protected ?string $id = null;
    protected ?string $productId = null;
    protected Currency|string|null $currency = null;
    protected mixed $quantity = null;
    protected ?UnitPrice $unitPrice = null;
    protected ?FullPrice $price = null;
    protected ?FullPrice $renewingPrice = null;
    protected ?ActivationLink $activationLink = null;
    protected int|string|null $expirationDate = null;
    protected int|string|null $releaseDate = null;
    protected int|string|null $remoteLicenseExpirationDate = null;
    protected ?string $licenseNextExpirationDate = null;
    protected array $priceFunctionParameters = [];
    protected array $remotePriceParameters = [];
    protected float|int|null $amount = null;
    protected float|int|null $discountAmount = null;
    protected float|int|null $discountRate = null;
    protected float|int|null $initialAmount = null;
    protected float|int|null $initialNetAmount = null;
    protected float|int|null $initialVatAmount = null;
    protected float|int|null $netAmount = null;
    protected float|int|null $vatAmount = null;
    protected float|int|null $vatRate = null;
    protected ?string $businessSegment = null;
    protected ?string $customFieldsId = null;
    protected ?string $emailDesc = null;
    protected ?string $existingLicenseId = null;
    protected ?string $externalContext = null;
    protected ?string $fulfillmentTemplate = null;
    protected ?string $fulfillmentTemplateName = null;
    protected ?string $licenseId = null;
    protected ?string $lifeTime = null;
    protected ?string $longDesc = null;
    protected ?string $name = null;
    protected ?string $productFamily = null;
    protected ?string $productType = null;
    protected ?string $publisherRefId = null;
    protected ?string $shortDesc = null;
    protected ?string $signedProduct = null;
    protected ?string $subscriptionTemplate = null;
    protected ?string $taxCode = null;
    protected ?string $thankYouDesc = null;
    protected ?bool $multipleLicensesFulfillment = null;
    protected ?bool $physical = null;
    protected ?bool $taxExempt = null;
    protected ?bool $trial = null;
    protected ?bool $gift = null;
    protected ?bool $paidTrial = null;
    protected ?bool $upsell = null;
    protected ?int $fraudPoints = null;
    protected ?int $numberOfDaysBeforeRenewalRemote = null;
    protected ?int $trialDuration = null;
    protected ?int $priority = null;

    /** @var RelatedContent[] */
    protected array $relatedContents = [];

    /** @var array<string, VariableDetails> */
    protected array $variablesDetails = [];

    public function getShipping(): array
    {
        return $this->shipping;
    }

    public function setShipping(?array $shipping): void
    {
        $this->shipping = $shipping ?? [];
    }

    public function getMultipleLicensesFulfillment(): ?bool
    {
        return $this->multipleLicensesFulfillment;
    }

    public function setMultipleLicensesFulfillment(?bool $multipleLicensesFulfillment): void
    {
        $this->multipleLicensesFulfillment = $multipleLicensesFulfillment;
    }

    public function getPhysical(): ?bool
    {
        return $this->physical;
    }

    public function setPhysical(?bool $physical): void
    {
        $this->physical = $physical;
    }

    public function getTaxExempt(): ?bool
    {
        return $this->taxExempt;
    }

    public function setTaxExempt(?bool $taxExempt): void
    {
        $this->taxExempt = $taxExempt;
    }

    public function getTrial(): ?bool
    {
        return $this->trial;
    }

    public function setTrial(?bool $trial): void
    {
        $this->trial = $trial;
    }

    public function getGift(): ?bool
    {
        return $this->gift;
    }

    public function setGift(?bool $gift): void
    {
        $this->gift = $gift;
    }

    public function getPaidTrial(): ?bool
    {
        return $this->paidTrial;
    }

    public function setPaidTrial(?bool $paidTrial): void
    {
        $this->paidTrial = $paidTrial;
    }

    public function getUpsell(): ?bool
    {
        return $this->upsell;
    }

    public function setUpsell(?bool $upsell): void
    {
        $this->upsell = $upsell;
    }

    public function getFraudPoints(): ?int
    {
        return $this->fraudPoints;
    }

    public function setFraudPoints(?int $fraudPoints): void
    {
        $this->fraudPoints = $fraudPoints;
    }

    public function getNumberOfDaysBeforeRenewalRemote(): ?int
    {
        return $this->numberOfDaysBeforeRenewalRemote;
    }

    public function setNumberOfDaysBeforeRenewalRemote(?int $numberOfDaysBeforeRenewalRemote): void
    {
        $this->numberOfDaysBeforeRenewalRemote = $numberOfDaysBeforeRenewalRemote;
    }

    public function getTrialDuration(): ?int
    {
        return $this->trialDuration;
    }

    public function setTrialDuration(?int $trialDuration): void
    {
        $this->trialDuration = $trialDuration;
    }

    public function getPriority(): ?int
    {
        return $this->priority;
    }

    public function setPriority(?int $priority): void
    {
        $this->priority = $priority;
    }

    public function getBusinessSegment(): ?string
    {
        return $this->businessSegment;
    }

    public function setBusinessSegment(?string $businessSegment): void
    {
        $this->businessSegment = $businessSegment;
    }

    public function getCustomFieldsId(): ?string
    {
        return $this->customFieldsId;
    }

    public function setCustomFieldsId(?string $customFieldsId): void
    {
        $this->customFieldsId = $customFieldsId;
    }

    public function getEmailDesc(): ?string
    {
        return $this->emailDesc;
    }

    public function setEmailDesc(?string $emailDesc): void
    {
        $this->emailDesc = $emailDesc;
    }

    public function getExistingLicenseId(): ?string
    {
        return $this->existingLicenseId;
    }

    public function setExistingLicenseId(?string $existingLicenseId): void
    {
        $this->existingLicenseId = $existingLicenseId;
    }

    public function getExternalContext(): ?string
    {
        return $this->externalContext;
    }

    public function setExternalContext(?string $externalContext): void
    {
        $this->externalContext = $externalContext;
    }

    public function getFulfillmentTemplate(): ?string
    {
        return $this->fulfillmentTemplate;
    }

    public function setFulfillmentTemplate(?string $fulfillmentTemplate): void
    {
        $this->fulfillmentTemplate = $fulfillmentTemplate;
    }

    public function getFulfillmentTemplateName(): ?string
    {
        return $this->fulfillmentTemplateName;
    }

    public function setFulfillmentTemplateName(?string $fulfillmentTemplateName): void
    {
        $this->fulfillmentTemplateName = $fulfillmentTemplateName;
    }

    public function getLicenseId(): ?string
    {
        return $this->licenseId;
    }

    public function setLicenseId(?string $licenseId): void
    {
        $this->licenseId = $licenseId;
    }

    public function getLifeTime(): ?string
    {
        return $this->lifeTime;
    }

    public function setLifeTime(?string $lifeTime): void
    {
        $this->lifeTime = $lifeTime;
    }

    public function getLongDesc(): ?string
    {
        return $this->longDesc;
    }

    public function setLongDesc(?string $longDesc): void
    {
        $this->longDesc = $longDesc;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getProductFamily(): ?string
    {
        return $this->productFamily;
    }

    public function setProductFamily(?string $productFamily): void
    {
        $this->productFamily = $productFamily;
    }

    public function getProductType(): ?string
    {
        return $this->productType;
    }

    public function setProductType(?string $productType): void
    {
        $this->productType = $productType;
    }

    public function getPublisherRefId(): ?string
    {
        return $this->publisherRefId;
    }

    public function setPublisherRefId(?string $publisherRefId): void
    {
        $this->publisherRefId = $publisherRefId;
    }

    public function getShortDesc(): ?string
    {
        return $this->shortDesc;
    }

    public function setShortDesc(?string $shortDesc): void
    {
        $this->shortDesc = $shortDesc;
    }

    public function getSignedProduct(): ?string
    {
        return $this->signedProduct;
    }

    public function setSignedProduct(?string $signedProduct): void
    {
        $this->signedProduct = $signedProduct;
    }

    public function getSubscriptionTemplate(): ?string
    {
        return $this->subscriptionTemplate;
    }

    public function setSubscriptionTemplate(?string $subscriptionTemplate): void
    {
        $this->subscriptionTemplate = $subscriptionTemplate;
    }

    public function getTaxCode(): ?string
    {
        return $this->taxCode;
    }

    public function setTaxCode(?string $taxCode): void
    {
        $this->taxCode = $taxCode;
    }

    public function getThankYouDesc(): ?string
    {
        return $this->thankYouDesc;
    }

    public function setThankYouDesc(?string $thankYouDesc): void
    {
        $this->thankYouDesc = $thankYouDesc;
    }

    public function getAmount(): float|int|null
    {
        return $this->amount;
    }

    public function setAmount(float|int|null $amount): void
    {
        $this->amount = $amount;
    }

    public function getDiscountAmount(): float|int|null
    {
        return $this->discountAmount;
    }

    public function setDiscountAmount(float|int|null $discountAmount): void
    {
        $this->discountAmount = $discountAmount;
    }

    public function getDiscountRate(): float|int|null
    {
        return $this->discountRate;
    }

    public function setDiscountRate(float|int|null $discountRate): void
    {
        $this->discountRate = $discountRate;
    }

    public function getInitialAmount(): float|int|null
    {
        return $this->initialAmount;
    }

    public function setInitialAmount(float|int|null $initialAmount): void
    {
        $this->initialAmount = $initialAmount;
    }

    public function getInitialNetAmount(): float|int|null
    {
        return $this->initialNetAmount;
    }

    public function setInitialNetAmount(float|int|null $initialNetAmount): void
    {
        $this->initialNetAmount = $initialNetAmount;
    }

    public function getInitialVatAmount(): float|int|null
    {
        return $this->initialVatAmount;
    }

    public function setInitialVatAmount(float|int|null $initialVatAmount): void
    {
        $this->initialVatAmount = $initialVatAmount;
    }

    public function getNetAmount(): float|int|null
    {
        return $this->netAmount;
    }

    public function setNetAmount(float|int|null $netAmount): void
    {
        $this->netAmount = $netAmount;
    }

    public function getVatAmount(): float|int|null
    {
        return $this->vatAmount;
    }

    public function setVatAmount(float|int|null $vatAmount): void
    {
        $this->vatAmount = $vatAmount;
    }

    public function getVatRate(): float|int|null
    {
        return $this->vatRate;
    }

    public function setVatRate(float|int|null $vatRate): void
    {
        $this->vatRate = $vatRate;
    }

    public function getExpirationDate(): int|string|null
    {
        return $this->expirationDate;
    }

    public function setExpirationDate(int|string|null $expirationDate): void
    {
        $this->expirationDate = $expirationDate;
    }

    public function getReleaseDate(): int|string|null
    {
        return $this->releaseDate;
    }

    public function setReleaseDate(int|string|null $releaseDate): void
    {
        $this->releaseDate = $releaseDate;
    }

    public function getRemoteLicenseExpirationDate(): int|string|null
    {
        return $this->remoteLicenseExpirationDate;
    }

    public function setRemoteLicenseExpirationDate(int|string|null $remoteLicenseExpirationDate): void
    {
        $this->remoteLicenseExpirationDate = $remoteLicenseExpirationDate;
    }

    public function getLicenseNextExpirationDate(): ?string
    {
        return $this->licenseNextExpirationDate;
    }

    public function setLicenseNextExpirationDate(?string $licenseNextExpirationDate): void
    {
        $this->licenseNextExpirationDate = $licenseNextExpirationDate;
    }

    /** @return array<string, string> */
    public function getPriceFunctionParameters(): array
    {
        return $this->priceFunctionParameters;
    }

    public function setPriceFunctionParameters(?array $priceFunctionParameters): void
    {
        $this->priceFunctionParameters = $priceFunctionParameters ?? [];
    }

    public function getRemotePriceParameters(): array
    {
        return $this->remotePriceParameters;
    }

    public function setRemotePriceParameters(?array $remotePriceParameters): void
    {
        $this->remotePriceParameters = $remotePriceParameters ?? [];
    }

    public function getPrice(): ?FullPrice
    {
        return $this->price;
    }

    public function setPrice(?array $price): void
    {
        $this->price = null === $price ? null : new FullPrice($price);
    }

    public function getRenewingPrice(): ?FullPrice
    {
        return $this->renewingPrice;
    }

    public function setRenewingPrice(?array $renewingPrice): void
    {
        $this->renewingPrice = null === $renewingPrice ? null : new FullPrice($renewingPrice);
    }

    public function getActivationLink(): ?ActivationLink
    {
        return $this->activationLink;
    }

    public function setActivationLink(?array $activationLink): void
    {
        $this->activationLink = null === $activationLink ? null : new ActivationLink($activationLink);
    }

    /** @return RelatedContent[] */
    public function getRelatedContents(): array
    {
        return $this->relatedContents;
    }

    public function setRelatedContents(?array $relatedContents): void
    {
        $items = [];
        foreach ($relatedContents ?? [] as $content) {
            $items[] = new RelatedContent($content);
        }
        $this->relatedContents = $items;
    }

    /** @return array<string, VariableDetails> */
    public function getVariablesDetails(): array
    {
        return $this->variablesDetails;
    }

    public function setVariablesDetails(?array $variablesDetails): void
    {
        $items = [];
        foreach ($variablesDetails ?? [] as $key => $details) {
            $items[$key] = new VariableDetails($details);
        }
        $this->variablesDetails = $items;
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getProductId(): ?string
    {
        return $this->productId;
    }

    public function setProductId(?string $productId): void
    {
        $this->productId = $productId;
    }

    public function getCurrency(): Currency|string|null
    {
        return $this->currency;
    }

    public function setCurrency(array|Currency|string|null $currency): void
    {
        $this->currency = is_array($currency) ? new Currency($currency) : $currency;
    }

    public function getQuantity(): mixed
    {
        return $this->quantity;
    }

    public function setQuantity(mixed $quantity): void
    {
        $this->quantity = $quantity;
    }

    public function getUnitPrice(): ?UnitPrice
    {
        return $this->unitPrice;
    }

    public function setUnitPrice(?array $unitPrice): void
    {
        $this->unitPrice = null === $unitPrice ? null : new UnitPrice($unitPrice);
    }
}
