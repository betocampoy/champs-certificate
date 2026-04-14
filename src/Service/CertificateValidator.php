<?php

namespace BetoCampoy\Champs\Certificate\Service;

use BetoCampoy\Champs\Certificate\Exception\CertificateExpiredException;

final class CertificateValidator
{
    public function validate(?\DateTimeImmutable $validTo): void
    {
        if ($validTo !== null && $validTo < new \DateTimeImmutable()) {
            throw new CertificateExpiredException('O certificado informado está vencido.');
        }
    }
}
