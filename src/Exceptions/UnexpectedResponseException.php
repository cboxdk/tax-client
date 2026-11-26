<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Exceptions;

/**
 * The API answered with something the spec did not promise: a successful response
 * that is not JSON, or a field missing or of the wrong type. `$path` points at it
 * (`Calculation.lines[0].rate`). Worth reporting, with the request id.
 */
class UnexpectedResponseException extends CboxTaxException
{
    /**
     * @param  array<string, list<string>>  $headers
     */
    public function __construct(string $detail, public readonly string $path = '', ?int $httpStatus = null, array $headers = [])
    {
        parent::__construct($detail, 'unexpected_response', $httpStatus, [], $headers);
    }

    public static function at(string $path, string $expected, mixed $actual): self
    {
        return new self(sprintf('%s: expected %s, got %s.', $path, $expected, get_debug_type($actual)), $path);
    }

    public static function missing(string $path): self
    {
        return new self(sprintf('%s: required field is missing.', $path), $path);
    }

    /**
     * The same failure, with the response it came from attached.
     *
     * @param  array<string, list<string>>  $headers
     */
    public function withResponse(int $httpStatus, array $headers): self
    {
        return new self($this->detail, $this->path, $httpStatus, $headers);
    }
}
