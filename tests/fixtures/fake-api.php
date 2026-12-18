<?php

declare(strict_types=1);

/*
 * A tiny stand-in for the Timci API, only to run the examples in CI (php -S ... tests/fixtures/fake-api.php).
 * It answers the routes the examples use with the shape the contract declares, and enforces what the examples
 * must respect: Bearer token on every call but login, and an Idempotency-Key on writes.
 */

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$headers = array_change_key_case(getallheaders(), CASE_LOWER);
$body = json_decode((string) file_get_contents('php://input'), true);

function reply(int $status, mixed $payload = null, array $extra = []): never
{
    http_response_code($status);
    foreach ($extra as $name => $value) {
        header("$name: $value");
    }
    if ($payload !== null) {
        header('Content-Type: application/json');
        echo json_encode($payload);
    }
    exit;
}

$uuid = fn (string $n) => sprintf('00000000-0000-4000-8000-%012d', $n);
$tenant = $uuid('1');
$customer = [
    'id' => $uuid('2'), 'name' => 'Acme S.A.', 'address' => 'x', 'countryId' => $uuid('3'), 'entityId' => $tenant,
    'priceListId' => $uuid('4'), 'defaultCurrencyId' => $uuid('5'), 'personType' => 'legal_person',
    'documentTypeId' => $uuid('6'), 'documentNumber' => '1', 'defaultOverdueNotificationPolicyKey' => 'standard',
    'defaultPaymentTermDays' => 30, 'isActive' => true, 'contacts' => [],
];

if ($method === 'POST' && $path === '/v1/auth/login') {
    reply(200, ['accessToken' => 'access-1', 'refreshToken' => 'refresh-1', 'expiresIn' => '15m']);
}
if (($headers['authorization'] ?? '') !== 'Bearer access-1') {
    reply(401, ['errors' => [['code' => 'UNAUTHORIZED', 'message' => 'Missing token', 'source' => '*']]]);
}
if (in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true) && !str_contains($path, '/allocation-proposal')
    && empty($headers['idempotency-key'])) {
    reply(400, ['errors' => [['code' => 'IDEMPOTENCY_KEY_REQUIRED', 'message' => 'Idempotency-Key is required', 'source' => 'Idempotency-Key']]]);
}

$t = "/v1/tenants/$tenant";
$cust = "$t/customers/{$customer['id']}";
$routes = [
    ['GET', '/v1/authorization/me/tenants', fn () => reply(200, ['tenants' => [['id' => $tenant, 'name' => 'Demo']]])],
    ['GET', "$t/customers", fn () => reply(200, [$customer], ['Content-Range' => 'customers 0-0/1'])],
    ['GET', "$t/entities/$tenant", fn () => reply(200, [
        'id' => $tenant, 'name' => 'Demo', 'defaultOverdueNotificationPolicyKey' => 'standard',
        'paymentOptions' => [['id' => $uuid('7'), 'ordinal' => 1, 'name' => 'Transfer', 'details' => '', 'currencyIds' => [], 'isActive' => true]],
    ])],
    ['GET', "$t/countries", fn () => reply(200, [['id' => $uuid('3'), 'code' => 'AR', 'name' => 'Argentina', 'isActive' => true]])],
    ['GET', "$t/currencies", fn () => reply(200, [['id' => $uuid('5'), 'code' => 'ARS', 'name' => 'Peso', 'isActive' => true]])],
    ['GET', "$t/document-types", fn () => reply(200, [['id' => $uuid('6'), 'name' => 'CUIT', 'isActive' => true]])],
    ['GET', "$t/entities/$tenant/price-lists", fn () => reply(200, [['id' => $uuid('4'), 'entityId' => $tenant, 'name' => 'General', 'isActive' => true]])],
    ['GET', "$t/entities/$tenant/monetary-policies", fn () => reply(200, [['id' => $uuid('8'), 'entityId' => $tenant, 'kind' => 'none', 'name' => 'None', 'isActive' => true]])],
    ['POST', "$t/customers", fn () => isset($body['documentNumber'])
        ? reply(201, ['id' => $customer['id']])
        : reply(400, ['errors' => [['code' => 'VALIDATION', 'message' => "body must have required property 'address'", 'source' => 'address']]])],
    ['GET', $cust, fn () => reply(200, $customer)],
    ['POST', "$cust/contacts", fn () => reply(201, ['id' => $uuid('9')])],
    ['POST', "$t/sales", fn () => reply(201, ['id' => $uuid('20')])],
    ['GET', "$t/fx-quote", fn () => reply(200, [
        'currencyId' => $uuid('5'), 'currencyCode' => 'ARS', 'baseCurrencyId' => $uuid('5'), 'baseCurrencyCode' => 'ARS',
        'fxRate' => '1', 'fxRateAsOf' => date('Y-m-d'), 'sameAsBase' => true,
    ])],
    ['POST', "$t/sales/{$uuid('20')}/register", fn () => isset($body['fxRate']) ? reply(204) : reply(400, ['errors' => [['code' => 'VALIDATION', 'message' => 'fxRate', 'source' => 'fxRate']]])],
    ['GET', "$t/sales/{$uuid('20')}", fn () => reply(200, ['id' => $uuid('20'), 'entityTxnNumber' => 7, 'status' => 'registered', 'amount' => '2250.90', 'openAmount' => '2250.90'])],
    ['POST', "$cust/current-accounts/{$uuid('5')}/allocation-proposal", fn () => reply(200, [
        'asOf' => date('Y-m-d'), 'amount' => $body['amount'] ?? '0', 'unallocatedAmount' => '0.00',
        'lines' => [['targetTransactionId' => $uuid('20'), 'entityTxnNumber' => 7, 'type' => 'sale', 'dueDate' => null,
            'openAmount' => '2250.90', 'settlementAmount' => '2250.90', 'cashAmount' => '1000.00', 'nominalAmount' => '1000.00', 'closes' => false, 'emits' => null]],
    ])],
    ['POST', "$t/collections", fn () => isset($body['allocations'][0]['targetTransactionId']) ? reply(201, ['id' => $uuid('30')]) : reply(400, ['errors' => [['code' => 'VALIDATION', 'message' => 'allocations', 'source' => 'allocations']]])],
    ['POST', "$t/collections/{$uuid('30')}/register", fn () => reply(204)],
    ['GET', "$cust/current-accounts", fn () => reply(200, [['id' => $uuid('40'), 'currencyId' => $uuid('5'), 'balance' => '1250.90']])],
    ['GET', "$cust/current-accounts/{$uuid('5')}/movements", fn () => reply(200, ['data' => [], 'total' => 0])],
    ['GET', "$cust/current-accounts/{$uuid('5')}/statement.pdf", function () {
        header('Content-Type: application/pdf');
        echo "%PDF-1.4\n%fake\n";
        exit;
    }],
];

foreach ($routes as [$m, $p, $handler]) {
    if ($m === $method && $p === $path) {
        $handler();
    }
}
reply(404, ['errors' => [['code' => 'NOT_FOUND', 'message' => "No fake route for $method $path", 'source' => '*']]]);
