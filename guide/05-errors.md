# 5. Errors

## What a failed call looks like

When the API answers an error, the method **throws** `Grada\TimciApi\ApiException`. It carries three things:

| Method | What it gives |
|---|---|
| `getCode()` | The HTTP status (`400`, `401`, `404`...). `0` means there was no answer at all (network). |
| `getResponseBody()` | The body of the answer, as JSON text. |
| `getResponseHeaders()` | The headers of the answer. |

The body has always the same shape:

```json
{ "errors": [ { "code": "VALIDATION", "message": "body must have required property 'name'", "source": "name" } ] }
```

- `code`: a stable name for the problem. **Decide by the HTTP status and by `code`**, never by the text of `message`, which can change.
- `message`: a sentence for a person. Good for logs.
- `source`: the field that failed (`name`, `lines[0].amount`, `id`), or `*` when it is not about one field.

## Reading an error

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

## What each status means, and what to do

| Status | `code` | Meaning | What to do |
|---|---|---|---|
| `400` | `VALIDATION` | The request is wrong: a required field is missing, a value has the wrong format, an id is not a UUID. `source` names the field. | Fix the request. **Do not retry as it is.** |
| `400` | others (`VOID_BLOCKED_BY_ALLOCATIONS`, `ALLOCATION_TARGET_UNAVAILABLE`...) | A business rule refused it. The `message` says which. | Read it, and see the table below. |
| `401` | `UNAUTHORIZED`, `INVALID_CREDENTIALS`, `INVALID_OR_EXPIRED_TOKEN` | No valid token, or wrong email or password. | Refresh the token once ([Authentication](02-authentication.md)). If login itself gives `401`, the password is wrong. |
| `403` | `FORBIDDEN`, `FORBIDDEN_*` | Your user lacks the permission. | Ask Timci to add it to the role. Retrying changes nothing. |
| `404` | `NOT_FOUND` | The resource does not exist, belongs to another organization, or the id is wrong. | Check the id and the `tenant_id`. |
| `409` | `CONFLICT_CONCURRENT_UPDATE` | Someone changed the same thing at the same moment. | Read it again and retry. |
| `409` | `IDEMPOTENCY_IN_PROGRESS` | The first attempt with that key is still running. | Wait and retry with the **same** key. |
| `409` | `IDEMPOTENCY_RESPONSE_UNAVAILABLE` | Recorded, but the answer is gone. | **Do not retry.** Read the resource to see whether it was applied. |
| `413` / `415` | `PAYLOAD_TOO_LARGE` / `UNSUPPORTED_MEDIA_TYPE` | Body too large or wrong format. | Fix the request. |
| `422` | `IDEMPOTENCY_KEY_MISMATCH` | The same key was used for a different request. | Use a new key. |
| `429` | `RATE_LIMITED`, `PDF_RENDER_BUSY` | Too many requests, or the PDF service is busy. The request was **not** executed. | Wait a few seconds and send it again. |
| `500` and above | `INTERNAL_ERROR`... | A failure on the server. | Retry **with the same key**; if it persists, contact Timci with the time of the call. |

A route can answer its own `code` for a business rule; it always comes inside the same body.

### Business rules you will probably meet

| `code` | When | What to do |
|---|---|---|
| `VOID_BLOCKED_BY_ALLOCATIONS` | You void a sale or debit that other documents were applied to, or a collection whose surcharge another collection paid. Nothing was changed. | The error has a list `blockers` with the documents in the way. Void those first (or replace their allocations), then void this one. |
| `ALLOCATION_TARGET_UNAVAILABLE` | A collection allocates to a document that was voided or is no longer available. | Ask for a new proposal (`proposeAllocations`) and use its lines. |
| `Allocation amount exceeds what the target settles` | You applied more to a document than it accepts. | Apply at most the line's `settlementAmount`. |

The `blockers` and other extra fields come in the same JSON body; read them from `getResponseBody()`.

## Retrying

Rules, in order:

1. **Never retry a `4xx`** (except `409 IDEMPOTENCY_IN_PROGRESS` and `429`). The request is wrong or refused; repeating it gives the same answer.
2. **Retry network failures (`0`), `5xx`, `429` and `409 IDEMPOTENCY_IN_PROGRESS`.**
3. **Writes only with the same `idempotency_key` on every attempt** ([Idempotency](04-idempotency.md)). Then retrying is safe.
4. **Wait between attempts**, longer each time: 1, 2, 4 seconds. Stop after three or four.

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

$key = newIdempotencyKey();   // created ONCE, before the first attempt
withRetries(fn () => $salesApi->registerSale(
    idempotency_key: $key,
    tenant_id: $tenantId,
    id: $saleId,
    fx_rate_input: $fx,
));
```

This is the same code as [`examples/06-errors-and-retries.php`](../examples/06-errors-and-retries.php), which is run by the tests.

## Errors that are not `ApiException`

- A wrong **type** in the code (`InvalidArgumentException`, `TypeError`) is a bug in your code: fix it, do not retry.
- A response the SDK cannot read raises `ApiException` too, with the body in `getResponseBody()`; keep it for the support request.

Next: [6. Recipes](06-recipes.md).
