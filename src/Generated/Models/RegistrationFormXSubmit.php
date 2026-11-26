<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\RegistrationFormXSubmitMethod;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Seller form only: where to send the answers, and the fields to send with them.
 *
 * Generated from `#/components/schemas/RegistrationForm/properties/x-submit` by bin/generate.php; do not edit.
 */
readonly class RegistrationFormXSubmit
{
    /**
     * @param  array<mixed>|null  $fixed
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public RegistrationFormXSubmitMethod|string|null $method = null,
        public ?string $url = null,
        public ?array $fixed = null,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'RegistrationFormXSubmit'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            method: $r->nullableEnum('method', RegistrationFormXSubmitMethod::class),
            url: $r->nullableString('url'),
            fixed: $r->nullableMixedMap('fixed'),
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
        $out = [];

        if ($this->method !== null) {
            $out['method'] = Values::enum($this->method);
        }

        if ($this->url !== null) {
            $out['url'] = $this->url;
        }

        if ($this->fixed !== null) {
            $out['fixed'] = $this->fixed;
        }

        return array_merge($this->raw, $out);
    }
}
