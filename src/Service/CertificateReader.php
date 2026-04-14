<?php

namespace BetoCampoy\Champs\Certificate\Service;

use BetoCampoy\Champs\Certificate\Exception\InvalidCertificateException;
use BetoCampoy\Champs\Certificate\ValueObject\CertificateInfo;

final class CertificateReader
{
    public function readFromPfxContent(string $pfxContent, string $password): CertificateInfo
    {
        $certificates = [];

        $success = openssl_pkcs12_read($pfxContent, $certificates, $password);

        if (!$success) {
            throw new InvalidCertificateException(
                'Não foi possível abrir o certificado digital. Verifique o arquivo e a senha.'
            );
        }

        if (empty($certificates['cert'])) {
            throw new InvalidCertificateException(
                'Certificado digital inválido: certificado público não encontrado.'
            );
        }

        $parsed = openssl_x509_parse($certificates['cert']);

        if ($parsed === false) {
            throw new InvalidCertificateException(
                'Não foi possível interpretar os dados do certificado digital.'
            );
        }

        $ownerName = $parsed['subject']['CN'] ?? null;
        $serial = $parsed['serialNumberHex'] ?? ($parsed['serialNumber'] ?? null);

        $validFrom = isset($parsed['validFrom_time_t'])
            ? (new \DateTimeImmutable('@' . $parsed['validFrom_time_t']))
                ->setTimezone(new \DateTimeZone(date_default_timezone_get()))
            : null;

        $validUntil = isset($parsed['validTo_time_t'])
            ? (new \DateTimeImmutable('@' . $parsed['validTo_time_t']))
                ->setTimezone(new \DateTimeZone(date_default_timezone_get()))
            : null;

        $document = $this->extractDocumentFromParsedCertificate($parsed);

        return new CertificateInfo(
            ownerName: $ownerName,
            document: $document,
            serial: $serial,
            validFrom: $validFrom,
            validUntil: $validUntil,
            raw: $parsed,
        );
    }

    private function extractDocumentFromParsedCertificate(array $parsed): ?string
    {
        $subject = $parsed['subject'] ?? [];

        foreach (['serialNumber', 'SN'] as $key) {
            if (!empty($subject[$key])) {
                $digits = $this->onlyDigits((string) $subject[$key]);

                if ($this->isValidBrazilianDocumentLength($digits)) {
                    return $digits;
                }
            }
        }

        if (!empty($subject['CN'])) {
            $documentFromCn = $this->extractDocumentFromCn((string) $subject['CN']);

            if ($documentFromCn !== null) {
                return $documentFromCn;
            }
        }

        $extensions = $parsed['extensions'] ?? [];

        foreach ($extensions as $value) {
            if (!is_string($value)) {
                continue;
            }

            if (preg_match('/\b(\d{11}|\d{14})\b/', $value, $matches)) {
                return $matches[1];
            }
        }

        return null;
    }

    private function extractDocumentFromCn(string $cn): ?string
    {
        $parts = explode(':', $cn);
        $lastPart = trim((string) end($parts));
        $digits = $this->onlyDigits($lastPart);

        if ($this->isValidBrazilianDocumentLength($digits)) {
            return $digits;
        }

        return null;
    }

    private function onlyDigits(string $value): string
    {
        return preg_replace('/\D+/', '', $value) ?? '';
    }

    private function isValidBrazilianDocumentLength(string $value): bool
    {
        return in_array(strlen($value), [11, 14], true);
    }
}
