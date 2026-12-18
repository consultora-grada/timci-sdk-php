<?php

declare(strict_types=1);

namespace Grada\TimciApi\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionMethod;

/**
 * The hand-written documentation (README.md, guide/ and the scripts of examples/) must not lie: every link points to a file that
 * exists, every PHP snippet is valid, every model array uses keys the model accepts (a camelCase key is
 * dropped silently by the SDK) and every call with named arguments uses names the method has.
 */
final class DocumentationTest extends TestCase
{
    private const ROOT = __DIR__ . '/..';

    /** @return array<string, array{string}> */
    public static function pages(): array
    {
        $files = array_merge([self::ROOT . '/README.md'], glob(self::ROOT . '/guide/*.md') ?: []);
        $pages = [];
        foreach ($files as $file) {
            $pages[substr($file, strlen(self::ROOT) + 1)] = [$file];
        }

        return $pages;
    }

    /** @return array<string, array{string}> the pages plus the example scripts (also checked: they are documentation) */
    public static function pagesAndExamples(): array
    {
        $examples = [];
        foreach (glob(self::ROOT . '/examples/*.php') ?: [] as $file) {
            $examples[substr($file, strlen(self::ROOT) + 1)] = [$file];
        }

        return self::pages() + $examples;
    }

    #[DataProvider('pages')]
    public function testLinksPointToExistingFiles(string $file): void
    {
        preg_match_all('/\]\(([^)\s]+)\)/', (string) file_get_contents($file), $matches);
        foreach ($matches[1] as $target) {
            if (preg_match('#^(https?:|mailto:)#', $target) === 1) {
                continue;
            }
            $path = explode('#', $target)[0];
            if ($path === '') {
                continue;
            }
            $this->assertFileExists(dirname($file) . '/' . $path, "Broken link '$target' in " . basename($file));
        }
    }

    #[DataProvider('pages')]
    public function testSnippetsAreValidPhp(string $file): void
    {
        foreach (self::snippets($file) as $index => $code) {
            $source = str_starts_with(ltrim($code), '<?php') ? $code : "<?php\n" . $code;
            $temp = tempnam(sys_get_temp_dir(), 'snippet');
            file_put_contents($temp, $source);
            exec(escapeshellarg(PHP_BINARY) . ' -l ' . escapeshellarg($temp) . ' 2>&1', $output, $status);
            unlink($temp);
            $this->assertSame(0, $status, 'Snippet ' . ($index + 1) . ' of ' . basename($file) . ":\n" . implode("\n", $output) . "\n$code");
            $output = [];
        }
        $this->addToAssertionCount(1);
    }

    #[DataProvider('pagesAndExamples')]
    public function testModelArraysUseKeysTheModelAccepts(string $file): void
    {
        foreach (self::snippets($file) as $code) {
            foreach (self::calls($code, '/\bnew\s+(\w+)\(\s*(?=\[)/') as [$class, $args]) {
                $fqcn = 'Grada\\TimciApi\\Model\\' . $class;
                if (!class_exists($fqcn)) {
                    continue; // not a model (for example a class defined in the snippet itself)
                }
                $accepted = array_keys($fqcn::openAPITypes());
                foreach (self::topLevelKeys($args) as $key) {
                    $this->assertContains(
                        $key,
                        $accepted,
                        "$class has no property '$key' (write it in snake_case) in " . basename($file),
                    );
                }
            }
        }
        $this->addToAssertionCount(1);
    }

    #[DataProvider('pagesAndExamples')]
    public function testNamedArgumentsExistInTheMethod(string $file): void
    {
        $methods = self::apiMethods();
        foreach (self::snippets($file) as $code) {
            foreach (self::calls($code, '/->(\w+)\(/') as [$method, $args]) {
                $names = self::namedArguments($args);
                if ($names === [] || !isset($methods[$method])) {
                    continue;
                }
                foreach ($names as $name) {
                    $this->assertContains($name, $methods[$method], "$method() has no parameter '$name' in " . basename($file));
                }
            }
            foreach (self::calls($code, '/\bnew\s+(\w+Api)\(/') as [$class, $args]) {
                $constructor = (new ReflectionClass('Grada\\TimciApi\\Api\\' . $class))->getConstructor();
                $parameters = array_map(fn ($p) => $p->getName(), $constructor->getParameters());
                foreach (self::namedArguments($args) as $name) {
                    $this->assertContains($name, $parameters, "new $class() has no parameter '$name' in " . basename($file));
                }
            }
        }
        $this->addToAssertionCount(1);
    }

    /** @return list<string> the PHP code blocks of a Markdown file, or the whole code of a PHP script */
    private static function snippets(string $file): array
    {
        if (str_ends_with($file, '.php')) {
            return [(string) preg_replace('/^<\?php/', '', (string) file_get_contents($file))];
        }

        preg_match_all('/```php\n(.*?)```/s', (string) file_get_contents($file), $matches);

        return $matches[1];
    }

    /** @return array<string, list<string>> method name => parameter names, over every Api class */
    private static function apiMethods(): array
    {
        $methods = [];
        foreach (glob(self::ROOT . '/src/Api/*Api.php') ?: [] as $path) {
            $class = new ReflectionClass('Grada\\TimciApi\\Api\\' . basename($path, '.php'));
            foreach ($class->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
                $methods[$method->getName()] = array_map(fn ($p) => $p->getName(), $method->getParameters());
            }
        }

        return $methods;
    }

    /**
     * For each match of $start, the name captured and the text between the matching parentheses (or brackets
     * when the match ends before a "[").
     *
     * @return list<array{string, string}>
     */
    private static function calls(string $code, string $start): array
    {
        $found = [];
        preg_match_all($start, $code, $matches, PREG_OFFSET_CAPTURE);
        foreach ($matches[0] as $i => [$text, $offset]) {
            $position = $offset + strlen($text);
            $open = str_ends_with($text, '(') ? $position - 1 : $position;
            $found[] = [$matches[1][$i][0], self::balanced($code, $open)];
        }

        return $found;
    }

    /** The text inside the bracket that opens at $open (parenthesis or square bracket). */
    private static function balanced(string $code, int $open): string
    {
        $depth = 0;
        $quote = null;
        $length = strlen($code);
        for ($i = $open; $i < $length; $i++) {
            $c = $code[$i];
            if ($quote !== null) {
                if ($c === '\\') {
                    $i++;
                } elseif ($c === $quote) {
                    $quote = null;
                }
                continue;
            }
            if ($c === "'" || $c === '"') {
                $quote = $c;
            } elseif ($c === '(' || $c === '[') {
                $depth++;
            } elseif ($c === ')' || $c === ']') {
                $depth--;
                if ($depth === 0) {
                    return substr($code, $open + 1, $i - $open - 1);
                }
            }
        }

        return substr($code, $open + 1);
    }

    /** The names written as `name:` at the first level of an argument list. @return list<string> */
    private static function namedArguments(string $args): array
    {
        return self::firstLevel($args, '/^\s*([A-Za-z_]\w*):(?!:)/');
    }

    /** The keys written as `'key' =>` at the first level of an array. @return list<string> */
    private static function topLevelKeys(string $args): array
    {
        return self::firstLevel(self::balanced($args, (int) strpos($args, '[')), "/^\\s*'([^']+)'\\s*=>/");
    }

    /** @return list<string> */
    private static function firstLevel(string $text, string $pattern): array
    {
        $parts = [];
        $depth = 0;
        $quote = null;
        $current = '';
        $length = strlen($text);
        for ($i = 0; $i < $length; $i++) {
            $c = $text[$i];
            if ($quote !== null) {
                $current .= $c;
                if ($c === '\\') {
                    $current .= $text[++$i] ?? '';
                } elseif ($c === $quote) {
                    $quote = null;
                }
                continue;
            }
            if ($c === "'" || $c === '"') {
                $quote = $c;
            } elseif ($c === '(' || $c === '[' || $c === '{') {
                $depth++;
            } elseif ($c === ')' || $c === ']' || $c === '}') {
                $depth--;
            } elseif ($c === ',' && $depth === 0) {
                $parts[] = $current;
                $current = '';
                continue;
            }
            $current .= $c;
        }
        $parts[] = $current;

        $names = [];
        foreach ($parts as $part) {
            $part = preg_replace('#//[^\n]*#', '', $part) ?? $part;
            if (preg_match($pattern, $part, $m) === 1) {
                $names[] = $m[1];
            }
        }

        return $names;
    }
}
