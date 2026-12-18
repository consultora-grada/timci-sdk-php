# 4. Idempotencia: escribir sin duplicar

## El problema

Usted envía «crear esta venta». La red falla antes de que llegue la respuesta. ¿Se creó la venta? No lo sabe. Si la envía de nuevo, puede facturarle dos veces al cliente; si no la envía, puede perder la venta.

La API lo resuelve con un **`Idempotency-Key`**: un texto que usted inventa y que identifica *este intento de hacer esta operación*. Si la API recibe la misma clave otra vez con el mismo pedido, **no** lo hace dos veces: responde el resultado de la primera.

## Qué llamadas la necesitan

Toda escritura: `POST`, `PUT`, `PATCH` y `DELETE`. En el SDK es el argumento **`idempotency_key`**. Sin ella, la API responde `400` (`IDEMPOTENCY_KEY_REQUIRED`).

Solo estas escrituras no la necesitan: `login`, `refreshTokens`, `logout`, `calculateTaxes` y las dos vistas previas de imputación (`proposeAllocations`, `previewAllocationEffects`), porque no cambian nada. Las lecturas (`GET`) nunca la reciben.

## Qué es una clave y qué no es

Una clave es un **identificador aleatorio**. Use un UUID:

```php
function newIdempotencyKey(): string
{
    $bytes = random_bytes(16);
    $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40);   // versión 4
    $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);

    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4));
}
// por ejemplo "5f0c8a52-3d1e-4b7a-9c26-8e4f1a0b7d93"
```

(Si ya usa `ramsey/uuid`, `Uuid::uuid4()->toString()` es lo mismo.)

La clave **no** es su número de pedido, su número de factura ni ningún dato del negocio. Identifica el *intento*. Dos operaciones distintas nunca deben compartir una clave, aunque se parezcan.

## La regla, en una línea

> **Una clave nueva por operación. La misma clave para reintentar esa misma operación.**

| Situación | Clave |
|---|---|
| Una venta nueva | Una clave **nueva** |
| La llamada agotó el tiempo; envía la misma venta de nuevo | La **misma** clave |
| La llamada respondió `400`; corrigió el cuerpo y la envía otra vez | Una clave **nueva** (la respuesta fallida queda guardada para esa clave) |
| Otra venta para el mismo cliente | Una clave **nueva** |

## El patrón que hace que funcione

La clave debe **existir antes del primer intento y sobrevivir a una caída**. Si la genera dentro de la llamada, un reintento fabrica otra distinta y se pierde la protección.

1. Decida que debe crear la operación (por ejemplo, hay que facturar el pedido 4521).
2. **Genere la clave y guárdela** junto a su propio registro (una columna como `timci_idempotency_key` en su tabla de pedidos).
3. Envíe la llamada con esa clave.
4. Si falla con una duda (timeout, `5xx`, sin conexión), **envíela de nuevo con la clave guardada**. Repita cuantas veces haga falta.
5. Cuando responda éxito, guarde el id que devolvió; la clave ya no hace falta.

```php
// 1-2. Una vez por pedido: cree la clave y guárdela junto con el pedido.
$order->idempotencyKey ??= newIdempotencyKey();
$order->save();

// 3-4. Cada intento de este pedido usa la clave guardada.
$created = $salesApi->createSale(
    tenant_id: $tenantId,
    idempotency_key: $order->idempotencyKey,
    create_sale_request: $body,
);

// 5. Guarde el id que le dio Timci.
$order->timciSaleId = $created->getId();
$order->save();
```

Hay una función para reintentar en [Errores](05-errores.md#reintentar).

## Qué responde la API

| Situación | Respuesta | Qué hacer |
|---|---|---|
| Primera vez con esa clave | La respuesta normal | Nada. |
| Misma clave, mismo pedido, ya hecho | La respuesta **original**, con el encabezado `Idempotent-Replayed: true` | Úsela como si fuera la primera. |
| Sin clave | `400` `IDEMPOTENCY_KEY_REQUIRED` | Agregue `idempotency_key`. |
| Clave vacía o de más de 255 caracteres | `400` `IDEMPOTENCY_KEY_INVALID` | Use un UUID. |
| Misma clave, pedido **distinto** | `422` `IDEMPOTENCY_KEY_MISMATCH` | Usó una clave para otra cosa. Use una nueva. |
| El primer intento **sigue en curso** | `409` `IDEMPOTENCY_IN_PROGRESS` | Espere 1, 2, 4 segundos y reintente **con la misma clave**. |
| Quedó registrado pero la respuesta ya no está | `409` `IDEMPOTENCY_RESPONSE_UNAVAILABLE` | **No reintente ni lo envíe con una clave nueva**: puede haberse aplicado. Lea el recurso para averiguarlo. |

## Detalles que conviene saber

- Una clave vale **24 horas**. Pasado ese plazo cuenta como una clave nueva.
- Las claves son independientes por organización y por usuario.
- «El mismo pedido» significa la misma operación, la misma ruta, la misma consulta y el mismo cuerpo. Si cambia el cuerpo, es otro pedido.
- **Una respuesta 4xx también se guarda**: si repite la misma clave y el mismo pedido después de corregir la causa en otro lado, recibe el error guardado durante 24 horas. Después de un `400`, corrija el pedido y use una clave **nueva**.
- Las respuestas `401`, `403`, `429` y `5xx` **no** se guardan, así que se puede reintentar con la misma clave después de ellas.
- En las cargas de archivos (la importación de clientes, el logo) use siempre una clave nueva para un archivo nuevo.

Siguiente: [5. Errores](05-errores.md).
