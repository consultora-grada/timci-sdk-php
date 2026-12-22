# grada/timci-api-client

> **In English:** PHP client for the **Timci REST API** (accounts receivable). Install it with `composer require grada/timci-api-client:^1.4`. The documentation in this repository is written in **Spanish**, because Timci's customers are Spanish-speaking; class, method and parameter names, error codes and all code are in English, and the generated API reference in [`docs/`](docs) follows the API contract. The code in [`examples/`](examples) is runnable and its comments are in Spanish.

Cliente PHP de la **API REST de Timci**: cuentas a cobrar para su negocio. Con él, su sistema puede administrar clientes y el catálogo comercial, emitir ventas, débitos y créditos, registrar cobros e imputarlos a lo que cada cliente debe, leer cuentas corrientes y descargar los documentos que emite Timci.

> **¿Es nuevo aquí? Empiece por la [guía](guide/README.md).** Le dice qué leer y en qué orden, y trae ejemplos que se pueden ejecutar. Esta página es solo la versión de 5 minutos.

- Paquete `grada/timci-api-client`, espacio de nombres `Grada\TimciApi`
- PHP **8.2 o superior** con `curl`, `json` y `mbstring`; Guzzle 7 (lo instala Composer)
- Dirección de la API: `https://api.timci.global` (ya es la predeterminada; **no** agregue `/v1`, cada ruta ya lo incluye)

## Qué necesita de Timci

| Necesita | Qué es |
|---|---|
| **Un usuario de sistema** | Un correo y una contraseña creados para su integración. Vea [Obtener su usuario](#obtener-su-usuario). |
| **Su organización** | Timci la llama *tenant*. No hace falta que le den su id: la primera llamada del ejemplo de abajo lo pregunta. |

### Obtener su usuario

Usted no puede crearlo: la API pública no tiene forma de crear usuarios. **Lo crea Timci**, así que pídaselo a su contacto en Timci. Indíquele:

1. **Para qué organización** (empresa) trabaja la integración.
2. **Qué hará su sistema**: por ejemplo «crear clientes, emitir ventas y registrar cobros», o «solo leer cuentas corrientes». Timci decide qué darle; una lista corta se aprueba más fácil.
3. **Quién recibe las credenciales** de su lado.

Recibirá un correo y una contraseña de un **usuario de sistema**, uno por integración (así se puede dar de baja uno sin afectar a los demás). Timci le asigna el rol `integrator`, pensado para sistemas externos:

- **Puede**: clientes y contactos, el catálogo comercial, ventas, débitos, créditos, cobros, suscripciones, cuentas corrientes, documentos, y consultar impuestos, países, monedas, tipos de documento y los datos de su organización.
- **No puede**: cambiar los datos, las opciones de cobro, el logo ni las políticas monetarias de su organización; crear o cambiar países, monedas o tipos de documento; ver rebotes de correo ni alertas; administrar usuarios, roles ni organizaciones. Esas operaciones no están en este SDK.

Si necesita algo que el rol no da, pídaselo a Timci; no busque un rodeo. Guarde la contraseña en un gestor de secretos o en una variable de entorno, nunca en el repositorio.

## Instalación

```bash
composer require grada/timci-api-client:^1.4
```

## Su primera llamada

```php
<?php

use Grada\TimciApi\Api\AuthenticationApi;
use Grada\TimciApi\Api\AuthorizationApi;
use Grada\TimciApi\Api\CustomersApi;
use Grada\TimciApi\Configuration;
use Grada\TimciApi\Model\LoginRequest;

require 'vendor/autoload.php';

// La configuración guarda la dirección de la API y, después de iniciar sesión, su token de acceso.
$config = new Configuration();

// 1. Inicie sesión. "email" y "password" son los de su usuario de sistema.
$tokens = (new AuthenticationApi(client: null, config: $config))->login(
    login_request: new LoginRequest(['email' => 'erp@ejemplo.com', 'password' => 'su-contraseña']),
);

// 2. Guarde el token de acceso en la configuración: cada llamada posterior lo envía como "Authorization: Bearer ...".
$config->setAccessToken($tokens->getAccessToken());

// 3. Pregunte en qué organización (tenant) trabaja. Casi todas las llamadas necesitan su id.
$tenants = (new AuthorizationApi(client: null, config: $config))->listMyTenants()->getTenants();
$tenantId = $tenants[0]->getId();

// 4. Liste los primeros 10 clientes.
//    sort:  texto JSON con el campo y el sentido, ["name","ASC"] o ["name","DESC"]
//    range: texto JSON [primera,última], desde cero y con ambas incluidas: [0,9] son las filas 0 a 9
$customers = (new CustomersApi(client: null, config: $config))->listCustomers(
    tenant_id: $tenantId,
    sort: '["name","ASC"]',
    range: '[0,9]',
);

foreach ($customers as $customer) {
    echo $customer->getName() . "\n";
}
```

Dos hábitos que evitan casi todos los errores, ambos explicados en la guía:

- **Pase siempre los argumentos por nombre** (`tenant_id: $tenantId`). El orden de los parámetros no es el mismo en todas las operaciones.
- **Los importes son textos**: `'1250.50'`, nunca `1250.5`.

## Adónde ir después

| Quiero... | Leer |
|---|---|
| Saber qué leer y en qué orden | [guide/README.md](guide/README.md) |
| Entender el inicio de sesión, los tokens y cómo renovarlos | [guide/02-autenticacion.md](guide/02-autenticacion.md) |
| Escribir pedidos correctos (nombres, importes, fechas, listados) | [guide/03-convenciones.md](guide/03-convenciones.md) |
| Crear cosas sin crearlas dos veces | [guide/04-idempotencia.md](guide/04-idempotencia.md) |
| Manejar errores y reintentar | [guide/05-errores.md](guide/05-errores.md) |
| Hacer una tarea concreta (cliente, venta, cobro...) | [guide/06-recetas.md](guide/06-recetas.md) y los scripts de [`examples/`](examples) |
| Encontrar el método de una operación | [guide/07-referencia.md](guide/07-referencia.md) |

## Versiones

La versión de la API va en la URL (`/v1`); un cambio incompatible iría en `/v2`. El `MAJOR.MINOR` de este paquete es el del contrato de la API desde el que se generó; el parche es propio. `^1.4` es seguro dentro de `/v1`. La única excepción fue pasar de `1.2` a `1.3`, que quitó los métodos que el rol `integrator` nunca podía usar. Qué cambió en cada versión: [CHANGELOG.md](CHANGELOG.md).

## Desarrollar este paquete

`src/` y `docs/` se generan desde el contrato público: no los edite a mano. `guide/` y `examples/` se escriben a mano y las pruebas los ejecutan.

```bash
scripts/regenerate.sh ../timciai-backend/timci-openapi-public.json   # necesita Java y Node
composer install && vendor/bin/phpunit
```

Revise el diff, agregue una línea a `CHANGELOG.md` y etiquete la versión. El CI regenera desde `openapi/` y falla si `src/` o `docs/` no coinciden, corre las pruebas en el PHP más viejo y el más nuevo soportados, y ejecuta cada ejemplo contra un reemplazo de la API.

## Licencia

[MIT](LICENSE). La licencia cubre solo esta biblioteca cliente; el uso de la API de Timci se rige por los términos de servicio de su cuenta de Timci.
