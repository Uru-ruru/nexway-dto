<?php

namespace Uru\NexWayDTO\Order\OrderResponse;

use Uru\NexWayDTO\BaseDtoResponse;

class DiscountedPrice extends BaseDtoResponse
{
    protected ?string $discountCode = null;
    protected ?string $discountExternalContext = null;
    protected ?string $discountId = null;
    protected ?string $discountLabel = null;
    protected float|int|null $discountRate = null;
    protected ?bool $discountTestOrder = null;
    protected float|int|null $discountedGrossPrice = null;
    protected float|int|null $discountedGrossPriceWithoutVoucher = null;
    protected float|int|null $discountedNetPrice = null;
    protected float|int|null $discountedNetPriceWithoutVoucher = null;
    protected float|int|null $grossPriceDiscountAmount = null;
    protected float|int|null $netPriceDiscountAmount = null;
    protected ?string $signedDiscount = null;
    protected float|int|null $vatDiscountAmount = null;
    protected ?Voucher $voucher = null;

    public function getDiscountCode(): ?string
    {
        return $this->discountCode;
    }

    public function setDiscountCode(?string $discountCode): void
    {
        $this->discountCode = $discountCode;
    }

    public function getDiscountExternalContext(): ?string
    {
        return $this->discountExternalContext;
    }

    public function setDiscountExternalContext(?string $discountExternalContext): void
    {
        $this->discountExternalContext = $discountExternalContext;
    }

    public function getDiscountId(): ?string
    {
        return $this->discountId;
    }

    public function setDiscountId(?string $discountId): void
    {
        $this->discountId = $discountId;
    }

    public function getDiscountLabel(): ?string
    {
        return $this->discountLabel;
    }

    public function setDiscountLabel(?string $discountLabel): void
    {
        $this->discountLabel = $discountLabel;
    }

    public function getDiscountRate(): float|int|null
    {
        return $this->discountRate;
    }

    public function setDiscountRate(float|int|null $discountRate): void
    {
        $this->discountRate = $discountRate;
    }

    public function getDiscountTestOrder(): ?bool
    {
        return $this->discountTestOrder;
    }

    public function setDiscountTestOrder(?bool $discountTestOrder): void
    {
        $this->discountTestOrder = $discountTestOrder;
    }

    public function getDiscountedGrossPrice(): float|int|null
    {
        return $this->discountedGrossPrice;
    }

    public function setDiscountedGrossPrice(float|int|null $discountedGrossPrice): void
    {
        $this->discountedGrossPrice = $discountedGrossPrice;
    }

    public function getDiscountedGrossPriceWithoutVoucher(): float|int|null
    {
        return $this->discountedGrossPriceWithoutVoucher;
    }

    public function setDiscountedGrossPriceWithoutVoucher(float|int|null $discountedGrossPriceWithoutVoucher): void
    {
        $this->discountedGrossPriceWithoutVoucher = $discountedGrossPriceWithoutVoucher;
    }

    public function getDiscountedNetPrice(): float|int|null
    {
        return $this->discountedNetPrice;
    }

    public function setDiscountedNetPrice(float|int|null $discountedNetPrice): void
    {
        $this->discountedNetPrice = $discountedNetPrice;
    }

    public function getDiscountedNetPriceWithoutVoucher(): float|int|null
    {
        return $this->discountedNetPriceWithoutVoucher;
    }

    public function setDiscountedNetPriceWithoutVoucher(float|int|null $discountedNetPriceWithoutVoucher): void
    {
        $this->discountedNetPriceWithoutVoucher = $discountedNetPriceWithoutVoucher;
    }

    public function getGrossPriceDiscountAmount(): float|int|null
    {
        return $this->grossPriceDiscountAmount;
    }

    public function setGrossPriceDiscountAmount(float|int|null $grossPriceDiscountAmount): void
    {
        $this->grossPriceDiscountAmount = $grossPriceDiscountAmount;
    }

    public function getNetPriceDiscountAmount(): float|int|null
    {
        return $this->netPriceDiscountAmount;
    }

    public function setNetPriceDiscountAmount(float|int|null $netPriceDiscountAmount): void
    {
        $this->netPriceDiscountAmount = $netPriceDiscountAmount;
    }

    public function getSignedDiscount(): ?string
    {
        return $this->signedDiscount;
    }

    public function setSignedDiscount(?string $signedDiscount): void
    {
        $this->signedDiscount = $signedDiscount;
    }

    public function getVatDiscountAmount(): float|int|null
    {
        return $this->vatDiscountAmount;
    }

    public function setVatDiscountAmount(float|int|null $vatDiscountAmount): void
    {
        $this->vatDiscountAmount = $vatDiscountAmount;
    }

    public function getVoucher(): ?Voucher
    {
        return $this->voucher;
    }

    public function setVoucher(?array $voucher): void
    {
        $this->voucher = null === $voucher ? null : new Voucher($voucher);
    }
}
