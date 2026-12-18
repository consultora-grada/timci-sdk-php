# Timci PHP client: start here

This guide is for a PHP developer who has to integrate a system (an ERP, a billing app, a script) with Timci. After reading the first three pages you can log in, read data and write it safely.

## Reading order

| # | Page | You learn | Time |
|---|---|---|---|
| 1 | [First call](01-first-call.md) | Install, log in, run a first request, read the answer | 10 min |
| 2 | [Authentication](02-authentication.md) | Tokens, how long they last, refreshing them without getting locked out | 10 min |
| 3 | [Conventions](03-conventions.md) | How to write requests: named arguments, models, amounts, dates, lists, files | 15 min |
| 4 | [Idempotency](04-idempotency.md) | The `Idempotency-Key` every write needs, and how to retry without duplicating | 10 min |
| 5 | [Errors](05-errors.md) | What the API answers when something is wrong, and what to do about each case | 10 min |
| 6 | [Recipes](06-recipes.md) | Step by step: customers, sales, collections and allocations, current accounts, documents | as needed |
| 7 | [Reference](07-reference.md) | Which class and method does each task, and where each is documented | as needed |

Pages 1 to 5 are the foundation. Page 6 is where you look things up when you build each feature.

## Runnable examples

The folder [`examples/`](../examples) has one script per task. Each one is complete and runs as it is:

```bash
export TIMCI_EMAIL=erp@example.com
export TIMCI_PASSWORD='your-password'
php examples/01-first-call.php
```

| Script | What it does |
|---|---|
| `01-first-call.php` | Logs in, finds your organization, lists customers |
| `02-create-customer.php` | Creates a customer (looking up the ids it needs) |
| `03-sale.php` | Creates a sale as a draft, registers it, reads it back |
| `04-collection.php` | Asks the API how a payment would be applied, saves it, registers it |
| `05-current-account.php` | Balance, movements and statement PDF of a customer |
| `06-errors-and-retries.php` | Reads an error and retries a write safely |

Careful: the scripts that create things (02, 03, 04, 06) really create them in the account you log in with. Try them first with the test account Timci gave you.

## The five ideas behind the API

1. **Organization (tenant).** Everything you read or write belongs to one organization. Most operations take its id as `tenant_id`.
2. **Customer and current account.** Each customer has one *current account* per currency: the sum of what you billed minus what they paid. A positive balance is what they owe you.
3. **Four kinds of commercial document.** A **sale** (you bill), a **debit** (an extra charge), a **credit** (a discount or return in the customer's favor) and a **collection** (the customer pays).
4. **Draft, registered, voided.** A document starts as a **draft** you can still change or delete. **Registering** it makes it official: it gets its number, the balance moves and Timci issues its document. A registered document cannot be edited; it is **voided**, which leaves a reverse entry.
5. **Allocation (imputación).** A collection (or a credit) says which open sales and debits it pays. That decides which ones are closed and which stay with a balance.

## Words you will meet

| Word | Meaning |
|---|---|
| System user | The email and password Timci created for your integration. |
| Tenant / organization / entity | Your company inside Timci. The id of the organization is the one you pass as `tenant_id`, and it is also the `entity_id` of your own data. |
| Price list, sellable item | Your catalog: products or services you sell and their prices. |
| Monetary policy | The rule for interest or discounts on a document that is paid late or early. |
| Payment option | A way a customer pays you (bank transfer, cash...), set up in your organization. |
| Permission | What a role may do (for example `sales.register`). If your user lacks it, the answer is `403`. |

## If something does not work

1. Read the status and the `code` of the error ([Errors](05-errors.md)): they say whether the problem is the token, the permissions or the request.
2. Look at the operation's page in [`docs/Api`](../docs/Api): it lists every parameter and what it answers.
3. Compare with the matching script in [`examples/`](../examples).
