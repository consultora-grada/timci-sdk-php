<?php

declare(strict_types=1);

/*
 * Cómo manejar los fallos: leer el error y reintentar una escritura de forma segura.
 *
 *   php examples/06-errores-y-reintentos.php
 */

use Grada\TimciApi\ApiException;
use Grada\TimciApi\Api\CustomersApi;
use Grada\TimciApi\Model\CreateCustomerRequest;
use Grada\TimciApi\Model\CustomerContactInput;

require __DIR__ . '/_bootstrap.php'; // aporta $config y $tenantId

/** El cuerpo del error, decodificado: [['code' => 'VALIDATION', 'message' => '...', 'source' => 'name'], ...] */
function errorsOf(ApiException $e): array
{
    $body = json_decode((string) $e->getResponseBody(), true);

    return is_array($body) ? ($body['errors'] ?? []) : [];
}

$customersApi = new CustomersApi(null, $config);

// Un pedido inválido: faltan campos obligatorios, así que la API responde 400 e indica cuál.
try {
    $customersApi->createCustomer(
        tenant_id: $tenantId,
        idempotency_key: newIdempotencyKey(),
        create_customer_request: new CreateCustomerRequest(['name' => 'Cliente incompleto']),
    );
} catch (ApiException $e) {
    echo 'HTTP ' . $e->getCode() . "\n";           // 400
    foreach (errorsOf($e) as $error) {
        echo '- ' . $error['code'] . ' on "' . $error['source'] . '": ' . $error['message'] . "\n";
    }
}

/**
 * Reintenta una escritura que puede haber llegado o no al servidor (timeout, conexión cortada, 5xx).
 * La MISMA $idempotencyKey va en cada intento: la API ejecuta la operación a lo sumo una vez y
 * responde los reintentos con el resultado guardado.
 */
function withRetries(callable $send, int $attempts = 4): mixed
{
    for ($attempt = 1; ; $attempt++) {
        try {
            return $send();
        } catch (ApiException $e) {
            $status = $e->getCode();
            // 0 = sin respuesta (red); 409 IDEMPOTENCY_IN_PROGRESS = el primer intento sigue en curso; 5xx = falla del servidor.
            $retryable = $status === 0 || $status >= 500
                || ($status === 409 && (errorsOf($e)[0]['code'] ?? '') === 'IDEMPOTENCY_IN_PROGRESS');
            if (!$retryable || $attempt >= $attempts) {
                throw $e;                              // 4xx: corrija el pedido, no reintente
            }
            sleep(2 ** ($attempt - 1));                // espera 1, 2, 4 segundos
        }
    }
}

$customer = $customersApi->listCustomers(tenant_id: $tenantId, range: '[0,0]')[0];

$idempotencyKey = newIdempotencyKey(); // se crea UNA vez, antes del primer intento
withRetries(fn () => $customersApi->addCustomerContact(
    tenant_id: $tenantId,
    id: $customer->getId(),
    idempotency_key: $idempotencyKey,   // el mismo valor en cada intento
    customer_contact_input: new CustomerContactInput(['name' => 'Facturación', 'email' => 'billing@acme.example']),
));
echo "Contacto agregado a {$customer->getName()}\n";
