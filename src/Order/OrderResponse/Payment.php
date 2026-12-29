<?php

namespace Uru\NexWayDTO\Order\OrderResponse;

use Uru\NexWayDTO\BaseDtoResponse;

class Payment extends BaseDtoResponse
{
    protected ?bool $actionRequired = null;
    protected float|int|null $amount = null;
    protected ?string $asyncContext = null;
    protected ?bool $captured = null;
    protected ?int $delayToNotify = null;
    protected ?string $externalContext = null;
    protected ?string $informativeDPStatus = null;
    protected ?bool $informativeFraudCheck = null;
    protected ?bool $magicalCardDetected = null;
    protected ?string $mailPaymentConfirmationStatus = null;
    protected ?string $mailPaymentFailureStatus = null;
    protected ?string $methodId = null;
    protected ?string $methodType = null;
    protected ?string $onPaymentClickRedirectUrl = null;
    protected ?string $paymentId = null;
    protected ?string $paymentTypeId = null;
    protected ?string $previousOrderId = null;

    /** @var ProcessingEvent[] */
    protected array $processingEvent = [];
    protected ?string $proformaError = null;
    protected ?string $proformaId = null;
    protected ?string $refundStatus = null;

    /** @var Remitted[] */
    protected array $remitteds = [];
    protected ?string $replayedTransactionId = null;
    protected ?string $status = null;
    protected ?string $transactionId = null;
    protected int|string|null $transitionPaymentDate = null;
    protected ?string $provider = null;
    protected ?string $sessionId = null;
    protected ?array $lastError = null;

    public function getActionRequired(): ?bool
    {
        return $this->actionRequired;
    }

    public function setActionRequired(?bool $actionRequired): void
    {
        $this->actionRequired = $actionRequired;
    }

    public function getAmount(): float|int|null
    {
        return $this->amount;
    }

    public function setAmount(float|int|null $amount): void
    {
        $this->amount = $amount;
    }

    public function getAsyncContext(): ?string
    {
        return $this->asyncContext;
    }

    public function setAsyncContext(?string $asyncContext): void
    {
        $this->asyncContext = $asyncContext;
    }

    public function getCaptured(): ?bool
    {
        return $this->captured;
    }

    public function setCaptured(?bool $captured): void
    {
        $this->captured = $captured;
    }

    public function getDelayToNotify(): ?int
    {
        return $this->delayToNotify;
    }

    public function setDelayToNotify(?int $delayToNotify): void
    {
        $this->delayToNotify = $delayToNotify;
    }

    public function getExternalContext(): ?string
    {
        return $this->externalContext;
    }

    public function setExternalContext(?string $externalContext): void
    {
        $this->externalContext = $externalContext;
    }

    public function getInformativeDPStatus(): ?string
    {
        return $this->informativeDPStatus;
    }

    public function setInformativeDPStatus(?string $informativeDPStatus): void
    {
        $this->informativeDPStatus = $informativeDPStatus;
    }

    public function getInformativeFraudCheck(): ?bool
    {
        return $this->informativeFraudCheck;
    }

    public function setInformativeFraudCheck(?bool $informativeFraudCheck): void
    {
        $this->informativeFraudCheck = $informativeFraudCheck;
    }

    public function getMagicalCardDetected(): ?bool
    {
        return $this->magicalCardDetected;
    }

    public function setMagicalCardDetected(?bool $magicalCardDetected): void
    {
        $this->magicalCardDetected = $magicalCardDetected;
    }

    public function getMailPaymentConfirmationStatus(): ?string
    {
        return $this->mailPaymentConfirmationStatus;
    }

    public function setMailPaymentConfirmationStatus(?string $mailPaymentConfirmationStatus): void
    {
        $this->mailPaymentConfirmationStatus = $mailPaymentConfirmationStatus;
    }

    public function getMailPaymentFailureStatus(): ?string
    {
        return $this->mailPaymentFailureStatus;
    }

    public function setMailPaymentFailureStatus(?string $mailPaymentFailureStatus): void
    {
        $this->mailPaymentFailureStatus = $mailPaymentFailureStatus;
    }

    public function getMethodId(): ?string
    {
        return $this->methodId;
    }

    public function setMethodId(?string $methodId): void
    {
        $this->methodId = $methodId;
    }

    public function getMethodType(): ?string
    {
        return $this->methodType;
    }

    public function setMethodType(?string $methodType): void
    {
        $this->methodType = $methodType;
    }

    public function getOnPaymentClickRedirectUrl(): ?string
    {
        return $this->onPaymentClickRedirectUrl;
    }

    public function setOnPaymentClickRedirectUrl(?string $onPaymentClickRedirectUrl): void
    {
        $this->onPaymentClickRedirectUrl = $onPaymentClickRedirectUrl;
    }

    public function getPaymentId(): ?string
    {
        return $this->paymentId;
    }

    public function setPaymentId(?string $paymentId): void
    {
        $this->paymentId = $paymentId;
    }

    public function getPaymentTypeId(): ?string
    {
        return $this->paymentTypeId;
    }

    public function setPaymentTypeId(?string $paymentTypeId): void
    {
        $this->paymentTypeId = $paymentTypeId;
    }

    public function getPreviousOrderId(): ?string
    {
        return $this->previousOrderId;
    }

    public function setPreviousOrderId(?string $previousOrderId): void
    {
        $this->previousOrderId = $previousOrderId;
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

    public function getProformaError(): ?string
    {
        return $this->proformaError;
    }

    public function setProformaError(?string $proformaError): void
    {
        $this->proformaError = $proformaError;
    }

    public function getProformaId(): ?string
    {
        return $this->proformaId;
    }

    public function setProformaId(?string $proformaId): void
    {
        $this->proformaId = $proformaId;
    }

    public function getRefundStatus(): ?string
    {
        return $this->refundStatus;
    }

    public function setRefundStatus(?string $refundStatus): void
    {
        $this->refundStatus = $refundStatus;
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

    public function getReplayedTransactionId(): ?string
    {
        return $this->replayedTransactionId;
    }

    public function setReplayedTransactionId(?string $replayedTransactionId): void
    {
        $this->replayedTransactionId = $replayedTransactionId;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): void
    {
        $this->status = $status;
    }

    public function getTransactionId(): ?string
    {
        return $this->transactionId;
    }

    public function setTransactionId(?string $transactionId): void
    {
        $this->transactionId = $transactionId;
    }

    public function getTransitionPaymentDate(): int|string|null
    {
        return $this->transitionPaymentDate;
    }

    public function setTransitionPaymentDate(int|string|null $transitionPaymentDate): void
    {
        $this->transitionPaymentDate = $transitionPaymentDate;
    }

    public function getProvider(): ?string
    {
        return $this->provider;
    }

    public function setProvider(?string $provider): void
    {
        $this->provider = $provider;
    }

    public function getSessionId(): ?string
    {
        return $this->sessionId;
    }

    public function setSessionId(?string $sessionId): void
    {
        $this->sessionId = $sessionId;
    }

    public function getLastError(): ?array
    {
        return $this->lastError;
    }

    public function setLastError(?array $lastError): void
    {
        $this->lastError = $lastError;
    }
}
