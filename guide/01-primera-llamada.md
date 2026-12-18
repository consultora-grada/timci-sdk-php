# 1. Primera llamada

Al terminar esta página habrá iniciado sesión y listado sus clientes desde PHP.

## Qué necesita

- **PHP 8.2 o superior**, con las extensiones `curl`, `json` y `mbstring` (casi toda instalación las tiene).
- **Composer**.
- El **correo y la contraseña de su usuario de sistema**, que Timci crea para su integración (vea [cómo obtenerlo](02-autenticacion.md#obtener-su-usuario)). Nada más: la dirección de la API ya viene incorporada en el paquete.

## Instalación

En su proyecto:

```bash
composer require grada/timci-api-client:^1.2
```

Cargue el autoloader de Composer una sola vez, al comienzo de su programa:

```php
require 'vendor/autoload.php';
```

## Cómo está organizado el paquete

| Pieza | Dónde | Qué es |
|---|---|---|
| `Configuration` | `Grada\TimciApi\Configuration` | La dirección de la API y su token de acceso. Usted crea una y se la entrega a cada objeto `…Api`. |
| Clases `…Api` | `Grada\TimciApi\Api\…` | Una clase por área: `CustomersApi`, `SalesApi`, `CollectionsApi`... Cada método es una operación de la API. |
| Modelos | `Grada\TimciApi\Model\…` | Los objetos que envía y recibe: `CreateCustomerRequest`, `Customer`, `CommercialTransaction`... |
| `ApiException` | `Grada\TimciApi\ApiException` | Lo que lanza una llamada cuando la API responde con un error. |

## El primer programa

Es el archivo [`examples/01-primera-llamada.php`](../examples/01-primera-llamada.php), explicado línea por línea.

```php
$config = new Configuration();
```

La configuración. Ya apunta a `https://api.timci.global`. No agregue `/v1` a la dirección: cada ruta del paquete ya lo incluye.

```php
$tokens = (new AuthenticationApi(client: null, config: $config))->login(
    login_request: new LoginRequest([
        'email' => 'erp@ejemplo.com',
        'password' => 'su-contraseña',
    ]),
);
```

`AuthenticationApi` agrupa las operaciones de inicio de sesión. Su primer argumento del constructor es un cliente HTTP; `null` significa «use el predeterminado (Guzzle)». `login` recibe un `LoginRequest` con su correo y su contraseña y responde un `TokenPair`: un `accessToken` (abre las puertas por poco tiempo) y un `refreshToken` (para obtener un nuevo token de acceso sin volver a pedir la contraseña).

```php
$config->setAccessToken($tokens->getAccessToken());
```

Desde esta línea, cada llamada hecha con este `$config` envía `Authorization: Bearer <accessToken>`. Usted no arma ese encabezado.

```php
$tenants = (new AuthorizationApi(client: null, config: $config))->listMyTenants()->getTenants();
$tenantId = $tenants[0]->getId();
```

Su usuario puede trabajar en una o más organizaciones (*tenants*). Esta llamada las lista; cada una tiene un `id` y un `name`. Casi todas las demás operaciones necesitan el id que elija aquí, como `tenant_id`. Guárdelo en su configuración: no cambia.

```php
$customers = (new CustomersApi(client: null, config: $config))->listCustomers(
    tenant_id: $tenantId,
    sort: '["name","ASC"]',
    range: '[0,9]',
);
```

Un listado. `tenant_id` es la organización. `sort` y `range` son **textos que contienen JSON** (vea [Convenciones](03-convenciones.md#listados-orden-paginado-y-filtros)). El resultado es un arreglo PHP de objetos `Customer`.

```php
foreach ($customers as $customer) {
    echo $customer->getName() . "\n";
}
```

Cada modelo tiene un getter por campo: `getName()`, `getId()`, `getDefaultCurrencyId()`...

## Ejecútelo

```bash
TIMCI_EMAIL=erp@ejemplo.com TIMCI_PASSWORD='su-contraseña' php examples/01-primera-llamada.php
```

Imprime la organización y los primeros clientes, y la cantidad total de clientes (se lee de un encabezado de la respuesta: vea [Convenciones](03-convenciones.md#listados-orden-paginado-y-filtros)).

## Si falla

| Qué ve | Probablemente | Qué hacer |
|---|---|---|
| `ApiException` con código `401` | Correo o contraseña incorrectos | Revíselos; el inicio de sesión no tiene otra causa. |
| `ApiException` con código `403` | Su usuario no tiene el permiso de esa operación | Pídale a Timci que le dé el permiso al rol. |
| `ApiException` con código `429` | Demasiados pedidos | Espere un minuto; no reintente en un bucle apretado. |
| `ApiException` con código `0` | Sin conexión | Revise la red y la dirección. |
| `Class "Grada\TimciApi\…" not found` | El autoloader no está cargado | Agregue `require 'vendor/autoload.php';`. |

Más en [Errores](05-errores.md).

Siguiente: [2. Autenticación](02-autenticacion.md).
