<?php

namespace BetoCampoy\Champs\Certificate\ValueObject;

final class CertificateInfo
{
    public function __construct(
        public readonly ?string $ownerName,
        public readonly ?string $document,
        public readonly ?string $serial,
        public readonly ?\DateTimeImmutable $validFrom,
        public readonly ?\DateTimeImmutable $validUntil,
        public readonly array $raw = [],
    ) {
    }
}
