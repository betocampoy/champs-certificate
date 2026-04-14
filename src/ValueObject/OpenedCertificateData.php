<?php

namespace BetoCampoy\Champs\Certificate\ValueObject;

final class OpenedCertificateData
{
    public function __construct(
        private readonly string $certificate,
        private readonly string $privateKey,
        private readonly array $extraCertificates = [],
    ) {
    }

    public function getCertificate(): string
    {
        return $this->certificate;
    }

    public function getPrivateKey(): string
    {
        return $this->privateKey;
    }

    public function getExtraCertificates(): array
    {
        return $this->extraCertificates;
    }
}
