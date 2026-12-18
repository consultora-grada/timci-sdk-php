<?php

declare(strict_types=1);

/*
 * Crear un cliente. Cada id que pide el cuerpo sale de un listado, así que primero los buscamos.
 *
 *   php examples/02-crear-cliente.php
 */

use Grada\TimciApi\Api\CountriesApi;
use Grada\TimciApi\Api\CurrenciesApi;
use Grada\TimciApi\Api\CustomersApi;
use Grada\TimciApi\Api\DocumentTypesApi;
use Grada\TimciApi\Api\EntitiesApi;
use Grada\TimciApi\Api\PriceListsApi;
use Grada\TimciApi\Model\CreateCustomerRequest;
use Grada\TimciApi\Model\CustomerContactInput;

require __DIR__ . '/_bootstrap.php'; // aporta $config y $tenantId

// Su organización es también la "entidad" dueña del cliente. Sus propios datos guardan los valores por defecto.
$entity = (new EntitiesApi(null, $config))->getEntity(tenant_id: $tenantId, id: $tenantId);
$country = (new CountriesApi(null, $config))->listCountries(tenant_id: $tenantId, range: '[0,0]')[0];
$currency = (new CurrenciesApi(null, $config))->listCurrencies(tenant_id: $tenantId, range: '[0,0]')[0];
$documentType = (new DocumentTypesApi(null, $config))->listDocumentTypes(tenant_id: $tenantId, range: '[0,0]')[0];
$priceList = (new PriceListsApi(null, $config))->listPriceLists(tenant_id: $tenantId, entity_id: $tenantId, range: '[0,0]')[0];

$body = new CreateCustomerRequest([
    'name' => 'Acme S.A.',                           // el nombre que se muestra en los documentos
    'address' => 'Av. Siempre Viva 742',
    'person_type' => CreateCustomerRequest::PERSON_TYPE_LEGAL_PERSON,
    'document_type_id' => $documentType->getId(),      // tipo de identificación fiscal (de listDocumentTypes)
    'document_number' => '30-12345678-9',             // la identificación fiscal en sí
    'country_id' => $country->getId(),                // de listCountries
    'entity_id' => $tenantId,                         // la organización dueña del cliente: su tenant
    'price_list_id' => $priceList->getId(),            // la lista de precios con la que compra este cliente
    'default_currency_id' => $currency->getId(),       // moneda que se usa cuando no se elige otra
    'default_payment_term_days' => 30,                  // días desde la fecha de la venta hasta el vencimiento
    'default_overdue_notification_policy_key' => $entity->getDefaultOverdueNotificationPolicyKey(),
    'is_active' => true,
    'contacts' => [
        new CustomerContactInput([
            'name' => 'Ana Pérez',
            'email' => 'ana@acme.example',
            'notify_sales' => true,                   // recibe por correo los documentos de las ventas
        ]),
    ],
]);

$created = (new CustomersApi(null, $config))->createCustomer(
    tenant_id: $tenantId,
    idempotency_key: newIdempotencyKey(), // una clave nueva por cada creación; vea guide/04-idempotencia.md
    create_customer_request: $body,
);

// Crear responde solo el id. Lea el cliente para verlo completo.
$customer = (new CustomersApi(null, $config))->getCustomer(tenant_id: $tenantId, id: $created->getId());
echo 'Creado: ' . $customer->getName() . ' (' . $customer->getId() . ")\n";
