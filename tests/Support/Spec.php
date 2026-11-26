<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Tests\Support;

use RuntimeException;

/**
 * The OpenAPI spec, for tests that check the SDK against it: every operation, and
 * an example body for any schema, built from the schema itself so a spec change
 * reaches the tests without anyone writing a fixture.
 */
final class Spec
{
    /** @var array<mixed> */
    private array $spec;

    private string $dir;

    public function __construct(?string $path = null)
    {
        $path ??= self::path();

        if ($path === null) {
            throw new RuntimeException('The OpenAPI spec is not available.');
        }

        $decoded = json_decode((string) file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        $this->spec = is_array($decoded) ? $decoded : [];
        $this->dir = dirname($path);
    }

    /**
     * The spec's path, when this checkout has one (the Cbox Tax repository does; a
     * split-out SDK repository may not).
     */
    public static function path(): ?string
    {
        $env = getenv('CBOXTAX_SPEC');
        $path = is_string($env) && $env !== '' ? $env : dirname(__DIR__, 2).'/../../openapi/cboxtax.json';

        return is_file($path) ? (string) realpath($path) : null;
    }

    /**
     * @return list<array{id: string, method: string, path: string, response: array<mixed>|null, status: int}>
     */
    public function operations(): array
    {
        $out = [];

        foreach (self::arr($this->spec['paths'] ?? null) as $path => $item) {
            foreach (self::arr($item) as $method => $op) {
                $op = self::arr($op);
                if (! isset($op['operationId']) || ! is_string($op['operationId'])) {
                    continue;
                }

                $status = 0;
                $schema = null;
                foreach (self::arr($op['responses'] ?? null) as $code => $response) {
                    if (preg_match('/^2\d\d$/', (string) $code) === 1) {
                        $status = (int) $code;
                        $response = $this->deref(self::arr($response));
                        $schema = self::arr(self::arr(self::arr($response['content'] ?? null)['application/json'] ?? null)['schema'] ?? null);
                        break;
                    }
                }

                $out[] = [
                    'id' => $op['operationId'],
                    'method' => strtoupper((string) $method),
                    'path' => (string) $path,
                    'response' => $schema,
                    'status' => $status,
                ];
            }
        }

        return $out;
    }

    /**
     * The node at a JSON pointer (`/components/schemas/Seller`), or null.
     */
    public function at(string $pointer): mixed
    {
        $node = $this->spec;

        foreach (explode('/', ltrim($pointer, '/')) as $segment) {
            $node = self::arr($node)[str_replace(['~1', '~0'], ['/', '~'], $segment)] ?? null;
        }

        return $node;
    }

    /**
     * The decoded spec, whole.
     *
     * @return array<mixed>
     */
    public function document(): array
    {
        return $this->spec;
    }

    /**
     * A copy of `$data` with the value at `$path` replaced by `$value`.
     *
     * @param  array<mixed>  $data
     * @param  list<string|int>  $path
     * @return array<mixed>
     */
    public static function set(array $data, array $path, mixed $value): array
    {
        $key = array_shift($path);

        if ($key === null) {
            return $data;
        }

        $data[$key] = $path === [] ? $value : self::set(self::arr($data[$key] ?? null), $path, $value);

        return $data;
    }

    /**
     * @return array<mixed>
     */
    public function schema(string $name): array
    {
        return self::arr(self::arr(self::arr($this->spec['components'] ?? null)['schemas'] ?? null)[$name] ?? null);
    }

    /**
     * An example value for a schema: every property present, the first enum value,
     * a value matching the pattern. `has_more` is false so paging stops.
     *
     * @param  array<mixed>  $schema
     */
    public function example(array $schema, string $key = ''): mixed
    {
        $schema = $this->deref($schema);

        if (isset($schema['allOf'])) {
            $merged = [];
            foreach (self::arr($schema['allOf']) as $part) {
                $value = $this->example(self::arr($part));
                $merged = [...$merged, ...self::arr($value)];
            }

            return $merged;
        }

        foreach (['oneOf', 'anyOf'] as $keyword) {
            if (isset($schema[$keyword])) {
                foreach (self::arr($schema[$keyword]) as $variant) {
                    $variant = self::arr($variant);
                    if (($variant['type'] ?? null) !== 'null') {
                        return $this->example($variant, $key);
                    }
                }

                return null;
            }
        }

        if (array_key_exists('const', $schema)) {
            return $schema['const'];
        }

        if (isset($schema['enum'])) {
            foreach (self::arr($schema['enum']) as $value) {
                if ($value !== null) {
                    return $value;
                }
            }
        }

        $types = $schema['type'] ?? (isset($schema['properties']) ? 'object' : 'string');
        $types = array_values(array_filter(is_array($types) ? $types : [$types], static fn (mixed $t): bool => is_string($t) && $t !== 'null'));
        $type = $types[0] ?? 'null';

        return match ($type) {
            'object' => $this->objectExample($schema),
            'array' => [$this->example(self::arr($schema['items'] ?? ['type' => 'string']))],
            'integer' => 1,
            'number' => 0.5,
            'boolean' => $key !== 'has_more',
            'string' => $this->stringExample($schema),
            default => null,
        };
    }

    /**
     * @param  array<mixed>  $schema
     * @return array<mixed>
     */
    private function objectExample(array $schema): array
    {
        if (isset($schema['properties'])) {
            $out = [];
            foreach (self::arr($schema['properties']) as $name => $property) {
                $out[$name] = $this->example(self::arr($property), (string) $name);
            }

            return $out;
        }

        if (is_array($schema['additionalProperties'] ?? null)) {
            return ['key' => $this->example($schema['additionalProperties'])];
        }

        return ['anything' => 'goes'];
    }

    /**
     * @param  array<mixed>  $schema
     */
    private function stringExample(array $schema): string
    {
        $examples = self::arr($schema['examples'] ?? null);
        if (isset($examples[0]) && is_string($examples[0])) {
            return $examples[0];
        }

        $pattern = is_string($schema['pattern'] ?? null) ? $schema['pattern'] : '';

        return match (true) {
            preg_match('/^\^([a-z]+_)$/', $pattern, $m) === 1 => $m[1].'4cJ2kq9XbL0mPz7RtY1aVw',
            str_contains($pattern, 'T\d{2}') => '2026-09-23T10:00:00Z',
            str_contains($pattern, '\d{4}-\d{2}-\d{2}') => '2026-09-23',
            str_contains($pattern, '-?\d+') => '100.00',
            str_contains($pattern, '100(') => '25',
            str_contains($pattern, '[A-Z]{2}-') => 'US-TX',
            str_contains($pattern, '[A-Z]{3}') => 'EUR',
            str_contains($pattern, '[A-Z]{2}') => 'DK',
            str_contains($pattern, '\d{4,12}') => '49019900',
            default => 'text',
        };
    }

    /**
     * @param  array<mixed>  $schema
     * @return array<mixed>
     */
    private function deref(array $schema): array
    {
        while (isset($schema['$ref']) && is_string($schema['$ref'])) {
            $ref = $schema['$ref'];

            if (str_starts_with($ref, '#/')) {
                $node = $this->spec;
            } elseif (preg_match('#^https://data\.cboxtax\.com/schema/([\d.]+)\.json(\#.*)$#', $ref, $m) === 1) {
                $node = json_decode((string) file_get_contents($this->dir.'/schemas/cadastre-'.$m[1].'.json'), true, 512, JSON_THROW_ON_ERROR);
                $ref = $m[2];
            } else {
                throw new RuntimeException("Unsupported \$ref {$ref}.");
            }

            foreach (explode('/', substr($ref, 2)) as $segment) {
                $node = self::arr($node)[str_replace(['~1', '~0'], ['/', '~'], $segment)] ?? null;
            }

            $schema = self::arr($node);
        }

        return $schema;
    }

    /**
     * @return array<mixed>
     */
    private static function arr(mixed $value): array
    {
        return is_array($value) ? $value : [];
    }
}
