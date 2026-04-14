<?php

namespace BetoCampoy\Champs\Certificate\ValueObject;

final class CertificatePayload
{
    public function __construct(
        private readonly string $originalFilename,
        private readonly string $rawContent,
        private readonly string $decodedContent,
        private readonly string $password,
        private readonly ?string $serialNumber,
        private readonly ?string $document,
        private readonly ?string $ownerName,
        private readonly ?string $issuer,
        private readonly ?string $subject,
        private readonly ?\DateTimeImmutable $validFrom,
        private readonly ?\DateTimeImmutable $validTo,
        private readonly array $metadata = [],
    ) {
    }

    public function getOriginalFilename(): string
    {
        return $this->originalFilename;
    }

    public function getRawContent(): string
    {
        return $this->rawContent;
    }

    public function getDecodedContent(): string
    {
        return $this->decodedContent;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function getSerialNumber(): ?string
    {
        return $this->serialNumber;
    }

    public function getDocument(): ?string
    {
        return $this->document;
    }

    public function getOwnerName(): ?string
    {
        return $this->ownerName;
    }

    public function getIssuer(): ?string
    {
        return $this->issuer;
    }

    public function getSubject(): ?string
    {
        return $this->subject;
    }

    public function getValidFrom(): ?\DateTimeImmutable
    {
        return $this->validFrom;
    }

    public function getValidTo(): ?\DateTimeImmutable
    {
        return $this->validTo;
    }

    public function getMetadata(): array
    {
        return $this->metadata;
    }
}
