# 2. Autenticación

## Obtener su usuario

Usted no puede crearlo: la API pública no tiene forma de crear usuarios, y la administración de usuarios y roles es de Timci. **Pídaselo a su contacto en Timci** e indíquele:

1. **Para qué organización** trabaja la integración.
2. **Qué hará su sistema** (por ejemplo «crear clientes, emitir ventas y registrar cobros», o «solo leer cuentas corrientes»).
3. **Quién recibe las credenciales** de su lado.

Recibirá un correo y una contraseña. Timci crea **un usuario por integración** y le asigna el rol `integrator`, pensado para sistemas externos. Qué cubre:

| Puede | No puede (responde `403`) |
|---|---|
| Clientes y contactos, el catálogo comercial (ítems y listas de precios), ventas, débitos, créditos y cobros (incluso registrar, anular y borrar borradores), suscripciones, cuentas corrientes, documentos, reenviar avisos. | Cambiar los datos de su propia organización, sus opciones de cobro ni sus políticas de aviso por mora. |
| Consultar impuestos, países, monedas, tipos de documento, su organización y sus políticas monetarias. | Crear o cambiar políticas monetarias; activar o desactivar su organización. |
| | Ver rebotes de correo ni alertas; administrar usuarios, roles, permisos ni organizaciones. |

Guarde la contraseña en un gestor de secretos o en una variable de entorno, nunca en el repositorio. La API no tiene una operación para cambiar la contraseña: para rotarla, o si cree que se filtró, avise a Timci. Ellos desactivan el usuario o le fijan una contraseña nueva. Si una llamada que necesita responde `403`, pídale a Timci que agregue el permiso a su rol (`listMyActionCodes`, más abajo, muestra lo que tiene su usuario); no existe un rodeo.

## El modelo

Usted inicia sesión con el correo y la contraseña de un **usuario de sistema** y recibe dos tokens:

| Token | Para qué sirve | Cuánto dura |
|---|---|---|
| `accessToken` | Va en cada llamada (`Configuration::setAccessToken`). | Poco tiempo. `expiresIn` dice cuánto, como texto (por ejemplo `15m`); no lo interprete, vea más abajo. |
| `refreshToken` | Obtiene un nuevo par de tokens sin la contraseña. | Hasta que se use **una vez** o cierre la sesión. |

Lo que su usuario puede hacer lo deciden sus roles. Una operación que no puede hacer responde `403`, envíe lo que envíe.

## Iniciar sesión

```php
$config = new Configuration();
$tokens = (new AuthenticationApi(client: null, config: $config))->login(
    login_request: new LoginRequest(['email' => $email, 'password' => $password]),
);
$config->setAccessToken($tokens->getAccessToken());
$refreshToken = $tokens->getRefreshToken(); // guárdelo en un lugar seguro
```

**No** envíe el encabezado `X-Use-Session`: es para navegadores.

Inicie sesión la menor cantidad de veces posible: el inicio de sesión tiene su propio límite de pedidos, más estricto (20 por minuto).

## Cuando vence el token de acceso

Una llamada hecha con un token vencido responde **401**. No intente calcular el momento a partir de `expiresIn`; reaccione al `401`: renueve una vez y repita la llamada.

```php
$tokens = (new AuthenticationApi(client: null, config: $config))->refreshTokens(
    refresh_tokens_request: new RefreshTokensRequest(['refresh_token' => $refreshToken]),
);
$config->setAccessToken($tokens->getAccessToken());
$refreshToken = $tokens->getRefreshToken(); // el NUEVO; el anterior ya no sirve
```

### La regla que importa: cada refresh token sirve una sola vez

Cada renovación le da un `refreshToken` **nuevo**. Debe guardarlo y descartar el anterior. Si la API recibe de nuevo un refresh token viejo, supone que se lo robaron y **revoca todas las sesiones de ese usuario**: usted tiene que iniciar sesión otra vez, y también todo lo demás que use el mismo usuario.

Para evitarlo:

- **Renueve en un solo lugar.** Si varios procesos o pedidos encuentran un `401` al mismo tiempo, uno renueva y los demás lo esperan y usan su resultado. Nunca dos renovaciones con el mismo token.
- **Guarde el refresh token nuevo antes de usarlo.** Si su proceso muere entre recibirlo y guardarlo, el que tiene guardado ya está gastado.
- Si la respuesta de una renovación **nunca le llegó** (timeout), puede enviar el mismo token **una vez más dentro de los 30 segundos**. Pasado ese plazo, o una segunda vez, cuenta como robo.

### Una clase que lo hace bien

Este esquema guarda los tokens en un solo objeto, renueva cuando una llamada responde `401` y nunca renueva dos veces a la vez dentro de un proceso. Si usted corre varios procesos (workers, una cola), guarde los tokens en un almacén compartido y tome un bloqueo alrededor de la renovación.

```php
use Grada\TimciApi\Api\AuthenticationApi;
use Grada\TimciApi\ApiException;
use Grada\TimciApi\Configuration;
use Grada\TimciApi\Model\LoginRequest;
use Grada\TimciApi\Model\RefreshTokensRequest;

final class TimciSession
{
    private Configuration $config;
    private ?string $refreshToken = null;

    public function __construct(private string $email, private string $password)
    {
        $this->config = new Configuration();
    }

    public function configuration(): Configuration
    {
        if ($this->refreshToken === null) {
            $this->login();
        }

        return $this->config;
    }

    /** Ejecuta $call(Configuration); si el token venció, renueva una vez y lo ejecuta de nuevo. */
    public function run(callable $call): mixed
    {
        try {
            return $call($this->configuration());
        } catch (ApiException $e) {
            if ($e->getCode() !== 401) {
                throw $e;
            }
            $this->refresh();

            return $call($this->config);
        }
    }

    private function login(): void
    {
        $tokens = (new AuthenticationApi(client: null, config: $this->config))->login(
            login_request: new LoginRequest(['email' => $this->email, 'password' => $this->password]),
        );
        $this->store($tokens->getAccessToken(), $tokens->getRefreshToken());
    }

    private function refresh(): void
    {
        try {
            $tokens = (new AuthenticationApi(client: null, config: $this->config))->refreshTokens(
                refresh_tokens_request: new RefreshTokensRequest(['refresh_token' => $this->refreshToken]),
            );
            $this->store($tokens->getAccessToken(), $tokens->getRefreshToken());
        } catch (ApiException) {
            $this->login(); // el refresh token ya no sirve: empiece de nuevo con la contraseña
        }
    }

    private function store(string $accessToken, string $refreshToken): void
    {
        $this->config->setAccessToken($accessToken);
        $this->refreshToken = $refreshToken; // guárdelo aquí si el proceso puede reiniciarse
    }
}
```

Úsela así:

```php
$session = new TimciSession('erp@ejemplo.com', 'su-contraseña');
$customers = $session->run(fn (Configuration $config) => (new CustomersApi(client: null, config: $config))
    ->listCustomers(tenant_id: $tenantId, range: '[0,9]'));
```

## Cerrar sesión

```php
(new AuthenticationApi(client: null, config: $config))->logout(
    logout_request: new LogoutRequest(['refresh_token' => $refreshToken]),
);
```

Cancela esa sesión. Es opcional para un script que corre y termina; sirve cuando da de baja una integración.

## Quién soy y qué puedo hacer

```php
$me = (new AuthenticationApi(client: null, config: $config))->getCurrentUser();
echo $me->getEmail();

$actions = (new AuthorizationApi(client: null, config: $config))->listMyActionCodes();
```

`listMyActionCodes` lista los permisos de su usuario (`sales.register`, `customers.view`...). Si una operación responde `403`, mire primero ahí.

## Buenas prácticas

- **Un usuario de sistema por integración.** Si tiene que darlo de baja, desactiva el usuario sin afectar a los demás.
- **Una contraseña larga y aleatoria**, guardada en un gestor de secretos o en una variable de entorno. Nunca en el repositorio.
- **Orden de las respuestas:** `401` (sin token válido) va antes que `403` (sin permiso), que va antes que `400` (pedido inválido). Un usuario sin el permiso nunca sabe si su pedido estaba bien formado.

Siguiente: [3. Convenciones](03-convenciones.md).
