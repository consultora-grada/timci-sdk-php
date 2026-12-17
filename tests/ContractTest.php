<?php

declare(strict_types=1);

namespace Grada\TimciApi\Tests;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Grada\TimciApi\Api\AuthenticationApi;
use Grada\TimciApi\Api\CustomersApi;
use Grada\TimciApi\ApiException;
use Grada\TimciApi\Configuration;
use Grada\TimciApi\Model\CreateCustomerRequest;
use Grada\TimciApi\Model\LoginRequest;
use PHPUnit\Framework\TestCase;

/**
 * What a client relies on, checked against a mocked transport (no network): where requests go,
 * what they carry (Bearer, Idempotency-Key, JSON body) and how an error comes back.
 */
final class ContractTest extends TestCase
{
    /** @var array<int, array{request: \Psr\Http\Message\RequestInterface}> */
    private array $history = [];

    private function client(Response ...$responses): Client
    {
        $stack = HandlerStack::create(new MockHandler($responses));
        $stack->push(Middleware::history($this->history));

        return new Client(['handler' => $stack]);
    }

    private function json(int $status, array $body): Response
    {
        return new Response($status, ['Content-Type' => 'application/json'], json_encode($body, JSON_THROW_ON_ERROR));
    }

    public function testDefaultHostIsTheProductionOrigin(): void
    {
        self::assertSame('https://api.timci.global', Configuration::getDefaultConfiguration()->getHost());
    }

    public function testLoginPostsCredentialsAndReturnsTheTokens(): void
    {
        $api = new AuthenticationApi($this->client($this->json(200, [
            'accessToken' => 'access-1',
            'refreshToken' => 'refresh-1',
            'expiresIn' => 900,
        ])));

        $result = $api->login(new LoginRequest(['email' => 'erp@example.test', 'password' => 'secret']));

        self::assertSame('access-1', $result->getAccessToken());
        self::assertSame('refresh-1', $result->getRefreshToken());
        $request = $this->history[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame('/v1/auth/login', $request->getUri()->getPath());
        self::assertSame(
            ['email' => 'erp@example.test', 'password' => 'secret'],
            json_decode((string) $request->getBody(), true, 512, JSON_THROW_ON_ERROR)
        );
    }

    public function testAWriteCarriesTheBearerTokenTheIdempotencyKeyAndTheTenantInThePath(): void
    {
        $config = (new Configuration())->setAccessToken('access-1');
        $api = new CustomersApi($this->client($this->json(201, ['id' => '11111111-1111-4111-8111-111111111111'])), $config);
        $tenant = '22222222-2222-4222-8222-222222222222';

        $api->createCustomer($tenant, 'op-0001', new CreateCustomerRequest(['name' => 'ACME']));

        $request = $this->history[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame("/v1/tenants/$tenant/customers", $request->getUri()->getPath());
        self::assertSame('Bearer access-1', $request->getHeaderLine('Authorization'));
        self::assertSame('op-0001', $request->getHeaderLine('Idempotency-Key'));
    }

    public function testAValidationErrorIsAnApiExceptionWithTheTypedBody(): void
    {
        $api = new CustomersApi($this->client($this->json(400, [
            'errors' => [['code' => 'VALIDATION', 'message' => 'name is required', 'source' => 'name']],
        ])));

        try {
            $api->createCustomer('22222222-2222-4222-8222-222222222222', 'op-0002', new CreateCustomerRequest([]));
            self::fail('A 400 must raise ApiException');
        } catch (ApiException $e) {
            self::assertSame(400, $e->getCode());
            $body = json_decode((string) $e->getResponseBody(), true, 512, JSON_THROW_ON_ERROR);
            self::assertSame('VALIDATION', $body['errors'][0]['code']);
        }
    }
}
