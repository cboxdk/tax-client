<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;

/**
 * Generated from `#/components/schemas/RegistrationRules` by bin/generate.php; do not edit.
 */
readonly class RegistrationRules
{
    /**
     * @param  ?string  $release  The register release the rules were read from.
     * @param  list<RegistrationRulesTrigger|RegistrationThreshold>  $triggers
     * @param  list<RegistrationRulesScheme>  $schemes
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $object,
        public string $jurisdiction,
        public string $asOf,
        public ?string $release,
        public RegistrationRulesCoverage $coverage,
        public array $triggers,
        public array $schemes,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'RegistrationRules'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            object: $r->string('object'),
            jurisdiction: $r->string('jurisdiction'),
            asOf: $r->string('as_of'),
            release: $r->nullableString('release'),
            coverage: $r->object('coverage', RegistrationRulesCoverage::fromReader(...)),
            triggers: $r->list('triggers', static fn (Reader $v): RegistrationRulesTrigger|RegistrationThreshold => $v->peek('kind') === 'presence' ? RegistrationRulesTrigger::fromReader($v) : RegistrationThreshold::fromReader($v)),
            schemes: $r->list('schemes', RegistrationRulesScheme::fromReader(...)),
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
        return array_merge($this->raw, [
            'object' => $this->object,
            'jurisdiction' => $this->jurisdiction,
            'as_of' => $this->asOf,
            'release' => $this->release,
            'coverage' => $this->coverage->toArray(),
            'triggers' => array_map(static fn (RegistrationRulesTrigger|RegistrationThreshold $v): array => $v->toArray(), $this->triggers),
            'schemes' => array_map(static fn (RegistrationRulesScheme $v): array => $v->toArray(), $this->schemes),
        ]);
    }
}
