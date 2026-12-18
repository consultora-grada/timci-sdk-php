<?php

declare(strict_types=1);

/*
 * El programa completo más corto: iniciar sesión, encontrar su organización y listar los primeros 10 clientes.
 *
 *   TIMCI_EMAIL=erp@example.com TIMCI_PASSWORD=... php examples/01-primera-llamada.php
 */

use Grada\TimciApi\Api\AuthenticationApi;
use Grada\TimciApi\Api\AuthorizationApi;
use Grada\TimciApi\Api\CustomersApi;
use Grada\TimciApi\Configuration;
use Grada\TimciApi\Model\LoginRequest;

require __DIR__ . '/../vendor/autoload.php';

// 1. La configuración guarda la dirección de la API y, cuando la tenga, el token de acceso.
//    La dirección por defecto es https://api.timci.global; defina TIMCI_API_URL solo para apuntar a otra.
$config = new Configuration();
if (getenv('TIMCI_API_URL')) {
    $config->setHost(getenv('TIMCI_API_URL'));
}

// 2. Inicie sesión con el correo y la contraseña de su usuario de sistema. Recibe un par de tokens.
$tokens = (new AuthenticationApi(client: null, config: $config))->login(
    login_request: new LoginRequest([
        'email' => getenv('TIMCI_EMAIL'),
        'password' => getenv('TIMCI_PASSWORD'),
    ]),
);

// 3. Desde ahora cada llamada lleva el token de acceso (encabezado "Authorization: Bearer ...").
$config->setAccessToken($tokens->getAccessToken());

// 4. Casi toda operación trabaja dentro de una organización, llamada "tenant". Pregunte cuáles puede usar.
$tenants = (new AuthorizationApi(client: null, config: $config))->listMyTenants()->getTenants();
$tenantId = $tenants[0]->getId();
echo 'Organización: ' . $tenants[0]->getName() . " ($tenantId)\n";

// 5. Una llamada de listado. "sort" y "range" son textos JSON. range [0,9] son las filas 0 a 9, ambas incluidas.
$customersApi = new CustomersApi(client: null, config: $config);
[$customers, $status, $headers] = $customersApi->listCustomersWithHttpInfo(
    tenant_id: $tenantId,
    sort: '["name","ASC"]',
    range: '[0,9]',
);

// El total de clientes no está en el cuerpo: viene en el encabezado Content-Range ("customers 0-9/137").
echo 'Total: ' . ($headers['Content-Range'][0] ?? '?') . "\n";
foreach ($customers as $customer) {
    echo '- ' . $customer->getName() . ' (' . $customer->getId() . ")\n";
}
