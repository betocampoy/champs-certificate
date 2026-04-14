# betocampoy/champs-certificate

Componente de certificados digitais extraído do ecossistema Champs, preparado para reutilização em outros projetos, incluindo o `ChampsFiscal`.

## Instalação

```bash
composer require betocampoy/champs-certificate
```

## Namespace

```php
use BetoCampoy\Champs\Certificate\CertificateFactory;
```

## Autoload PSR-4

```json
"autoload": {
  "psr-4": {
    "BetoCampoy\\Champs\\Certificate\\": "src/"
  }
}
```

## Constantes globais

O pacote registra automaticamente:

- `CHAMPS_CERTIFICATE_PACKAGE`
- `CHAMPS_CERTIFICATE_VERSION`

## Estrutura

- `CertificateFactory`
- `Exception/*`
- `Security/*`
- `Service/*`
- `ValueObject/*`

## Observações

- Dependências opcionais de PDF e QR Code foram deixadas como `suggest` no `composer.json`, para uso pelas aplicações consumidoras quando necessário.

## Licença

MIT
