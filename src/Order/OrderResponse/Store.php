<?php

namespace Uru\NexWayDTO\Order\OrderResponse;

use Uru\NexWayDTO\BaseDtoResponse;

class Store extends BaseDtoResponse
{
    protected ?bool $allowOrderDetailsOnCheckoutConfirmation = null;
    protected ?bool $allowQuotes = null;
    protected ?string $bannerInvoice = null;
    protected ?string $bannerOrderConfEmail = null;
    protected ?string $id = null;
    protected ?int $multiplePaymentsValidityDuration = null;
    protected ?string $name = null;
    protected ?int $quoteSubscriptionValidityDuration = null;
    protected ?int $quoteValidityDuration = null;
    protected ?int $retryPaymentValidityDuration = null;

    /** @var Route[] */
    protected array $routes = [];
    protected ?bool $sendAlternativeCommunicationsForSubscriptionWithNonRecurringPayment = null;
    protected ?bool $sendPrebillingWithExpectedErrorEmails = null;
    protected ?bool $usePaymentPreAuthorization = null;

    public function getAllowOrderDetailsOnCheckoutConfirmation(): ?bool
    {
        return $this->allowOrderDetailsOnCheckoutConfirmation;
    }

    public function setAllowOrderDetailsOnCheckoutConfirmation(?bool $value): void
    {
        $this->allowOrderDetailsOnCheckoutConfirmation = $value;
    }

    public function getAllowQuotes(): ?bool
    {
        return $this->allowQuotes;
    }

    public function setAllowQuotes(?bool $allowQuotes): void
    {
        $this->allowQuotes = $allowQuotes;
    }

    public function getBannerInvoice(): ?string
    {
        return $this->bannerInvoice;
    }

    public function setBannerInvoice(?string $bannerInvoice): void
    {
        $this->bannerInvoice = $bannerInvoice;
    }

    public function getBannerOrderConfEmail(): ?string
    {
        return $this->bannerOrderConfEmail;
    }

    public function setBannerOrderConfEmail(?string $bannerOrderConfEmail): void
    {
        $this->bannerOrderConfEmail = $bannerOrderConfEmail;
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getMultiplePaymentsValidityDuration(): ?int
    {
        return $this->multiplePaymentsValidityDuration;
    }

    public function setMultiplePaymentsValidityDuration(?int $multiplePaymentsValidityDuration): void
    {
        $this->multiplePaymentsValidityDuration = $multiplePaymentsValidityDuration;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getQuoteSubscriptionValidityDuration(): ?int
    {
        return $this->quoteSubscriptionValidityDuration;
    }

    public function setQuoteSubscriptionValidityDuration(?int $quoteSubscriptionValidityDuration): void
    {
        $this->quoteSubscriptionValidityDuration = $quoteSubscriptionValidityDuration;
    }

    public function getQuoteValidityDuration(): ?int
    {
        return $this->quoteValidityDuration;
    }

    public function setQuoteValidityDuration(?int $quoteValidityDuration): void
    {
        $this->quoteValidityDuration = $quoteValidityDuration;
    }

    public function getRetryPaymentValidityDuration(): ?int
    {
        return $this->retryPaymentValidityDuration;
    }

    public function setRetryPaymentValidityDuration(?int $retryPaymentValidityDuration): void
    {
        $this->retryPaymentValidityDuration = $retryPaymentValidityDuration;
    }

    /** @return Route[] */
    public function getRoutes(): array
    {
        return $this->routes;
    }

    public function setRoutes(?array $routes): void
    {
        $items = [];
        foreach ($routes ?? [] as $route) {
            $items[] = new Route($route);
        }
        $this->routes = $items;
    }

    public function getSendAlternativeCommunicationsForSubscriptionWithNonRecurringPayment(): ?bool
    {
        return $this->sendAlternativeCommunicationsForSubscriptionWithNonRecurringPayment;
    }

    public function setSendAlternativeCommunicationsForSubscriptionWithNonRecurringPayment(?bool $value): void
    {
        $this->sendAlternativeCommunicationsForSubscriptionWithNonRecurringPayment = $value;
    }

    public function getSendPrebillingWithExpectedErrorEmails(): ?bool
    {
        return $this->sendPrebillingWithExpectedErrorEmails;
    }

    public function setSendPrebillingWithExpectedErrorEmails(?bool $value): void
    {
        $this->sendPrebillingWithExpectedErrorEmails = $value;
    }

    public function getUsePaymentPreAuthorization(): ?bool
    {
        return $this->usePaymentPreAuthorization;
    }

    public function setUsePaymentPreAuthorization(?bool $usePaymentPreAuthorization): void
    {
        $this->usePaymentPreAuthorization = $usePaymentPreAuthorization;
    }
}
