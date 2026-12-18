# Changelog

Contract version `MAJOR.MINOR` is the SDK's; see the README, section *Versions*.

## Unreleased (contract 1.2.0)

- **Fixed: 37 operations that answer `204` (no body) threw `ApiException: Error JSON decoding server response` although the call had worked**, among them `registerSale`, `registerDebit`, `registerCredit`, `registerCollection`, `registerSubscription` and `logout`. The contract declared a JSON body for them; now it declares none and the methods return normally. If you caught that exception around a register call, you can remove the workaround.
- **Fixed: `downloadCurrentAccountStatementPdf` and `downloadCustomerImportTemplate` returned `null`.** They now return the file (`\SplFileObject`).
- Documentation: new [guide](guide/README.md) (first call, authentication, conventions, idempotency, errors, recipes, reference) and runnable [examples](examples), which the tests execute against a stand-in of the API.

## 1.1.0 - 2026-12-17

- First release, generated from contract 1.1.0 (146 operations, 136 models). Shared shapes have real names (`ErrorResponse`, `CommercialTransaction`, `Customer`, `CreatedResource`, `TokenPair`...).

