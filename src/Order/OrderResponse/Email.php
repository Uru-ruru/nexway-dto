<?php

namespace Uru\NexWayDTO\Order\OrderResponse;

use Uru\NexWayDTO\BaseDtoResponse;

class Email extends BaseDtoResponse
{
    protected ?int $createDate = null;
    protected ?string $emailId = null;
    protected ?string $message = null;
    protected ?string $paymentId = null;
    protected ?string $preorderProductId = null;
    protected ?string $recipient = null;
    protected ?string $templateDefinitionName = null;
    protected ?string $templateName = null;

    public function getCreateDate(): ?int
    {
        return $this->createDate;
    }

    public function setCreateDate(?int $createDate): void
    {
        $this->createDate = $createDate;
    }

    public function getEmailId(): ?string
    {
        return $this->emailId;
    }

    public function setEmailId(?string $emailId): void
    {
        $this->emailId = $emailId;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function setMessage(?string $message): void
    {
        $this->message = $message;
    }

    public function getPaymentId(): ?string
    {
        return $this->paymentId;
    }

    public function setPaymentId(?string $paymentId): void
    {
        $this->paymentId = $paymentId;
    }

    public function getPreorderProductId(): ?string
    {
        return $this->preorderProductId;
    }

    public function setPreorderProductId(?string $preorderProductId): void
    {
        $this->preorderProductId = $preorderProductId;
    }

    public function getRecipient(): ?string
    {
        return $this->recipient;
    }

    public function setRecipient(?string $recipient): void
    {
        $this->recipient = $recipient;
    }

    public function getTemplateDefinitionName(): ?string
    {
        return $this->templateDefinitionName;
    }

    public function setTemplateDefinitionName(?string $templateDefinitionName): void
    {
        $this->templateDefinitionName = $templateDefinitionName;
    }

    public function getTemplateName(): ?string
    {
        return $this->templateName;
    }

    public function setTemplateName(?string $templateName): void
    {
        $this->templateName = $templateName;
    }
}
