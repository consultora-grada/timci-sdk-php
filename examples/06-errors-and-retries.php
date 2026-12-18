<?php

declare(strict_types=1);

/*
 * How to handle failures: read the error, and retry a write safely.
 *
 *   php examples/06-errors-and-retries.php
 */

use Grada\TimciApi\ApiException;
use Grada\TimciApi\Api\CustomersApi;
use Grada\TimciApi\Model\CreateCustomerRequest;
use Grada\TimciApi\Model\CustomerContactInput;

require __DIR__ . '/_bootstrap.php'; // gives $config and $tenantId

/** The error body, decoded: [['code' => 'VALIDATION', 'message' => '...', 'source' => 'name'], ...] */
function errorsOf(ApiException $e): array
{
    $body = json_decode((string) $e->getResponseBody(), true);

    return is_array($body) ? ($body['errors'] ?? []) : [];
}

$customersApi = new CustomersApi(null, $config);

// An invalid request: required fields are missing, so the API answers 400 and says which field.
try {
    $customersApi->createCustomer(
        tenant_id: $tenantId,
        idempotency_key: newIdempotencyKey(),
        create_customer_request: new CreateCustomerRequest(['name' => 'Incomplete customer']),
    );
} catch (ApiException $e) {
    echo 'HTTP ' . $e->getCode() . "\n";           // 400
    foreach (errorsOf($e) as $error) {
        echo '- ' . $error['code'] . ' on "' . $error['source'] . '": ' . $error['message'] . "\n";
    }
}

/**
 * Retry a write that may or may not have reached the server (timeout, dropped connection, 5xx).
 * The SAME $idempotencyKey goes on every attempt: the API runs the operation at most once and
 * answers the retries with the stored result.
 */
function withRetries(callable $send, int $attempts = 4): mixed
{
    for ($attempt = 1; ; $attempt++) {
        try {
            return $send();
        } catch (ApiException $e) {
            $status = $e->getCode();
            // 0 = no answer at all (network); 409 IDEMPOTENCY_IN_PROGRESS = the first try is still running; 5xx = server failure.
            $retryable = $status === 0 || $status >= 500
                || ($status === 409 && (errorsOf($e)[0]['code'] ?? '') === 'IDEMPOTENCY_IN_PROGRESS');
            if (!$retryable || $attempt >= $attempts) {
                throw $e;                              // 4xx: fix the request, do not retry
            }
            sleep(2 ** ($attempt - 1));                // wait 1, 2, 4 seconds
        }
    }
}

$customer = $customersApi->listCustomers(tenant_id: $tenantId, range: '[0,0]')[0];

$idempotencyKey = newIdempotencyKey(); // created ONCE, before the first attempt
withRetries(fn () => $customersApi->addCustomerContact(
    tenant_id: $tenantId,
    id: $customer->getId(),
    idempotency_key: $idempotencyKey,   // the same value on every attempt
    customer_contact_input: new CustomerContactInput(['name' => 'Billing', 'email' => 'billing@acme.example']),
));
echo "Contact added to {$customer->getName()}\n";
