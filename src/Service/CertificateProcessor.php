<?php

namespace BetoCampoy\Champs\Certificate\Service;

use BetoCampoy\Champs\Certificate\Exception\CertificateExpiredException;
use BetoCampoy\Champs\Certificate\ValueObject\CertificateInfo;
use BetoCampoy\Champs\Certificate\ValueObject\CertificateInput;
use BetoCampoy\Champs\Certificate\ValueObject\CertificatePayload;

final class CertificateProcessor
{
    public function __construct(
        private readonly CertificateReader $reader,
    ) {
    }

    public function process(CertificateInput $input): CertificatePayload
    {
        $info = $this->reader->readFromPfxContent(
            $input->getContent(),
            $input->getPassword()
        );

        $this->validate($info);

        return new CertificatePayload(
            originalFilename: $input->getOriginalFilename(),
            rawContent: $input->getContent(),
            decodedContent: $input->getContent(),
            password: $input->getPassword(),
            serialNumber: $info->serial,
            document: $info->document,
            ownerName: $info->ownerName,
            issuer: $this->flattenDn($info->raw['issuer'] ?? null),
            subject: $this->flattenDn($info->raw['subject'] ?? null),
            validFrom: $info->validFrom,
            validTo: $info->validUntil,
            metadata: $info->raw,
        );
    }

    private function validate(CertificateInfo $info): void
    {
        if ($info->validUntil !== null && $info->validUntil < new \DateTimeImmutable()) {
            throw new CertificateExpiredException('O certificado informado está vencido.');
        }
    }

    private function flattenDn(null|array|string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        if (is_string($value)) {
            return $value;
        }

        $parts = [];

        foreach ($value as $key => $item) {
            if (is_array($item)) {
                $item = implode(', ', array_map('strval', $item));
            }

            $parts[] = sprintf('%s=%s', $key, (string) $item);
        }

        return implode(', ', $parts);
    }
}
