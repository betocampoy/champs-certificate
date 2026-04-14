<?php

namespace BetoCampoy\Champs\Certificate;

use BetoCampoy\Champs\Certificate\Security\CertificatePasswordCipher;
use BetoCampoy\Champs\Certificate\Service\CertificateProcessor;
use BetoCampoy\Champs\Certificate\Service\CertificateReader;

final class CertificateFactory
{
    public static function makeProcessor(): CertificateProcessor
    {
        return new CertificateProcessor(
            new CertificateReader(),
        );
    }

    public static function makePasswordCipher(string $secretKey): CertificatePasswordCipher
    {
        return new CertificatePasswordCipher($secretKey);
    }

    public static function makeReader(): CertificateReader
    {
        return new CertificateReader();
    }
}
