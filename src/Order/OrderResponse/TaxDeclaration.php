<?php

namespace Uru\NexWayDTO\Order\OrderResponse;

use Uru\NexWayDTO\BaseDtoResponse;

class TaxDeclaration extends BaseDtoResponse
{
    /** @var array<string, string> */
    protected array $additionalProperties = [];
    protected ?string $broker = null;
    protected ?string $refundStatus = null;
    protected ?string $refundTransactionId = null;
    protected ?string $status = null;
    protected ?string $transactionId = null;
    protected ?string $receiptStatus = null;

    /** @var TaxTransaction[] */
    protected array $taxTransactions = [];

    /** @return array<string, string> */
    public function getAdditionalProperties(): array
    {
        return $this->additionalProperties;
    }

    public function setAdditionalProperties(?array $additionalProperties): void
    {
        $this->additionalProperties = $additionalProperties ?? [];
    }

    public function getBroker(): ?string
    {
        return $this->broker;
    }

    public function setBroker(?string $broker): void
    {
        $this->broker = $broker;
    }

    public function getRefundStatus(): ?string
    {
        return $this->refundStatus;
    }

    public function setRefundStatus(?string $refundStatus): void
    {
        $this->refundStatus = $refundStatus;
    }

    public function getRefundTransactionId(): ?string
    {
        return $this->refundTransactionId;
    }

    public function setRefundTransactionId(?string $refundTransactionId): void
    {
        $this->refundTransactionId = $refundTransactionId;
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

    public function getReceiptStatus(): ?string
    {
        return $this->receiptStatus;
    }

    public function setReceiptStatus(?string $receiptStatus): void
    {
        $this->receiptStatus = $receiptStatus;
    }

    /** @return TaxTransaction[] */
    public function getTaxTransactions(): array
    {
        return $this->taxTransactions;
    }

    public function setTaxTransactions(?array $taxTransactions): void
    {
        $items = [];
        foreach ($taxTransactions ?? [] as $transaction) {
            $items[] = new TaxTransaction($transaction);
        }
        $this->taxTransactions = $items;
    }
}
