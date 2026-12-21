# 7. Referencia: qué método hace qué

El paquete tiene dos tipos de documentación:

- **Esta guía** explica cómo usar la API y qué necesita cada tarea.
- **[`docs/Api`](../docs/Api)** y **[`docs/Model`](../docs/Model)** se generan desde el contrato de la API: una página por clase y por modelo, que lista **cada parámetro, su tipo, si es obligatorio y qué responde la operación**. Úselas para consultar un detalle; no enseñan, informan. Están en inglés, como el contrato.

## Encontrar un método

Cada clase `…Api` agrupa un área. Su página en `docs/Api` lista todos sus métodos con la llamada HTTP detrás de cada uno.

| Área | Clase | Página | Uso típico |
|---|---|---|---|
| Inicio de sesión, renovación, quién soy | `AuthenticationApi` | [docs](../docs/Api/AuthenticationApi.md) | [Autenticación](02-autenticacion.md) |
| Organizaciones y permisos de mi usuario | `AuthorizationApi` | [docs](../docs/Api/AuthorizationApi.md) | [Primera llamada](01-primera-llamada.md) |
| Su organización (entidad) y sus opciones de cobro (solo lectura) | `EntitiesApi` | [docs](../docs/Api/EntitiesApi.md) | [Recetas](06-recetas.md#preparación-encontrar-los-ids-que-va-a-necesitar) |
| Clientes y sus contactos | `CustomersApi` | [docs](../docs/Api/CustomersApi.md) | [Clientes](06-recetas.md#clientes) |
| Importación de clientes desde Excel | `CustomersApi`, `ImportJobsApi` | [docs](../docs/Api/ImportJobsApi.md) | [Importar](06-recetas.md#importar-muchos-clientes-desde-excel) |
| Productos y servicios | `SellableItemsApi` | [docs](../docs/Api/SellableItemsApi.md) | catálogo |
| Listas de precios y precios | `PriceListsApi`, `PriceListItemsApi` | [docs](../docs/Api/PriceListsApi.md) | catálogo |
| Reglas de interés y descuento (solo lectura) | `MonetaryPoliciesApi` | [docs](../docs/Api/MonetaryPoliciesApi.md) | [Facturar una venta](06-recetas.md#facturar-una-venta) |
| Ventas | `SalesApi` | [docs](../docs/Api/SalesApi.md) | [Facturar una venta](06-recetas.md#facturar-una-venta) |
| Débitos | `DebitsApi` | [docs](../docs/Api/DebitsApi.md) | [Débitos y créditos](06-recetas.md#débitos-y-créditos) |
| Créditos | `CreditsApi` | [docs](../docs/Api/CreditsApi.md) | [Débitos y créditos](06-recetas.md#débitos-y-créditos) |
| Cobros (pagos recibidos) | `CollectionsApi` | [docs](../docs/Api/CollectionsApi.md) | [Recibir un pago](06-recetas.md#recibir-un-pago-e-imputarlo) |
| Tipo de cambio a proponer | `FxQuoteApi` | [docs](../docs/Api/FxQuoteApi.md) | antes de registrar |
| Saldos, movimientos, propuestas de imputación, estado de cuenta | `CurrentAccountsApi` | [docs](../docs/Api/CurrentAccountsApi.md) | [Cuenta corriente](06-recetas.md#ver-qué-debe-un-cliente) |
| Facturación recurrente | `SubscriptionsApi` | [docs](../docs/Api/SubscriptionsApi.md) | [Suscripciones](06-recetas.md#suscripciones-facturación-recurrente) |
| Documentos emitidos, PDF, logo (solo lectura) y plantillas | `DocumentsApi` | [docs](../docs/Api/DocumentsApi.md) | [Documentos](06-recetas.md#documentos-y-pdf) |
| Impuestos | `TaxesApi` | [docs](../docs/Api/TaxesApi.md) | antes de crear una venta |
| Correos enviados a los clientes | `NotificationsApi` | [docs](../docs/Api/NotificationsApi.md) | seguimiento |
| Países, monedas, tipos de documento (solo lectura) | `CountriesApi`, `CurrenciesApi`, `DocumentTypesApi` | [docs](../docs/Api) | [Preparación](06-recetas.md#preparación-encontrar-los-ids-que-va-a-necesitar) |
| Avance de la configuración | `AccountsReceivableApi` | [docs](../docs/Api/AccountsReceivableApi.md) | monitoreo |

## Cómo se nombra un método

El método se nombra como la operación: **verbo + cosa** (en inglés).

| Prefijo | Qué hace | Ejemplo |
|---|---|---|
| `list…` | Una página de filas | `listCustomers` |
| `get…` | Una fila por id | `getCustomer` |
| `create…` | Crea y responde el id | `createCustomer` |
| `update…` | Cambia campos | `updateCustomer` |
| `delete…` | Borra un borrador | `deleteSale` |
| `register…` | Oficializa un borrador | `registerSale` |
| `void…` | Anula un documento registrado | `voidSale` |
| `activate…`, `deactivate…` | Enciende o apaga un registro | `deactivateCustomer` |
| `download…` | Devuelve un archivo | `downloadDocumentPdf` |

De cada método existen dos variantes:

- `xxxWithHttpInfo(...)` devuelve `[respuesta, estado, encabezados]` en lugar de solo la respuesta. La necesita para leer encabezados como `Content-Range`.
- `xxxAsync(...)` devuelve una promesa, para llamadas concurrentes con Guzzle.

## Dónde está documentado cada modelo

Cada objeto de pedido y de respuesta tiene una página en [`docs/Model`](../docs/Model). Los que más va a usar:

| Modelo | Qué es |
|---|---|
| `CreateCustomerRequest`, `Customer` | Un cliente: lo que envía y lo que lee |
| `CreateSaleRequest`, `CommercialTransaction` | Una venta (también débito, crédito y cobro cuando los lee) |
| `CommercialTransactionItemInput` | Una línea de una venta, un débito o un crédito |
| `CreateCollectionRequest`, `AllocationInput` | Un cobro y los documentos que paga |
| `FxRateInput` | El tipo de cambio necesario para registrar |
| `CreatedResource` | La respuesta de todo `create…`: solo el `id` |
| `ErrorResponse` | El cuerpo de un error |

## El contrato de la API

La descripción exacta de la API desde la que se generó este paquete es [`openapi/timci-openapi-public.json`](../openapi/timci-openapi-public.json) (OpenAPI 3.1). Puede abrirla en Postman o en Swagger UI, o usarla para generar un cliente en otro lenguaje.

Si algo de esta guía y de ese archivo no coinciden, el archivo tiene razón: avise a Timci.
