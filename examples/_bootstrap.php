<?php

declare(strict_types=1);

/*
 * Preparación común de los ejemplos de esta carpeta (no es un ejemplo en sí).
 *
 * Lee cuatro variables de entorno, inicia sesión y deja dos cosas al ejemplo que la incluye:
 *   $config    la configuración del cliente, que ya lleva el token de acceso
 *   $tenantId  la organización (tenant) sobre la que trabajan todas las llamadas
 *
 *   TIMCI_EMAIL      el correo de su usuario de sistema
 *   TIMCI_PASSWORD   su contraseña
 *   TIMCI_TENANT_ID  (opcional) el id de la organización; si falta, la primera que el usuario pueda usar
 *   TIMCI_API_URL    (opcional) el origen de la API; por defecto https://api.timci.global (sin /v1 al final)
 */

use Grada\TimciApi\Api\AuthenticationApi;
use Grada\TimciApi\Api\AuthorizationApi;
use Grada\TimciApi\Configuration;
use Grada\TimciApi\Model\LoginRequest;

require __DIR__ . '/../vendor/autoload.php';

function requiredEnv(string $name): string
{
    $value = getenv($name);
    if ($value === false || $value === '') {
        fwrite(STDERR, "Defina la variable de entorno $name (vea examples/_bootstrap.php).\n");
        exit(2);
    }

    return $value;
}

/** Un identificador aleatorio nuevo (UUID v4), que se usa como Idempotency-Key de una operación de escritura. */
function newIdempotencyKey(): string
{
    $bytes = random_bytes(16);
    $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40);
    $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);

    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4));
}

$config = new Configuration();
$apiUrl = getenv('TIMCI_API_URL');
if ($apiUrl !== false && $apiUrl !== '') {
    $config->setHost($apiUrl);
}

$tokens = (new AuthenticationApi(null, $config))->login(
    login_request: new LoginRequest([
        'email' => requiredEnv('TIMCI_EMAIL'),
        'password' => requiredEnv('TIMCI_PASSWORD'),
    ]),
);
$config->setAccessToken($tokens->getAccessToken());

$tenantId = getenv('TIMCI_TENANT_ID');
if ($tenantId === false || $tenantId === '') {
    $tenants = (new AuthorizationApi(null, $config))->listMyTenants()->getTenants();
    if ($tenants === [] || $tenants === null) {
        fwrite(STDERR, "Este usuario no tiene ninguna organización asignada.\n");
        exit(2);
    }
    $tenantId = $tenants[0]->getId();
}
