<?php

declare(strict_types=1);

/*
 * Shared setup of the examples in this folder (it is not an example itself).
 *
 * It reads four environment variables, logs in and leaves two things for the example that includes it:
 *   $config    the client configuration, already carrying the access token
 *   $tenantId  the organization (tenant) every call works on
 *
 *   TIMCI_EMAIL      the email of your system user
 *   TIMCI_PASSWORD   its password
 *   TIMCI_TENANT_ID  (optional) the organization id; when missing, the first one the user can use
 *   TIMCI_API_URL    (optional) the API origin; default https://api.timci.global (no /v1 at the end)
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
        fwrite(STDERR, "Set the environment variable $name (see examples/_bootstrap.php).\n");
        exit(2);
    }

    return $value;
}

/** A new random identifier (UUID v4), used as the Idempotency-Key of one write operation. */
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
        fwrite(STDERR, "This user has no organization assigned.\n");
        exit(2);
    }
    $tenantId = $tenants[0]->getId();
}
