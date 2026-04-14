<?php

namespace BetoCampoy\Champs\Certificate\ValueObject;

final class CertificateContent
{
    private string $storedContent; // sempre base64

    private function __construct(string $storedContent)
    {
        $this->storedContent = $storedContent;
    }

    /**
     * Cria a partir de conteúdo BINÁRIO (upload, arquivo, etc)
     */
    public static function fromRaw(string $rawContent): self
    {
        return new self(base64_encode($rawContent));
    }

    /**
     * Cria a partir do conteúdo vindo do banco (base64)
     */
    public static function fromStored(string $storedContent): self
    {
        return new self($storedContent);
    }

    /**
     * Conteúdo para salvar no banco
     */
    public function getStored(): string
    {
        return $this->storedContent;
    }

    /**
     * Conteúdo pronto para uso (OpenSSL)
     */
    public function getDecoded(): string
    {
        $decoded = base64_decode($this->storedContent, true);

        if ($decoded === false) {
            throw new \RuntimeException('Falha ao decodificar conteúdo do certificado.');
        }

        return $decoded;
    }
}
