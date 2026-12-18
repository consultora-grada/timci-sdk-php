# 2. Authentication

## The model

You log in with the email and password of a **system user** and receive two tokens:

| Token | Use | Lasts |
|---|---|---|
| `accessToken` | Goes in every call (`Configuration::setAccessToken`). | A short time. `expiresIn` says how long as text (for example `15m`); do not parse it, see below. |
| `refreshToken` | Gets a new pair of tokens without the password. | Until it is used **once** or you log out. |

What your user may do is decided by its roles. An operation it may not do answers `403`, whatever you send.

## Logging in

```php
$config = new Configuration();
$tokens = (new AuthenticationApi(client: null, config: $config))->login(
    login_request: new LoginRequest(['email' => $email, 'password' => $password]),
);
$config->setAccessToken($tokens->getAccessToken());
$refreshToken = $tokens->getRefreshToken(); // keep it somewhere safe
```

Do **not** send the header `X-Use-Session`: it is for browsers.

Log in as few times as possible: login has its own, stricter rate limit (20 per minute).

## When the access token expires

A call made with an expired token answers **401**. Do not try to compute the moment from `expiresIn`; react to the `401`: refresh once and repeat the call.

```php
$tokens = (new AuthenticationApi(client: null, config: $config))->refreshTokens(
    refresh_tokens_request: new RefreshTokensRequest(['refresh_token' => $refreshToken]),
);
$config->setAccessToken($tokens->getAccessToken());
$refreshToken = $tokens->getRefreshToken(); // the NEW one; the old one is now useless
```

### The one rule that matters: each refresh token works once

Every refresh gives you a **new** `refreshToken`. You must store it and discard the old one. If the API receives an old refresh token again, it assumes it was stolen and **revokes every session of that user**: you have to log in again, and so does anything else using the same user.

To avoid it:

- **Refresh in one place only.** If several workers or requests find a `401` at the same time, one refreshes and the others wait for it and use its result. Never two refreshes with the same token.
- **Save the new refresh token before using it.** If your process dies between receiving it and saving it, the stored one is already spent.
- If the answer of a refresh **never reached you** (timeout), you may send the same token **once more within 30 seconds**. After that, or a second time, it counts as theft.

### A class that does it right

This sketch keeps the tokens in one object, refreshes when a call answers `401`, and never refreshes twice at once inside one process. If you run several processes (workers, a queue), keep the tokens in a shared store and take a lock around the refresh.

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

    /** Runs $call(Configuration); if the token expired, refreshes once and runs it again. */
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
            $this->login(); // the refresh token is no longer valid: start again with the password
        }
    }

    private function store(string $accessToken, string $refreshToken): void
    {
        $this->config->setAccessToken($accessToken);
        $this->refreshToken = $refreshToken; // persist it here if the process can restart
    }
}
```

Use it like this:

```php
$session = new TimciSession('erp@example.com', 'your-password');
$customers = $session->run(fn (Configuration $config) => (new CustomersApi(client: null, config: $config))
    ->listCustomers(tenant_id: $tenantId, range: '[0,9]'));
```

## Logging out

```php
(new AuthenticationApi(client: null, config: $config))->logout(
    logout_request: new LogoutRequest(['refresh_token' => $refreshToken]),
);
```

It cancels that session. Optional for a script that runs and ends; useful when you decommission an integration.

## Who am I, and what can I do

```php
$me = (new AuthenticationApi(client: null, config: $config))->getCurrentUser();
echo $me->getEmail();

$actions = (new AuthorizationApi(client: null, config: $config))->listMyActionCodes();
```

`listMyActionCodes` lists the permissions of your user (`sales.register`, `customers.view`...). If an operation answers `403`, look there first.

## Good practice

- **One system user per integration.** If you must cut one off, you change its password or deactivate it without affecting the others.
- **A long, random password**, stored in a secret manager or an environment variable. Never in the repository.
- **Order of the answers:** `401` (no valid token) comes before `403` (no permission), which comes before `400` (invalid request). A user without the permission never learns whether its request was well formed.

Next: [3. Conventions](03-conventions.md).
