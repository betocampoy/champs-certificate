<?php

namespace BetoCampoy\Champs\Certificate\Service;

use BetoCampoy\Champs\Certificate\Exception\InvalidCertificateException;
use BetoCampoy\Champs\Certificate\ValueObject\OpenedCertificateData;
use BetoCampoy\Champs\Certificate\ValueObject\StoredCertificateData;

final class CertificateOpener
{
    public function open(StoredCertificateData $storedCertificate): OpenedCertificateData
    {
        $certificates = [];

        $success = openssl_pkcs12_read(
            $storedCertificate->getDecodedContent(),
            $certificates,
            $storedCertificate->getPassword()
        );

        if (!$success) {
            throw new InvalidCertificateException(
                'Não foi possível abrir o certificado armazenado.'
            );
        }

        $certificate = $certificates['cert'] ?? null;
        $privateKey = $certificates['pkey'] ?? null;
        $extraCertificates = $certificates['extracerts'] ?? [];

        if (!$certificate || !$privateKey) {
            throw new InvalidCertificateException(
                'Certificado armazenado inválido: certificado público ou chave privada não encontrados.'
            );
        }

        return new OpenedCertificateData(
            certificate: $certificate,
            privateKey: $privateKey,
            extraCertificates: is_array($extraCertificates) ? $extraCertificates : [],
        );
    }
}
