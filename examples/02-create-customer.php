<?php

declare(strict_types=1);

/*
 * Create a customer. Every id the body asks for comes from a list call, so first we look them up.
 *
 *   php examples/02-create-customer.php
 */

use Grada\TimciApi\Api\CountriesApi;
use Grada\TimciApi\Api\CurrenciesApi;
use Grada\TimciApi\Api\CustomersApi;
use Grada\TimciApi\Api\DocumentTypesApi;
use Grada\TimciApi\Api\EntitiesApi;
use Grada\TimciApi\Api\PriceListsApi;
use Grada\TimciApi\Model\CreateCustomerRequest;
use Grada\TimciApi\Model\CustomerContactInput;

require __DIR__ . '/_bootstrap.php'; // gives $config and $tenantId

// Your organization is also the "entity" that owns the customer. Its own data holds the defaults.
$entity = (new EntitiesApi(null, $config))->getEntity(tenant_id: $tenantId, id: $tenantId);
$country = (new CountriesApi(null, $config))->listCountries(tenant_id: $tenantId, range: '[0,0]')[0];
$currency = (new CurrenciesApi(null, $config))->listCurrencies(tenant_id: $tenantId, range: '[0,0]')[0];
$documentType = (new DocumentTypesApi(null, $config))->listDocumentTypes(tenant_id: $tenantId, range: '[0,0]')[0];
$priceList = (new PriceListsApi(null, $config))->listPriceLists(tenant_id: $tenantId, entity_id: $tenantId, range: '[0,0]')[0];

$body = new CreateCustomerRequest([
    'name' => 'Acme S.A.',                           // the name shown on documents
    'address' => 'Av. Siempre Viva 742',
    'person_type' => CreateCustomerRequest::PERSON_TYPE_LEGAL_PERSON,
    'document_type_id' => $documentType->getId(),      // kind of tax id (from listDocumentTypes)
    'document_number' => '30-12345678-9',             // the tax id itself
    'country_id' => $country->getId(),                // from listCountries
    'entity_id' => $tenantId,                         // the organization that owns the customer: your tenant
    'price_list_id' => $priceList->getId(),            // the price list this customer buys with
    'default_currency_id' => $currency->getId(),       // currency used when none is chosen
    'default_payment_term_days' => 30,                  // days from the sale date to the due date
    'default_overdue_notification_policy_key' => $entity->getDefaultOverdueNotificationPolicyKey(),
    'is_active' => true,
    'contacts' => [
        new CustomerContactInput([
            'name' => 'Ana Pérez',
            'email' => 'ana@acme.example',
            'notify_sales' => true,                   // she receives the sale documents by email
        ]),
    ],
]);

$created = (new CustomersApi(null, $config))->createCustomer(
    tenant_id: $tenantId,
    idempotency_key: newIdempotencyKey(), // one new key per creation; see guide/04-idempotency.md
    create_customer_request: $body,
);

// Creating answers only the id. Read the customer to see all of it.
$customer = (new CustomersApi(null, $config))->getCustomer(tenant_id: $tenantId, id: $created->getId());
echo 'Created: ' . $customer->getName() . ' (' . $customer->getId() . ")\n";
