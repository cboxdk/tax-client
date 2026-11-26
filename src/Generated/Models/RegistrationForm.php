<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;

/**
 * A JSON Schema (draft 2020-12) for the registration, with display hints:
 * `x-label`, `x-help`, `x-order`, `x-options` (labels for enum values),
 * `x-show-when` (show the field only for these values of another field),
 * `x-pattern` (the usual number format; a hint, never enforced) and `x-validate`
 * (the authority the number is checked with on save). Only `status` is required.
 *
 * Generated from `#/components/schemas/RegistrationForm` by bin/generate.php; do not edit.
 */
readonly class RegistrationForm
{
    /**
     * @param  list<string>  $required
     * @param  array<mixed>  $properties
     * @param  ?string  $xRegistration  Seller form only: the registration it edits, if one exists.
     * @param  ?RegistrationFormXSubmit  $xSubmit  Seller form only: where to send the answers, and the fields to send with them.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $schema,
        public string $title,
        public string $type,
        public array $required,
        public array $properties,
        public ?string $id = null,
        public ?string $xRegistration = null,
        public ?RegistrationFormXSubmit $xSubmit = null,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'RegistrationForm'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            schema: $r->string('$schema'),
            title: $r->string('title'),
            type: $r->string('type'),
            required: $r->stringList('required'),
            properties: $r->mixedMap('properties'),
            id: $r->nullableString('$id'),
            xRegistration: $r->nullableString('x-registration'),
            xSubmit: $r->nullableObject('x-submit', RegistrationFormXSubmit::fromReader(...)),
            raw: $r->data(),
            meta: $meta,
        );
    }

    /**
     * The object in its wire form: the known fields over `raw`, so fields this
     * SDK version does not know survive a round trip.
     *
     * @return array<mixed>
     */
    public function toArray(): array
    {
        $out = [
            '$schema' => $this->schema,
            'title' => $this->title,
            'type' => $this->type,
            'required' => $this->required,
            'properties' => $this->properties,
        ];

        if ($this->id !== null) {
            $out['$id'] = $this->id;
        }

        if ($this->xRegistration !== null) {
            $out['x-registration'] = $this->xRegistration;
        }

        if ($this->xSubmit !== null) {
            $out['x-submit'] = $this->xSubmit->toArray();
        }

        return array_merge($this->raw, $out);
    }
}
