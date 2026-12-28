<?php

namespace Uru\NexWayDTO\Order;

use Uru\NexWayDTO\BaseDtoResponse;
use Uru\NexWayDTO\Order\OrderResponse\ConsentFlags;
use Uru\NexWayDTO\Order\OrderResponse\CreditNote;
use Uru\NexWayDTO\Order\OrderResponse\Currency;
use Uru\NexWayDTO\Order\OrderResponse\Customer;
use Uru\NexWayDTO\Order\OrderResponse\Email;
use Uru\NexWayDTO\Order\OrderResponse\EndUser;
use Uru\NexWayDTO\Order\OrderResponse\FullPrice;
use Uru\NexWayDTO\Order\OrderResponse\Invoice;
use Uru\NexWayDTO\Order\OrderResponse\LineItem;
use Uru\NexWayDTO\Order\OrderResponse\Payment;
use Uru\NexWayDTO\Order\OrderResponse\ProcessingEvent;
use Uru\NexWayDTO\Order\OrderResponse\Remitted;
use Uru\NexWayDTO\Order\OrderResponse\Store;
use Uru\NexWayDTO\Order\OrderResponse\TaxDeclaration;
use Uru\NexWayDTO\Order\OrderResponse\TaxType;
use Uru\NexWayDTO\Order\OrderResponse\Warning;

class OrderResponse extends BaseDtoResponse
{
    protected ?string $billingPlanId = null;
    protected ?string $billingPlanPeriod = null;
    protected ?string $cartId = null;
    protected ?string $cartIp = null;
    protected ?string $catalogId = null;
    protected ?string $consentId = null;
    protected ?string $customerName = null;
    protected ?string $endUserIp = null;
    protected ?string $externalContext = null;
    protected ?string $generationId = null;
    protected ?string $lastUpdateReason = null;
    protected ?string $layout = null;
    protected ?string $layoutName = null;
    protected ?string $modelVersion = null;
    protected ?string $offerSubSource = null;
    protected ?string $onPaymentClickRedirectUrl = null;
    protected ?string $originalId = null;
    protected ?string $parentOrderId = null;
    protected ?string $price = null;
    protected ?string $salesFlag = null;
    protected ?string $scenario = null;
    protected ?string $source = null;
    protected ?string $storeHostname = null;
    protected ?string $subscriptionSubSource = null;
    protected ?string $subsidiaryId = null;
    protected ?string $taxTransactionId = null;

    protected ?string $avaTaxStatus = null;
    protected ?string $electronicInvoiceStatus = null;
    protected ?string $emailCancellationStatus = null;
    protected ?string $emailConfirmationStatus = null;
    protected ?string $endUserCreationStatus = null;
    protected ?string $fulfillmentStatus = null;
    protected ?string $fullCreditNoteStatus = null;
    protected ?string $invoiceStatus = null;
    protected ?string $lifeCycleStatus = null;
    protected ?string $paymentStatus = null;
    protected ?string $prebillingStatus = null;
    protected ?string $registerPaymentMethodStatus = null;
    protected ?string $status = null;
    protected ?string $subscriptionStatus = null;
    protected ?string $preAuthorizedPaymentStatus = null;

    /** @var string[] */
    protected array $geoZones = [];

    /** @var string[] */
    protected array $marketingCampaignNames = [];

    /** @var string[] */
    protected array $salesFlags = [];

    protected ?bool $allowPaymentMethodRegistration = null;
    protected ?bool $paymentDeadlineReached = null;
    protected ?bool $paymentOfflineReminderSent = null;
    protected ?bool $promoteOneClickPayment = null;
    protected ?bool $subscriptionLayout = null;
    protected ?bool $testOrder = null;
    protected ?bool $eligibleForWithdrawal = null;
    protected ?bool $selfRenew = null;
    protected ?bool $skipPrebillingEmail = null;

    protected ?int $cancelPeriod = null;
    protected ?int $dbVersion = null;
    protected ?int $maxPaymentsParts = null;
    protected ?int $numberOfInstallments = null;
    protected ?int $paymentDeadline = null;
    protected float|int|null $minPartialPaymentAmount = null;
    protected float|int|null $remainingTotalAmount = null;
    protected float|int|null $totalAmount = null;
    protected float|int|null $vatRate = null;
    protected int|string|null $createDate = null;
    protected int|string|null $updateDate = null;
    protected ?string $creditNoteDate = null;

    /** @var Email[] */
    protected array $emails = [];

    protected ?ConsentFlags $consentFlags = null;
    protected ?TaxDeclaration $taxDeclaration = null;

    /** @var TaxType[] */
    protected array $taxTypes = [];

    /** @var Warning[] */
    protected array $warnings = [];

    protected ?string $id = null;
    protected ?string $subscriptionId = null;
    protected Currency|string|null $currency = null;
    protected ?EndUser $endUser = null;
    protected ?FullPrice $fullTotalAmount = null;
    protected ?Customer $customer = null;
    protected ?Store $store = null;
    protected ?Payment $payment = null;

    /** @var Payment[] */
    protected array $payments = [];

    /** @var Remitted[] */
    protected array $remitteds = [];
    protected ?Invoice $invoice = null;

    /** @var CreditNote[] */
    protected array $creditNotes = [];

    /** @var LineItem[] */
    protected array $lineItems = [];

    /** @var ProcessingEvent[] */
    protected array $processingEvent = [];

    public function getBillingPlanId(): ?string
    {
        return $this->billingPlanId;
    }

    public function setBillingPlanId(?string $billingPlanId): void
    {
        $this->billingPlanId = $billingPlanId;
    }

    public function getBillingPlanPeriod(): ?string
    {
        return $this->billingPlanPeriod;
    }

    public function setBillingPlanPeriod(?string $billingPlanPeriod): void
    {
        $this->billingPlanPeriod = $billingPlanPeriod;
    }

    public function getCartId(): ?string
    {
        return $this->cartId;
    }

    public function setCartId(?string $cartId): void
    {
        $this->cartId = $cartId;
    }

    public function getCartIp(): ?string
    {
        return $this->cartIp;
    }

    public function setCartIp(?string $cartIp): void
    {
        $this->cartIp = $cartIp;
    }

    public function getCatalogId(): ?string
    {
        return $this->catalogId;
    }

    public function setCatalogId(?string $catalogId): void
    {
        $this->catalogId = $catalogId;
    }

    public function getConsentId(): ?string
    {
        return $this->consentId;
    }

    public function setConsentId(?string $consentId): void
    {
        $this->consentId = $consentId;
    }

    public function getCustomerName(): ?string
    {
        return $this->customerName;
    }

    public function setCustomerName(?string $customerName): void
    {
        $this->customerName = $customerName;
    }

    public function getEndUserIp(): ?string
    {
        return $this->endUserIp;
    }

    public function setEndUserIp(?string $endUserIp): void
    {
        $this->endUserIp = $endUserIp;
    }

    public function getExternalContext(): ?string
    {
        return $this->externalContext;
    }

    public function setExternalContext(?string $externalContext): void
    {
        $this->externalContext = $externalContext;
    }

    public function getGenerationId(): ?string
    {
        return $this->generationId;
    }

    public function setGenerationId(?string $generationId): void
    {
        $this->generationId = $generationId;
    }

    public function getLastUpdateReason(): ?string
    {
        return $this->lastUpdateReason;
    }

    public function setLastUpdateReason(?string $lastUpdateReason): void
    {
        $this->lastUpdateReason = $lastUpdateReason;
    }

    public function getLayout(): ?string
    {
        return $this->layout;
    }

    public function setLayout(?string $layout): void
    {
        $this->layout = $layout;
    }

    public function getLayoutName(): ?string
    {
        return $this->layoutName;
    }

    public function setLayoutName(?string $layoutName): void
    {
        $this->layoutName = $layoutName;
    }

    public function getModelVersion(): ?string
    {
        return $this->modelVersion;
    }

    public function setModelVersion(?string $modelVersion): void
    {
        $this->modelVersion = $modelVersion;
    }

    public function getOfferSubSource(): ?string
    {
        return $this->offerSubSource;
    }

    public function setOfferSubSource(?string $offerSubSource): void
    {
        $this->offerSubSource = $offerSubSource;
    }

    public function getOnPaymentClickRedirectUrl(): ?string
    {
        return $this->onPaymentClickRedirectUrl;
    }

    public function setOnPaymentClickRedirectUrl(?string $onPaymentClickRedirectUrl): void
    {
        $this->onPaymentClickRedirectUrl = $onPaymentClickRedirectUrl;
    }

    public function getOriginalId(): ?string
    {
        return $this->originalId;
    }

    public function setOriginalId(?string $originalId): void
    {
        $this->originalId = $originalId;
    }

    public function getParentOrderId(): ?string
    {
        return $this->parentOrderId;
    }

    public function setParentOrderId(?string $parentOrderId): void
    {
        $this->parentOrderId = $parentOrderId;
    }

    public function getPrice(): ?string
    {
        return $this->price;
    }

    public function setPrice(?string $price): void
    {
        $this->price = $price;
    }

    public function getSalesFlag(): ?string
    {
        return $this->salesFlag;
    }

    public function setSalesFlag(?string $salesFlag): void
    {
        $this->salesFlag = $salesFlag;
    }

    public function getScenario(): ?string
    {
        return $this->scenario;
    }

    public function setScenario(?string $scenario): void
    {
        $this->scenario = $scenario;
    }

    public function getSource(): ?string
    {
        return $this->source;
    }

    public function setSource(?string $source): void
    {
        $this->source = $source;
    }

    public function getStoreHostname(): ?string
    {
        return $this->storeHostname;
    }

    public function setStoreHostname(?string $storeHostname): void
    {
        $this->storeHostname = $storeHostname;
    }

    public function getSubscriptionSubSource(): ?string
    {
        return $this->subscriptionSubSource;
    }

    public function setSubscriptionSubSource(?string $subscriptionSubSource): void
    {
        $this->subscriptionSubSource = $subscriptionSubSource;
    }

    public function getSubsidiaryId(): ?string
    {
        return $this->subsidiaryId;
    }

    public function setSubsidiaryId(?string $subsidiaryId): void
    {
        $this->subsidiaryId = $subsidiaryId;
    }

    public function getTaxTransactionId(): ?string
    {
        return $this->taxTransactionId;
    }

    public function setTaxTransactionId(?string $taxTransactionId): void
    {
        $this->taxTransactionId = $taxTransactionId;
    }

    public function getAvaTaxStatus(): ?string
    {
        return $this->avaTaxStatus;
    }

    public function setAvaTaxStatus(?string $avaTaxStatus): void
    {
        $this->avaTaxStatus = $avaTaxStatus;
    }

    public function getElectronicInvoiceStatus(): ?string
    {
        return $this->electronicInvoiceStatus;
    }

    public function setElectronicInvoiceStatus(?string $electronicInvoiceStatus): void
    {
        $this->electronicInvoiceStatus = $electronicInvoiceStatus;
    }

    public function getEmailCancellationStatus(): ?string
    {
        return $this->emailCancellationStatus;
    }

    public function setEmailCancellationStatus(?string $emailCancellationStatus): void
    {
        $this->emailCancellationStatus = $emailCancellationStatus;
    }

    public function getEmailConfirmationStatus(): ?string
    {
        return $this->emailConfirmationStatus;
    }

    public function setEmailConfirmationStatus(?string $emailConfirmationStatus): void
    {
        $this->emailConfirmationStatus = $emailConfirmationStatus;
    }

    public function getEndUserCreationStatus(): ?string
    {
        return $this->endUserCreationStatus;
    }

    public function setEndUserCreationStatus(?string $endUserCreationStatus): void
    {
        $this->endUserCreationStatus = $endUserCreationStatus;
    }

    public function getFulfillmentStatus(): ?string
    {
        return $this->fulfillmentStatus;
    }

    public function setFulfillmentStatus(?string $fulfillmentStatus): void
    {
        $this->fulfillmentStatus = $fulfillmentStatus;
    }

    public function getFullCreditNoteStatus(): ?string
    {
        return $this->fullCreditNoteStatus;
    }

    public function setFullCreditNoteStatus(?string $fullCreditNoteStatus): void
    {
        $this->fullCreditNoteStatus = $fullCreditNoteStatus;
    }

    public function getInvoiceStatus(): ?string
    {
        return $this->invoiceStatus;
    }

    public function setInvoiceStatus(?string $invoiceStatus): void
    {
        $this->invoiceStatus = $invoiceStatus;
    }

    public function getLifeCycleStatus(): ?string
    {
        return $this->lifeCycleStatus;
    }

    public function setLifeCycleStatus(?string $lifeCycleStatus): void
    {
        $this->lifeCycleStatus = $lifeCycleStatus;
    }

    public function getPaymentStatus(): ?string
    {
        return $this->paymentStatus;
    }

    public function setPaymentStatus(?string $paymentStatus): void
    {
        $this->paymentStatus = $paymentStatus;
    }

    public function getPrebillingStatus(): ?string
    {
        return $this->prebillingStatus;
    }

    public function setPrebillingStatus(?string $prebillingStatus): void
    {
        $this->prebillingStatus = $prebillingStatus;
    }

    public function getRegisterPaymentMethodStatus(): ?string
    {
        return $this->registerPaymentMethodStatus;
    }

    public function setRegisterPaymentMethodStatus(?string $registerPaymentMethodStatus): void
    {
        $this->registerPaymentMethodStatus = $registerPaymentMethodStatus;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): void
    {
        $this->status = $status;
    }

    public function getSubscriptionStatus(): ?string
    {
        return $this->subscriptionStatus;
    }

    public function setSubscriptionStatus(?string $subscriptionStatus): void
    {
        $this->subscriptionStatus = $subscriptionStatus;
    }

    public function getPreAuthorizedPaymentStatus(): ?string
    {
        return $this->preAuthorizedPaymentStatus;
    }

    public function setPreAuthorizedPaymentStatus(?string $preAuthorizedPaymentStatus): void
    {
        $this->preAuthorizedPaymentStatus = $preAuthorizedPaymentStatus;
    }

    /** @return string[] */
    public function getGeoZones(): array
    {
        return $this->geoZones;
    }

    public function setGeoZones(?array $geoZones): void
    {
        $this->geoZones = $geoZones ?? [];
    }

    /** @return string[] */
    public function getMarketingCampaignNames(): array
    {
        return $this->marketingCampaignNames;
    }

    public function setMarketingCampaignNames(?array $marketingCampaignNames): void
    {
        $this->marketingCampaignNames = $marketingCampaignNames ?? [];
    }

    /** @return string[] */
    public function getSalesFlags(): array
    {
        return $this->salesFlags;
    }

    public function setSalesFlags(?array $salesFlags): void
    {
        $this->salesFlags = $salesFlags ?? [];
    }

    public function getAllowPaymentMethodRegistration(): ?bool
    {
        return $this->allowPaymentMethodRegistration;
    }

    public function setAllowPaymentMethodRegistration(?bool $allowPaymentMethodRegistration): void
    {
        $this->allowPaymentMethodRegistration = $allowPaymentMethodRegistration;
    }

    public function getPaymentDeadlineReached(): ?bool
    {
        return $this->paymentDeadlineReached;
    }

    public function setPaymentDeadlineReached(?bool $paymentDeadlineReached): void
    {
        $this->paymentDeadlineReached = $paymentDeadlineReached;
    }

    public function getPaymentOfflineReminderSent(): ?bool
    {
        return $this->paymentOfflineReminderSent;
    }

    public function setPaymentOfflineReminderSent(?bool $paymentOfflineReminderSent): void
    {
        $this->paymentOfflineReminderSent = $paymentOfflineReminderSent;
    }

    public function getPromoteOneClickPayment(): ?bool
    {
        return $this->promoteOneClickPayment;
    }

    public function setPromoteOneClickPayment(?bool $promoteOneClickPayment): void
    {
        $this->promoteOneClickPayment = $promoteOneClickPayment;
    }

    public function getSubscriptionLayout(): ?bool
    {
        return $this->subscriptionLayout;
    }

    public function setSubscriptionLayout(?bool $subscriptionLayout): void
    {
        $this->subscriptionLayout = $subscriptionLayout;
    }

    public function getTestOrder(): ?bool
    {
        return $this->testOrder;
    }

    public function setTestOrder(?bool $testOrder): void
    {
        $this->testOrder = $testOrder;
    }

    public function getEligibleForWithdrawal(): ?bool
    {
        return $this->eligibleForWithdrawal;
    }

    public function setEligibleForWithdrawal(?bool $eligibleForWithdrawal): void
    {
        $this->eligibleForWithdrawal = $eligibleForWithdrawal;
    }

    public function getSelfRenew(): ?bool
    {
        return $this->selfRenew;
    }

    public function setSelfRenew(?bool $selfRenew): void
    {
        $this->selfRenew = $selfRenew;
    }

    public function getSkipPrebillingEmail(): ?bool
    {
        return $this->skipPrebillingEmail;
    }

    public function setSkipPrebillingEmail(?bool $skipPrebillingEmail): void
    {
        $this->skipPrebillingEmail = $skipPrebillingEmail;
    }

    public function getCancelPeriod(): ?int
    {
        return $this->cancelPeriod;
    }

    public function setCancelPeriod(?int $cancelPeriod): void
    {
        $this->cancelPeriod = $cancelPeriod;
    }

    public function getDbVersion(): ?int
    {
        return $this->dbVersion;
    }

    public function setDbVersion(?int $dbVersion): void
    {
        $this->dbVersion = $dbVersion;
    }

    public function getMaxPaymentsParts(): ?int
    {
        return $this->maxPaymentsParts;
    }

    public function setMaxPaymentsParts(?int $maxPaymentsParts): void
    {
        $this->maxPaymentsParts = $maxPaymentsParts;
    }

    public function getNumberOfInstallments(): ?int
    {
        return $this->numberOfInstallments;
    }

    public function setNumberOfInstallments(?int $numberOfInstallments): void
    {
        $this->numberOfInstallments = $numberOfInstallments;
    }

    public function getPaymentDeadline(): ?int
    {
        return $this->paymentDeadline;
    }

    public function setPaymentDeadline(?int $paymentDeadline): void
    {
        $this->paymentDeadline = $paymentDeadline;
    }

    public function getMinPartialPaymentAmount(): float|int|null
    {
        return $this->minPartialPaymentAmount;
    }

    public function setMinPartialPaymentAmount(float|int|null $minPartialPaymentAmount): void
    {
        $this->minPartialPaymentAmount = $minPartialPaymentAmount;
    }

    public function getRemainingTotalAmount(): float|int|null
    {
        return $this->remainingTotalAmount;
    }

    public function setRemainingTotalAmount(float|int|null $remainingTotalAmount): void
    {
        $this->remainingTotalAmount = $remainingTotalAmount;
    }

    public function getTotalAmount(): float|int|null
    {
        return $this->totalAmount;
    }

    public function setTotalAmount(float|int|null $totalAmount): void
    {
        $this->totalAmount = $totalAmount;
    }

    public function getVatRate(): float|int|null
    {
        return $this->vatRate;
    }

    public function setVatRate(float|int|null $vatRate): void
    {
        $this->vatRate = $vatRate;
    }

    public function getCreateDate(): int|string|null
    {
        return $this->createDate;
    }

    public function setCreateDate(int|string|null $createDate): void
    {
        $this->createDate = $createDate;
    }

    public function getUpdateDate(): int|string|null
    {
        return $this->updateDate;
    }

    public function setUpdateDate(int|string|null $updateDate): void
    {
        $this->updateDate = $updateDate;
    }

    public function getCreditNoteDate(): ?string
    {
        return $this->creditNoteDate;
    }

    public function setCreditNoteDate(?string $creditNoteDate): void
    {
        $this->creditNoteDate = $creditNoteDate;
    }

    /** @return Email[] */
    public function getEmails(): array
    {
        return $this->emails;
    }

    public function setEmails(?array $emails): void
    {
        $items = [];
        foreach ($emails ?? [] as $email) {
            $items[] = new Email($email);
        }
        $this->emails = $items;
    }

    public function getConsentFlags(): ?ConsentFlags
    {
        return $this->consentFlags;
    }

    public function setConsentFlags(?array $consentFlags): void
    {
        $this->consentFlags = null === $consentFlags ? null : new ConsentFlags($consentFlags);
    }

    public function getTaxDeclaration(): ?TaxDeclaration
    {
        return $this->taxDeclaration;
    }

    public function setTaxDeclaration(?array $taxDeclaration): void
    {
        $this->taxDeclaration = null === $taxDeclaration ? null : new TaxDeclaration($taxDeclaration);
    }

    /** @return TaxType[] */
    public function getTaxTypes(): array
    {
        return $this->taxTypes;
    }

    public function setTaxTypes(?array $taxTypes): void
    {
        $items = [];
        foreach ($taxTypes ?? [] as $taxType) {
            $items[] = new TaxType($taxType);
        }
        $this->taxTypes = $items;
    }

    /** @return Warning[] */
    public function getWarnings(): array
    {
        return $this->warnings;
    }

    public function setWarnings(?array $warnings): void
    {
        $items = [];
        foreach ($warnings ?? [] as $warning) {
            $items[] = new Warning($warning);
        }
        $this->warnings = $items;
    }

    public function getPayment(): ?Payment
    {
        return $this->payment;
    }

    public function setPayment(?array $payment): void
    {
        $this->payment = null === $payment ? null : new Payment($payment);
    }

    /** @return Payment[] */
    public function getPayments(): array
    {
        return $this->payments;
    }

    public function setPayments(?array $payments): void
    {
        $items = [];
        foreach ($payments ?? [] as $payment) {
            $items[] = new Payment($payment);
        }
        $this->payments = $items;
    }

    /** @return Remitted[] */
    public function getRemitteds(): array
    {
        return $this->remitteds;
    }

    public function setRemitteds(?array $remitteds): void
    {
        $items = [];
        foreach ($remitteds ?? [] as $remitted) {
            $items[] = new Remitted($remitted);
        }
        $this->remitteds = $items;
    }

    public function getInvoice(): ?Invoice
    {
        return $this->invoice;
    }

    public function setInvoice(?array $invoice): void
    {
        $this->invoice = null === $invoice ? null : new Invoice($invoice);
    }

    /** @return CreditNote[] */
    public function getCreditNotes(): array
    {
        return $this->creditNotes;
    }

    public function setCreditNotes(?array $creditNotes): void
    {
        $items = [];
        foreach ($creditNotes ?? [] as $creditNote) {
            $items[] = new CreditNote($creditNote);
        }
        $this->creditNotes = $items;
    }

    public function getStore(): ?Store
    {
        return $this->store;
    }

    public function setStore(?array $store): void
    {
        $this->store = null === $store ? null : new Store($store);
    }

    public function getCustomer(): ?Customer
    {
        return $this->customer;
    }

    public function setCustomer(?array $customer): void
    {
        $this->customer = null === $customer ? null : new Customer($customer);
    }

    public function getEndUser(): ?EndUser
    {
        return $this->endUser;
    }

    public function setEndUser(?array $endUser): void
    {
        $this->endUser = null === $endUser ? null : new EndUser($endUser);
    }

    public function getFullTotalAmount(): ?FullPrice
    {
        return $this->fullTotalAmount;
    }

    public function setFullTotalAmount(?array $fullTotalAmount): void
    {
        $this->fullTotalAmount = null === $fullTotalAmount ? null : new FullPrice($fullTotalAmount);
    }

    /** @return ProcessingEvent[] */
    public function getProcessingEvent(): array
    {
        return $this->processingEvent;
    }

    public function setProcessingEvent(?array $processingEvent): void
    {
        $events = [];
        foreach ($processingEvent ?? [] as $event) {
            $events[] = new ProcessingEvent($event);
        }
        $this->processingEvent = $events;
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getSubscriptionId(): ?string
    {
        return $this->subscriptionId;
    }

    public function setSubscriptionId(?string $subscriptionId): void
    {
        $this->subscriptionId = $subscriptionId;
    }

    public function getCurrency(): Currency|string|null
    {
        return $this->currency;
    }

    public function setCurrency(array|Currency|string|null $currency): void
    {
        $this->currency = is_array($currency) ? new Currency($currency) : $currency;
    }

    /** @return LineItem[] */
    public function getLineItems(): array
    {
        return $this->lineItems;
    }

    public function setLineItems(?array $lineItems): void
    {
        $items = [];
        foreach ($lineItems ?? [] as $lineItem) {
            $items[] = new LineItem($lineItem);
        }
        $this->lineItems = $items;
    }
}
