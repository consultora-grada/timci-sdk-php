# 5. Errores

## Cómo se ve una llamada fallida

Cuando la API responde un error, el método **lanza** `Grada\TimciApi\ApiException`. Lleva tres cosas:

| Método | Qué da |
|---|---|
| `getCode()` | El estado HTTP (`400`, `401`, `404`...). `0` significa que no hubo respuesta alguna (red). |
| `getResponseBody()` | El cuerpo de la respuesta, como texto JSON. |
| `getResponseHeaders()` | Los encabezados de la respuesta. |

El cuerpo tiene siempre la misma forma:

```json
{ "errors": [ { "code": "VALIDATION", "message": "body must have required property 'name'", "source": "name" } ] }
```

- `code`: un nombre estable para el problema. **Decida por el estado HTTP y por `code`**, nunca por el texto de `message`, que puede cambiar.
- `message`: una frase para una persona. Sirve para los registros (logs). Puede venir en inglés.
- `source`: el campo que falló (`name`, `lines[0].amount`, `id`), o `*` cuando no se trata de un campo.

## Leer un error

```php
use Grada\TimciApi\ApiException;

function errorsOf(ApiException $e): array
{
    $body = json_decode((string) $e->getResponseBody(), true);

    return is_array($body) ? ($body['errors'] ?? []) : [];
}

try {
    $customersApi->createCustomer(tenant_id: $tenantId, idempotency_key: $key, create_customer_request: $body);
} catch (ApiException $e) {
    $status = $e->getCode();
    foreach (errorsOf($e) as $error) {
        error_log("HTTP $status {$error['code']} on {$error['source']}: {$error['message']}");
    }
}
```

## Qué significa cada estado y qué hacer

| Estado | `code` | Significado | Qué hacer |
|---|---|---|---|
| `400` | `VALIDATION` | El pedido está mal: falta un campo obligatorio, un valor tiene mal el formato, un id no es un UUID. `source` nombra el campo. | Corrija el pedido. **No lo reintente tal cual.** |
| `400` | otros (`VOID_BLOCKED_BY_ALLOCATIONS`, `ALLOCATION_TARGET_UNAVAILABLE`...) | Una regla de negocio lo rechazó. El `message` dice cuál. | Léalo y vea la tabla de abajo. |
| `401` | `UNAUTHORIZED`, `INVALID_CREDENTIALS`, `INVALID_OR_EXPIRED_TOKEN` | Sin token válido, o correo o contraseña incorrectos. | Renueve el token una vez ([Autenticación](02-autenticacion.md)). Si el propio inicio de sesión da `401`, la contraseña está mal. |
| `403` | `FORBIDDEN`, `FORBIDDEN_*` | Su usuario no tiene el permiso. | Pídale a Timci que lo agregue al rol. Reintentar no cambia nada. |
| `404` | `NOT_FOUND` | El recurso no existe, pertenece a otra organización o el id está mal. | Revise el id y el `tenant_id`. |
| `409` | `CONFLICT_CONCURRENT_UPDATE` | Alguien cambió lo mismo en el mismo momento. | Léalo de nuevo y reintente. |
| `409` | `IDEMPOTENCY_IN_PROGRESS` | El primer intento con esa clave sigue en curso. | Espere y reintente con la **misma** clave. |
| `409` | `IDEMPOTENCY_RESPONSE_UNAVAILABLE` | Quedó registrado, pero la respuesta ya no está. | **No reintente.** Lea el recurso para ver si se aplicó. |
| `413` / `415` | `PAYLOAD_TOO_LARGE` / `UNSUPPORTED_MEDIA_TYPE` | Cuerpo demasiado grande o formato incorrecto. | Corrija el pedido. |
| `422` | `IDEMPOTENCY_KEY_MISMATCH` | Se usó la misma clave para un pedido distinto. | Use una clave nueva. |
| `429` | `RATE_LIMITED`, `PDF_RENDER_BUSY` | Demasiados pedidos, o el servicio de PDF está ocupado. El pedido **no** se ejecutó. | Espere unos segundos y envíelo de nuevo. |
| `500` y más | `INTERNAL_ERROR`... | Una falla del servidor. | Reintente **con la misma clave**; si persiste, avise a Timci con la hora de la llamada. |

Una ruta puede responder su propio `code` para una regla de negocio; siempre viene dentro del mismo cuerpo.

### Reglas de negocio que probablemente encuentre

| `code` | Cuándo | Qué hacer |
|---|---|---|
| `VOID_BLOCKED_BY_ALLOCATIONS` | Anula una venta o un débito al que se imputaron otros documentos, o un cobro cuyo recargo pagó otro cobro. No se cambió nada. | El error trae una lista `blockers` con los documentos que lo impiden. Anule esos primero (o reemplace sus imputaciones) y después anule este. |
| `ALLOCATION_TARGET_UNAVAILABLE` | Un cobro se imputa a un documento que se anuló o que ya no está disponible. | Pida una propuesta nueva (`proposeAllocations`) y use sus líneas. |
| `Allocation amount exceeds what the target settles` | Imputó a un documento más de lo que acepta. | Impute como máximo el `settlementAmount` de la línea. |

Los `blockers` y otros campos adicionales vienen en el mismo cuerpo JSON; léalos de `getResponseBody()`.

## Reintentar

Las reglas, en orden:

1. **Nunca reintente un `4xx`** (salvo `409 IDEMPOTENCY_IN_PROGRESS` y `429`). El pedido está mal o fue rechazado; repetirlo da la misma respuesta.
2. **Reintente las fallas de red (`0`), los `5xx`, los `429` y el `409 IDEMPOTENCY_IN_PROGRESS`.**
3. **Las escrituras, solo con la misma `idempotency_key` en cada intento** ([Idempotencia](04-idempotencia.md)). Así reintentar es seguro.
4. **Espere entre intentos**, más cada vez: 1, 2, 4 segundos. Deténgase después de tres o cuatro.

```php
function withRetries(callable $send, int $attempts = 4): mixed
{
    for ($attempt = 1; ; $attempt++) {
        try {
            return $send();
        } catch (ApiException $e) {
            $status = $e->getCode();
            $code = errorsOf($e)[0]['code'] ?? '';
            $retryable = $status === 0 || $status === 429 || $status >= 500
                || ($status === 409 && $code === 'IDEMPOTENCY_IN_PROGRESS');
            if (!$retryable || $attempt >= $attempts) {
                throw $e;
            }
            sleep(2 ** ($attempt - 1));
        }
    }
}

$key = newIdempotencyKey();   // se crea UNA vez, antes del primer intento
withRetries(fn () => $salesApi->registerSale(
    idempotency_key: $key,
    tenant_id: $tenantId,
    id: $saleId,
    fx_rate_input: $fx,
));
```

Es el mismo código de [`examples/06-errores-y-reintentos.php`](../examples/06-errores-y-reintentos.php), que las pruebas ejecutan.

## Errores que no son `ApiException`

- Un **tipo** equivocado en el código (`InvalidArgumentException`, `TypeError`) es un defecto de su código: corríjalo, no reintente.
- Una respuesta que el SDK no puede leer también lanza `ApiException`, con el cuerpo en `getResponseBody()`; guárdelo para el pedido de soporte.

Siguiente: [6. Recetas](06-recetas.md).
