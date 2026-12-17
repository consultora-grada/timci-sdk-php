# Grada\TimciApi\AuthenticationApi

Login, refresh, logout and the current user

All URIs are relative to https://api.timci.global, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getCurrentUser()**](AuthenticationApi.md#getCurrentUser) | **GET** /v1/auth/me | Get the current user |
| [**login()**](AuthenticationApi.md#login) | **POST** /v1/auth/login | Log in |
| [**logout()**](AuthenticationApi.md#logout) | **POST** /v1/auth/logout | Log out |
| [**refreshTokens()**](AuthenticationApi.md#refreshTokens) | **POST** /v1/auth/refresh | Refresh the tokens |


## `getCurrentUser()`

```php
getCurrentUser(): \Grada\TimciApi\Model\GetCurrentUser200Response
```

Get the current user

Return the current authenticated user (requires Bearer access token).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\AuthenticationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->getCurrentUser();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AuthenticationApi->getCurrentUser: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Grada\TimciApi\Model\GetCurrentUser200Response**](../Model/GetCurrentUser200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `login()`

```php
login($login_request): \Grada\TimciApi\Model\TokenPair
```

Log in

Login with email and password. Bearer clients receive accessToken and refreshToken. Clients that send X-Use-Session: true receive only expiresIn; both tokens stay in the HttpOnly session cookie.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new Grada\TimciApi\Api\AuthenticationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$login_request = new \Grada\TimciApi\Model\LoginRequest(); // \Grada\TimciApi\Model\LoginRequest

try {
    $result = $apiInstance->login($login_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AuthenticationApi->login: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **login_request** | [**\Grada\TimciApi\Model\LoginRequest**](../Model/LoginRequest.md)|  | |

### Return type

[**\Grada\TimciApi\Model\TokenPair**](../Model/TokenPair.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `logout()`

```php
logout($logout_request): mixed
```

Log out

Logout: by signed session cookie (session_id) or by body refreshToken (Bearer clients). Revokes refresh token and clears session.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new Grada\TimciApi\Api\AuthenticationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$logout_request = new \Grada\TimciApi\Model\LogoutRequest(); // \Grada\TimciApi\Model\LogoutRequest

try {
    $result = $apiInstance->logout($logout_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AuthenticationApi->logout: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **logout_request** | [**\Grada\TimciApi\Model\LogoutRequest**](../Model/LogoutRequest.md)|  | |

### Return type

**mixed**

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `refreshTokens()`

```php
refreshTokens($refresh_tokens_request): \Grada\TimciApi\Model\TokenPair
```

Refresh the tokens

Exchange a valid refresh token for a new access token and refresh token (rotation).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new Grada\TimciApi\Api\AuthenticationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$refresh_tokens_request = new \Grada\TimciApi\Model\RefreshTokensRequest(); // \Grada\TimciApi\Model\RefreshTokensRequest

try {
    $result = $apiInstance->refreshTokens($refresh_tokens_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AuthenticationApi->refreshTokens: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **refresh_tokens_request** | [**\Grada\TimciApi\Model\RefreshTokensRequest**](../Model/RefreshTokensRequest.md)|  | |

### Return type

[**\Grada\TimciApi\Model\TokenPair**](../Model/TokenPair.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
