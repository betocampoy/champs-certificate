<?php

namespace BetoCampoy\Champs\Certificate\ValueObject;

final class StoredCertificateData
{
    public function __construct(
        private readonly string $decodedContent,
        private readonly string $password,
        private readonly ?string $originalFilename = null,
        private readonly ?string $serialNumber = null,
        private readonly ?string $ownerName = null,
        private readonly ?string $document = null,
        private readonly ?\DateTimeImmutable $validFrom = null,
        private readonly ?\DateTimeImmutable $validTo = null,
        private readonly array $metadata = [],
    ) {
    }

    public function getDecodedContent(): string
    {
        return $this->decodedContent;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function getOriginalFilename(): ?string
    {
        return $this->originalFilename;
    }

    public function getSerialNumber(): ?string
    {
        return $this->serialNumber;
    }

    public function getOwnerName(): ?string
    {
        return $this->ownerName;
    }

    public function getDocument(): ?string
    {
        return $this->document;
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
