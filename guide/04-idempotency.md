# 4. Idempotency: writing without duplicating

## The problem

You send "create this sale". The network fails before the answer arrives. Did the sale get created? You do not know. If you send it again you may bill the customer twice; if you do not, you may lose the sale.

The API solves this with an **`Idempotency-Key`**: a text you invent that identifies *this attempt to do this operation*. If the API receives the same key again with the same request, it does **not** do it twice: it answers the result of the first time.

## Which calls need it

Every write: `POST`, `PUT`, `PATCH` and `DELETE`. In the SDK it is the argument **`idempotency_key`**. Without it the API answers `400` (`IDEMPOTENCY_KEY_REQUIRED`).

Only these writes do not need it: `login`, `refreshTokens`, `logout`, `calculateTaxes`, and the two allocation previews (`proposeAllocations`, `previewAllocationEffects`), because they do not change anything. Reads (`GET`) never take it.

## What a key is, and what it is not

A key is a **random identifier**. Use a UUID:

```php
function newIdempotencyKey(): string
{
    $bytes = random_bytes(16);
    $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40);   // version 4
    $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);

    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4));
}
// e.g. "5f0c8a52-3d1e-4b7a-9c26-8e4f1a0b7d93"
```

(If you already use `ramsey/uuid`, `Uuid::uuid4()->toString()` is the same.)

The key is **not** your order number, your invoice number or any business data. It identifies the *attempt*. Two different operations must never share a key, even if they look alike.

## The rule, in one line

> **One new key per operation. The same key to retry that same operation.**

| Situation | Key |
|---|---|
| A new sale | A **new** key |
| The call timed out; you send the same sale again | The **same** key |
| The call answered `400`; you fixed the body and send it again | A **new** key (the failed answer is stored for the key) |
| Another sale for the same customer | A **new** key |

## The pattern that makes it work

The key must **exist before the first attempt and survive a crash**. If you generate it inside the call, a retry makes a different one and the protection is gone.

1. Decide that you must create the operation (for example, order 4521 must be billed).
2. **Generate the key and save it** next to your own record (a column such as `timci_idempotency_key` in your orders table).
3. Send the call with that key.
4. If it fails with a doubt (timeout, `5xx`, no connection), **send it again with the saved key**. Repeat as many times as needed.
5. When it answers success, save the id it returned, and the key is no longer needed.

```php
// 1-2. Once per order: create and store the key together with the order.
$order->idempotencyKey ??= newIdempotencyKey();
$order->save();

// 3-4. Every attempt for this order uses the stored key.
$created = $salesApi->createSale(
    tenant_id: $tenantId,
    idempotency_key: $order->idempotencyKey,
    create_sale_request: $body,
);

// 5. Keep the id Timci gave you.
$order->timciSaleId = $created->getId();
$order->save();
```

A retry helper is in [Errors](05-errors.md#retrying).

## What the API answers

| Situation | Answer | What to do |
|---|---|---|
| First time with that key | The normal answer | Nothing. |
| Same key, same request, already done | The **original** answer, with the header `Idempotent-Replayed: true` | Use it as if it were the first. |
| No key | `400` `IDEMPOTENCY_KEY_REQUIRED` | Add `idempotency_key`. |
| Empty key or over 255 characters | `400` `IDEMPOTENCY_KEY_INVALID` | Use a UUID. |
| Same key, **different** request | `422` `IDEMPOTENCY_KEY_MISMATCH` | You reused a key for something else. Use a new one. |
| The first attempt is **still running** | `409` `IDEMPOTENCY_IN_PROGRESS` | Wait 1, 2, 4 seconds and retry **with the same key**. |
| It was recorded but the answer is gone | `409` `IDEMPOTENCY_RESPONSE_UNAVAILABLE` | **Do not retry, and do not send it with a new key**: it may have been applied. Read the resource to find out. |

## Details worth knowing

- A key is valid for **24 hours**. After that it counts as a new key.
- Keys are separate per organization and per user.
- "The same request" means the same operation, the same path, the same query and the same body. If you change the body, it is another request.
- A **4xx answer is stored too**: if you repeat the same key and the same request after fixing the cause elsewhere, you get the stored error for 24 hours. After a `400`, fix the request and use a **new** key.
- `401`, `403`, `429` and `5xx` answers are **not** stored, so the same key can be retried after them.
- For file uploads (the customer import, the logo) always use a new key for a new file.

Next: [5. Errors](05-errors.md).
