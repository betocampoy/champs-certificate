<?php

namespace BetoCampoy\Champs\Certificate\Service;

final class CertificateContentDecoder
{
    public function decode(string $content): string
    {
        $content = trim($content);

        if ($content === '') {
            return '';
        }

        if (preg_match('/^data:[^;]+;base64,(.*)$/s', $content, $matches)) {
            $content = $matches[1];
        }

        $decoded = base64_decode($content, true);

        if ($decoded !== false) {
            return $decoded;
        }

        return $content;
    }
}
