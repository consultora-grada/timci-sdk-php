<?php

declare(strict_types=1);

namespace Grada\TimciApi\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * The scripts in examples/ must really run. Each one is executed against a local stand-in of the API
 * (tests/fixtures/fake-api.php), so a renamed class, method or argument breaks the build instead of the reader.
 */
final class ExamplesTest extends TestCase
{
    /** @var resource|null */
    private static $server = null;
    private static int $port = 0;

    public static function setUpBeforeClass(): void
    {
        $socket = stream_socket_server('tcp://127.0.0.1:0');
        self::$port = (int) substr(strrchr(stream_socket_get_name($socket, false), ':'), 1);
        fclose($socket);

        $root = dirname(__DIR__);
        self::$server = proc_open(
            [PHP_BINARY, '-S', '127.0.0.1:' . self::$port, $root . '/tests/fixtures/fake-api.php'],
            [1 => ['file', '/dev/null', 'w'], 2 => ['file', '/dev/null', 'w']],
            $pipes,
        );
        for ($i = 0; $i < 50; $i++) {
            if (@fsockopen('127.0.0.1', self::$port)) {
                return;
            }
            usleep(100_000);
        }
        self::fail('The stand-in API did not start.');
    }

    public static function tearDownAfterClass(): void
    {
        if (self::$server !== null) {
            proc_terminate(self::$server);
            proc_close(self::$server);
        }
    }

    /** @return array<string, array{string}> */
    public static function examples(): array
    {
        $files = glob(dirname(__DIR__) . '/examples/[0-9]*.php') ?: [];
        self::assertNotEmpty($files);

        return array_combine(array_map('basename', $files), array_map(fn ($f) => [$f], $files));
    }

    #[DataProvider('examples')]
    public function testExampleRuns(string $file): void
    {
        $env = [
            'TIMCI_API_URL' => 'http://127.0.0.1:' . self::$port,
            'TIMCI_EMAIL' => 'erp@example.com',
            'TIMCI_PASSWORD' => 'secret',
            'PATH' => getenv('PATH'),
        ];
        $process = proc_open(
            [PHP_BINARY, '-d', 'display_errors=1', '-d', 'error_reporting=-1', $file],
            [1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $pipes,
            null,
            $env,
        );
        $out = stream_get_contents($pipes[1]);
        $err = stream_get_contents($pipes[2]);
        $code = proc_close($process);

        $this->assertSame(0, $code, "Output:\n$out\nErrors:\n$err");
        $this->assertStringNotContainsString('Warning', $out . $err);
        $this->assertStringNotContainsString('Deprecated', $out . $err);
    }
}
