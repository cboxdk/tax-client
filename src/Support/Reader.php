<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Support;

use BackedEnum;
use Cbox\TaxClient\Exceptions\UnexpectedResponseException;
use Closure;

/**
 * Reads one decoded JSON object into typed values, and says exactly where it went
 * wrong when the API sent something the spec did not promise.
 *
 * Generated models call it; it is public so they can, not as an API of its own.
 *
 * Tolerance is deliberate and one-sided: a nullable field may be absent (read as
 * null), an enum value this SDK version does not know stays a plain string, and
 * unknown keys are kept in the model's `raw`. A required field that is missing or
 * of the wrong type is a broken promise, and that throws.
 *
 * @internal
 */
class Reader
{
    /**
     * @param  array<mixed>  $data
     */
    public function __construct(
        private readonly array $data,
        public readonly string $path,
    ) {}

    /**
     * A reader over a value that must be a JSON object.
     */
    public static function of(mixed $value, string $path): self
    {
        if (! is_array($value)) {
            throw UnexpectedResponseException::at($path, 'an object', $value);
        }

        return new self($value, $path);
    }

    /**
     * @return array<mixed>
     */
    public function data(): array
    {
        return $this->data;
    }

    public function has(string $key): bool
    {
        return array_key_exists($key, $this->data);
    }

    public function peek(string $key): mixed
    {
        return $this->data[$key] ?? null;
    }

    public function string(string $key): string
    {
        $value = $this->required($key);

        return is_string($value) ? $value : throw $this->unexpected($key, 'a string', $value);
    }

    public function nullableString(string $key): ?string
    {
        $value = $this->data[$key] ?? null;

        return $value === null || is_string($value) ? $value : throw $this->unexpected($key, 'a string or null', $value);
    }

    public function int(string $key): int
    {
        $value = $this->required($key);

        return is_int($value) ? $value : throw $this->unexpected($key, 'an integer', $value);
    }

    public function nullableInt(string $key): ?int
    {
        $value = $this->data[$key] ?? null;

        return $value === null || is_int($value) ? $value : throw $this->unexpected($key, 'an integer or null', $value);
    }

    public function float(string $key): float
    {
        $value = $this->required($key);

        return is_int($value) || is_float($value) ? (float) $value : throw $this->unexpected($key, 'a number', $value);
    }

    public function nullableFloat(string $key): ?float
    {
        $value = $this->data[$key] ?? null;

        if ($value === null) {
            return null;
        }

        return is_int($value) || is_float($value) ? (float) $value : throw $this->unexpected($key, 'a number or null', $value);
    }

    public function bool(string $key): bool
    {
        $value = $this->required($key);

        return is_bool($value) ? $value : throw $this->unexpected($key, 'a boolean', $value);
    }

    public function nullableBool(string $key): ?bool
    {
        $value = $this->data[$key] ?? null;

        return $value === null || is_bool($value) ? $value : throw $this->unexpected($key, 'a boolean or null', $value);
    }

    /**
     * An enum value: the case when this SDK version knows it, the raw string when
     * the API has added a value since. Never throws on an unknown value.
     *
     * @template E of BackedEnum
     *
     * @param  class-string<E>  $enum
     * @return E|string
     */
    public function enum(string $key, string $enum): BackedEnum|string
    {
        $value = $this->string($key);

        return $enum::tryFrom($value) ?? $value;
    }

    /**
     * @template E of BackedEnum
     *
     * @param  class-string<E>  $enum
     * @return E|string|null
     */
    public function nullableEnum(string $key, string $enum): BackedEnum|string|null
    {
        $value = $this->nullableString($key);

        return $value === null ? null : ($enum::tryFrom($value) ?? $value);
    }

    /**
     * A nested object, read by the given factory.
     *
     * @template T
     *
     * @param  Closure(self): T  $factory
     * @return T
     */
    public function object(string $key, Closure $factory): mixed
    {
        return $factory(self::of($this->required($key), $this->path.'.'.$key));
    }

    /**
     * @template T
     *
     * @param  Closure(self): T  $factory
     * @return T|null
     */
    public function nullableObject(string $key, Closure $factory): mixed
    {
        $value = $this->data[$key] ?? null;

        return $value === null ? null : $factory(self::of($value, $this->path.'.'.$key));
    }

    /**
     * A list of objects, each read by the given factory.
     *
     * @template T
     *
     * @param  Closure(self): T  $factory
     * @return list<T>
     */
    public function list(string $key, Closure $factory): array
    {
        $out = [];

        foreach ($this->listValue($key, $this->required($key)) as $index => $item) {
            $out[] = $factory(self::of($item, sprintf('%s.%s[%d]', $this->path, $key, $index)));
        }

        return $out;
    }

    /**
     * @template T
     *
     * @param  Closure(self): T  $factory
     * @return list<T>|null
     */
    public function nullableList(string $key, Closure $factory): ?array
    {
        return ($this->data[$key] ?? null) === null ? null : $this->list($key, $factory);
    }

    /**
     * @return list<string>
     */
    public function stringList(string $key): array
    {
        $out = [];

        foreach ($this->listValue($key, $this->required($key)) as $index => $item) {
            $out[] = is_string($item) ? $item : throw UnexpectedResponseException::at(sprintf('%s.%s[%d]', $this->path, $key, $index), 'a string', $item);
        }

        return $out;
    }

    /**
     * @return list<string>|null
     */
    public function nullableStringList(string $key): ?array
    {
        return ($this->data[$key] ?? null) === null ? null : $this->stringList($key);
    }

    /**
     * A list whose items the spec leaves open.
     *
     * @return list<mixed>
     */
    public function mixedList(string $key): array
    {
        return $this->listValue($key, $this->required($key));
    }

    /**
     * @return list<mixed>|null
     */
    public function nullableMixedList(string $key): ?array
    {
        $value = $this->data[$key] ?? null;

        return $value === null ? null : $this->listValue($key, $value);
    }

    /**
     * A string-to-string map, such as `metadata`.
     *
     * @return array<string>
     */
    public function stringMap(string $key): array
    {
        $out = [];

        foreach ($this->mapValue($key, $this->required($key)) as $name => $item) {
            $out[$name] = is_string($item) ? $item : throw UnexpectedResponseException::at($this->path.'.'.$key.'.'.$name, 'a string', $item);
        }

        return $out;
    }

    /**
     * @return array<string>|null
     */
    public function nullableStringMap(string $key): ?array
    {
        return ($this->data[$key] ?? null) === null ? null : $this->stringMap($key);
    }

    /**
     * An object whose shape the spec leaves open.
     *
     * @return array<mixed>
     */
    public function mixedMap(string $key): array
    {
        return $this->mapValue($key, $this->required($key));
    }

    /**
     * @return array<mixed>|null
     */
    public function nullableMixedMap(string $key): ?array
    {
        $value = $this->data[$key] ?? null;

        return $value === null ? null : $this->mapValue($key, $value);
    }

    private function required(string $key): mixed
    {
        if (! array_key_exists($key, $this->data)) {
            throw UnexpectedResponseException::missing($this->path.'.'.$key);
        }

        return $this->data[$key];
    }

    /**
     * @return list<mixed>
     */
    private function listValue(string $key, mixed $value): array
    {
        return is_array($value) && array_is_list($value) ? $value : throw $this->unexpected($key, 'a list', $value);
    }

    /**
     * Any array: JSON decodes `{}` as `[]`, and `{"0": "a"}` as a list.
     *
     * @return array<mixed>
     */
    private function mapValue(string $key, mixed $value): array
    {
        return is_array($value) ? $value : throw $this->unexpected($key, 'an object', $value);
    }

    private function unexpected(string $key, string $expected, mixed $actual): UnexpectedResponseException
    {
        return UnexpectedResponseException::at($this->path.'.'.$key, $expected, $actual);
    }
}
