<?php

namespace BetoCampoy\Champs\Certificate\Security;

use BetoCampoy\Champs\Certificate\Exception\CertificateCryptoException;

final class CertificatePasswordCipher
{
    private const CIPHER = 'AES-256-CBC';

    public function __construct(
        private readonly string $secretKey,
    ) {
        if ($this->secretKey === '') {
            throw new CertificateCryptoException('A chave de criptografia do certificado não foi configurada.');
        }
    }

    public function encrypt(string $plainText): string
    {
        $ivLength = openssl_cipher_iv_length(self::CIPHER);

        if ($ivLength === false || $ivLength <= 0) {
            throw new CertificateCryptoException('Não foi possível obter o tamanho do IV.');
        }

        $iv = random_bytes($ivLength);
        $key = $this->buildKey($this->secretKey);

        $cipherText = openssl_encrypt(
            $plainText,
            self::CIPHER,
            $key,
            OPENSSL_RAW_DATA,
            $iv
        );

        if ($cipherText === false) {
            throw new CertificateCryptoException('Falha ao criptografar a senha do certificado.');
        }

        $payload = [
            'cipher' => self::CIPHER,
            'iv' => base64_encode($iv),
            'data' => base64_encode($cipherText),
        ];

        $json = json_encode($payload, JSON_UNESCAPED_SLASHES);

        if ($json === false) {
            throw new CertificateCryptoException('Falha ao serializar o payload criptografado.');
        }

        return base64_encode($json);
    }

    public function decrypt(string $encryptedPayload): string
    {
        $json = base64_decode($encryptedPayload, true);

        if ($json === false) {
            throw new CertificateCryptoException('Payload criptografado inválido.');
        }

        $payload = json_decode($json, true);

        if (
            !is_array($payload) ||
            empty($payload['cipher']) ||
            empty($payload['iv']) ||
            !array_key_exists('data', $payload)
        ) {
            throw new CertificateCryptoException('Estrutura do payload criptografado inválida.');
        }

        $iv = base64_decode((string) $payload['iv'], true);
        $cipherText = base64_decode((string) $payload['data'], true);

        if ($iv === false || $cipherText === false) {
            throw new CertificateCryptoException('Falha ao decodificar os dados criptografados.');
        }

        $key = $this->buildKey($this->secretKey);

        $plainText = openssl_decrypt(
            $cipherText,
            (string) $payload['cipher'],
            $key,
            OPENSSL_RAW_DATA,
            $iv
        );

        if ($plainText === false) {
            throw new CertificateCryptoException('Falha ao descriptografar a senha do certificado.');
        }

        return $plainText;
    }

    private function buildKey(string $secret): string
    {
        return hash('sha256', $secret, true);
    }
}
