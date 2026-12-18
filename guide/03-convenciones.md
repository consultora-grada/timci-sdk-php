# 3. Convenciones

Cómo escribir los pedidos que la API acepta y cómo leer lo que devuelve. Lea esta página una vez, completa: la mayoría de los «no funciona» son una de estas reglas.

## Argumentos con nombre, siempre

En las clases generadas **el orden de los parámetros cambia de una operación a otra**:

```php
$sales->createSale($tenant_id, $idempotency_key, $create_sale_request);     // primero el tenant
$sales->registerSale($idempotency_key, $tenant_id, $id, $fx_rate_input);    // primero la clave
$fxQuote->getFxQuote($currency_id, $tenant_id);                             // primero la moneda
```

Si los pasa por posición, un par intercambiado pasa la verificación de tipos (todos son textos) y falla después con un error confuso. **Pase cada argumento por nombre.** PHP 8 lo permite y los nombres son siempre los mismos de la documentación de la operación (`tenant_id`, `idempotency_key`, `id`, `customer_id`...):

```php
$sales->registerSale(
    idempotency_key: $key,
    tenant_id: $tenantId,
    id: $saleId,
    fx_rate_input: new FxRateInput(['fx_rate' => '1', 'fx_rate_as_of' => '2026-12-17']),
);
```

Los argumentos con nombre también permiten omitir los opcionales: `listCustomers(tenant_id: $t, range: '[0,9]')` deja `sort` y `filter` vacíos.

## Modelos: armar lo que envía

El cuerpo de un pedido es un objeto modelo. Se arma con un arreglo **cuyas claves están en `snake_case`**, o con setters:

```php
$body = new CreateCustomerRequest([
    'name' => 'Acme S.A.',
    'document_number' => '30-12345678-9',   // snake_case, aunque el campo JSON se llame documentNumber
    'default_payment_term_days' => 30,
]);

// lo mismo, con setters
$body = (new CreateCustomerRequest())
    ->setName('Acme S.A.')
    ->setDocumentNumber('30-12345678-9')
    ->setDefaultPaymentTermDays(30);
```

> **Una clave escrita en camelCase se ignora en silencio.** `'documentNumber' => '...'` no falla: el campo simplemente no viaja, y la API responde que falta `documentNumber`. Las páginas de referencia de [`docs/Model`](../docs/Model) muestran los nombres que debe usar en el arreglo. El JSON que viaja por la red está en camelCase; el SDK lo convierte por usted.

Reglas prácticas:

- Los **campos obligatorios** están marcados en la página del modelo en [`docs/Model`](../docs/Model). Envíelos todos: si falta uno, la respuesta es `400` con el campo en `source`.
- **Los campos que no están en el modelo se descartan** en la API, no se rechazan. Si un valor parece ignorarse, revise el nombre.
- Las **listas de objetos** reciben un arreglo PHP de modelos: `'items' => [new CommercialTransactionItemInput([...]), ...]`.
- Los **valores fijos** (enumeraciones) tienen constantes: `CreateCustomerRequest::PERSON_TYPE_LEGAL_PERSON`. Úselas en lugar de volver a escribir el texto.
- Los **campos que admiten nulo** aceptan `null` para decir «sin valor».

## Modelos: leer lo que recibe

Toda respuesta es un modelo con un getter por campo:

```php
$customer = $customersApi->getCustomer(tenant_id: $tenantId, id: $id);
echo $customer->getName();
echo $customer->getDefaultCurrencyId();
```

- Un campo que no aplica llega como `null`. Compruébelo antes de usarlo.
- **Sea tolerante al leer.** Pueden aparecer en la API campos opcionales nuevos y valores nuevos de una enumeración sin una versión mayor nueva. Ignore lo que no conoce; no falle ante un valor desconocido.
- **Crear responde solo el id.** `createSale`, `createCustomer`, `createCollection`... responden un `CreatedResource` con `getId()`. Para ver el documento, léalo con la llamada `get…` correspondiente.

## Dinero, cantidades y fechas

| Qué | Cómo viaja | Ejemplo |
|---|---|---|
| Importes | **Texto**, nunca un número | `'1250.50'` |
| Cantidades | Texto | `'2'`, `'0.5'` |
| Precios unitarios | Texto, hasta 6 decimales | `'12.345678'` |
| Otros importes | Texto, 2 decimales como máximo | `'105.00'` |
| Porcentajes | Texto, de 0 a 100 | `'10'` |
| Fechas | Texto `AAAA-MM-DD` | `'2026-12-17'` |
| Ids | UUID en texto | `'0b9c2b1e-7f1a-4c8e-9d6e-0e1f2a3b4c5d'` |

**Nunca use `float` para dinero.** `1250.50` como número puede volverse `1250.4999999`. Guarde los importes como textos y calcule con `bcmath` (`bcadd('1250.50', '10.25', 2)`) o una biblioteca de decimales. `date('Y-m-d')` da la fecha de hoy en el formato que la API espera.

Cada id en una ruta o en una consulta es un UUID: cualquier otra cosa responde `400`.

## Listados: orden, paginado y filtros

Toda operación de listado (`listCustomers`, `listSales`...) recibe tres argumentos opcionales, todos **textos que contienen JSON**:

| Argumento | Formato | Ejemplo |
|---|---|---|
| `sort` | `["campo","ASC"]` o `["campo","DESC"]` | `'["name","ASC"]'` |
| `range` | `[primera,última]`, desde cero, **ambas incluidas** | `'[0,24]'` = 25 filas |
| `filter` | Objeto JSON, una condición por campo | vea abajo |

`sort` admite **un solo criterio**: no existe el orden compuesto. Si manda varios pares, la API no da error y tampoco ordena por todos. Si necesita un orden por dos campos, ordene por el principal y desempate de su lado. Las filas que tienen el mismo valor en el campo de orden salen ordenadas por su identificador (`id`), en la misma dirección que el orden pedido. Por eso las páginas de un listado suman exactamente sus filas, sin repetir ni saltar ninguna, aunque el campo tenga valores repetidos.

Arme los tres con `json_encode` y nunca pelee con las comillas:

```php
$sales = $salesApi->listSales(
    tenant_id: $tenantId,
    sort: json_encode(['transactionDate', 'DESC']),
    range: json_encode([0, 24]),
    filter: json_encode([
        'customerId' => ['operator' => 'eq', 'value' => $customerId],
        'status' => ['operator' => 'eq', 'value' => 'registered'],
    ]),
);
```

Para ventas, débitos, créditos y cobros el filtro acepta `customerId`, `status`, `currencyId`, `transactionDate`, `amount`, `entityTxnNumber` y `concept`. Los operadores dependen del campo (`eq` para todos; `contains` para texto; `before`, `after` y `between` para fechas; `gt`, `lt` y `between` para importes). La página de cada listado en [`docs/Api`](../docs/Api) dice qué admite.

**La respuesta es el arreglo de filas. La cantidad total de filas no está en el cuerpo: viene en el encabezado `Content-Range`** (`customers 0-24/137`: filas 0 a 24 de 137). Para leerlo, llame a la variante del método que termina en `WithHttpInfo`, que además devuelve el estado y los encabezados:

```php
[$customers, $status, $headers] = $customersApi->listCustomersWithHttpInfo(tenant_id: $tenantId, range: '[0,24]');
$total = (int) substr(strrchr($headers['Content-Range'][0], '/'), 1);   // 137
```

Para leer **todo**, pagine hasta que una página llegue incompleta:

```php
$all = [];
$pageSize = 100;
for ($first = 0; ; $first += $pageSize) {
    $page = $customersApi->listCustomers(
        tenant_id: $tenantId,
        sort: '["name","ASC"]',
        range: json_encode([$first, $first + $pageSize - 1]),
    );
    array_push($all, ...$page);
    if (count($page) < $pageSize) {
        break;
    }
}
```

Envíe siempre un `range`, y siempre de un tamaño razonable: un listado sin límite es lento para usted y para la API. Algunos listados responden un objeto de página en lugar de un arreglo (por ejemplo `listCurrentAccountMovements` responde `getData()` y `getTotal()`); la página del método en `docs/Api` dice cuál.

## Archivos (PDF, imágenes)

Una operación que descarga un archivo (`downloadDocumentPdf`, `downloadCurrentAccountStatementPdf`...) devuelve un `SplFileObject` sobre un archivo temporal. Cópielo donde quiera; no lo lea como texto:

```php
$file = $documentsApi->downloadDocumentPdf(tenant_id: $tenantId, document_id: $documentId);
copy($file->getPathname(), '/var/invoices/' . $documentId . '.pdf');
```

El archivo temporal desaparece cuando el programa termina.

## Llamadas que responden «sin contenido»

Muchas escrituras (registrar, anular, actualizar, borrar...) responden `204`: éxito sin cuerpo. El método devuelve `null` (o nada). Si no lanza una excepción, funcionó.

## Límites

- **100 pedidos por minuto** (por IP) en general; **20 por minuto** para el inicio de sesión y la renovación. Más allá, la API responde `429` y **no ejecutó** el pedido: espere y envíelo de nuevo.
- Mantenga una sola `Configuration` y reutilice los objetos `…Api`: crearlos es barato, pero iniciar sesión de nuevo en cada llamada no lo es.

Siguiente: [4. Idempotencia](04-idempotencia.md).
