<?php

namespace BetoCampoy\Champs\Certificate\ValueObject;

final class CertificateInput
{
    public function __construct(
        private readonly string $originalFilename,
        private readonly string $content,
        private readonly string $password,
    ) {
    }

    public function getOriginalFilename(): string
    {
        return $this->originalFilename;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getPassword(): string
    {
        return $this->password;
    }
}
