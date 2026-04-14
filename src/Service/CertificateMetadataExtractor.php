<?php

namespace BetoCampoy\Champs\Certificate\Service;

final class CertificateMetadataExtractor
{
    /**
     * @param array<string, mixed> $parsedData
     * @return array{
     *     serialNumber: ?string,
     *     issuer: ?string,
     *     subject: ?string,
     *     validFrom: ?\DateTimeImmutable,
     *     validTo: ?\DateTimeImmutable,
     *     metadata: array<string, mixed>
     * }
     */
    public function extract(array $parsedData): array
    {
        $serialNumber = $parsedData['serialNumberHex'] ?? $parsedData['serialNumber'] ?? null;

        $issuer = $this->flattenDn($parsedData['issuer'] ?? null);
        $subject = $this->flattenDn($parsedData['subject'] ?? null);

        $validFrom = isset($parsedData['validFrom_time_t'])
            ? (new \DateTimeImmutable())->setTimestamp((int) $parsedData['validFrom_time_t'])
            : null;

        $validTo = isset($parsedData['validTo_time_t'])
            ? (new \DateTimeImmutable())->setTimestamp((int) $parsedData['validTo_time_t'])
            : null;

        return [
            'serialNumber' => $serialNumber,
            'issuer' => $issuer,
            'subject' => $subject,
            'validFrom' => $validFrom,
            'validTo' => $validTo,
            'metadata' => $parsedData,
        ];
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
