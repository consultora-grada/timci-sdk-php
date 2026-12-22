# Changelog

La versión del contrato `MAJOR.MINOR` es la del SDK; vea el README, sección *Versiones*.

## 1.4.0 - 2026-12-22

- **Nuevo:** los contactos de un cliente tienen la casilla `notifyPriceChanges` («Avisar cambios de precio»), en `CustomerContact`, `CustomerContactInput`, `UpdateCustomerContactRequest` y `ReplaceCustomerContactInput`. Es opcional en todas las operaciones, también al reemplazar los contactos de un cliente (donde las otras cinco casillas siguen siendo obligatorias). Si no la envía, un contacto nuevo queda en `true` y uno existente conserva su valor: su sistema no necesita cambiar nada.

## 1.3.0 - 2026-12-21

- **Cambio incompatible:** se quitan 26 métodos que el rol `integrator` nunca podía usar (respondían `403`), con sus modelos. Es una excepción a la regla de versiones, hecha mientras nadie usaba el paquete.
  - `CountriesApi`, `CurrenciesApi`, `DocumentTypesApi` y `MonetaryPoliciesApi`: crear, modificar, activar y desactivar.
  - `EntitiesApi`: `updateEntity`, `updatePaymentOption`, `activatePaymentOption`, `deactivatePaymentOption`.
  - `DocumentsApi`: `uploadDocumentLogo`, `deleteDocumentLogo`.
  - `NotificationsApi`: `listEmailBounces`, `getEmailBounce`, `acknowledgeEmailBounce`.
  - `AccountsReceivableApi`: `listEmailDeliveryAlerts`.

## 1.2.3 - 2026-12-18

- **Documentación:** la guía de convenciones ya no dice que el orden entre filas iguales no está garantizado. La API desempata ahora por `id`, en la misma dirección que el orden pedido, así que las páginas de un listado no repiten ni saltan filas. Antes, con un campo de orden con valores repetidos (por ejemplo `name`), una fila podía salir en dos páginas y otra en ninguna.

## 1.2.2 - 2026-12-18

- **Documentación:** la guía de convenciones aclara que `sort` admite un solo criterio, que no hay orden compuesto y que el orden entre filas iguales no está garantizado.

## 1.2.1 - 2026-12-18

- **Documentación:** se quita del README y de la guía de autenticación lo que decía sobre cambiar o rotar la contraseña. Ese procedimiento todavía no está definido.

## 1.2.0 - 2026-12-18

- **Documentación en español.** El README, la guía y los comentarios de los ejemplos pasan al español (con un párrafo en inglés al principio del README). Los nombres de clases, métodos, parámetros y códigos de error siguen en inglés. Los archivos de `guide/` y `examples/` cambian de nombre (por ejemplo `guide/02-autenticacion.md`, `examples/03-venta.php`).
- **Documentación: cómo obtener su usuario.** El README y `guide/02-autenticacion.md` explican que Timci crea el usuario de sistema (con el rol `integrator`), qué hay que decirle y qué cubre el rol.
- **Corregido: 37 operaciones que responden `204` (sin cuerpo) lanzaban `ApiException: Error JSON decoding server response` aunque la llamada había funcionado**, entre ellas `registerSale`, `registerDebit`, `registerCredit`, `registerCollection`, `registerSubscription` y `logout`. El contrato declaraba un cuerpo JSON para ellas; ahora no declara ninguno y los métodos devuelven con normalidad. Si capturaba esa excepción alrededor de un `register…`, puede quitar el rodeo.
- **Corregido: `downloadCurrentAccountStatementPdf` y `downloadCustomerImportTemplate` devolvían `null`.** Ahora devuelven el archivo (`\SplFileObject`).
- Documentación: [guía](guide/README.md) nueva (primera llamada, autenticación, convenciones, idempotencia, errores, recetas, referencia) y [ejemplos](examples) ejecutables, que las pruebas corren contra un reemplazo de la API.

## 1.1.0 - 2026-12-17

- Primera versión, generada desde el contrato 1.1.0 (146 operaciones, 136 modelos). Las formas compartidas tienen nombres reales (`ErrorResponse`, `CommercialTransaction`, `Customer`, `CreatedResource`, `TokenPair`...).
