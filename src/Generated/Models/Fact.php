<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\FactType;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/components/schemas/Fact` by bin/generate.php; do not edit.
 */
readonly class Fact
{
    /**
     * @param  list<string>  $values  The values a `string` or `code` fact takes, where the list is closed. Empty where any value is read.
     * @param  string  $subject  What the fact is about, such as `product` or `sale`.
     * @param  string  $question  The question that settles it, as a form can ask it.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $object,
        public string $name,
        public FactType|string $type,
        public array $values,
        public string $subject,
        public string $question,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'Fact'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            object: $r->string('object'),
            name: $r->string('name'),
            type: $r->enum('type', FactType::class),
            values: $r->stringList('values'),
            subject: $r->string('subject'),
            question: $r->string('question'),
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
            'name' => $this->name,
            'type' => Values::enum($this->type),
            'values' => $this->values,
            'subject' => $this->subject,
            'question' => $this->question,
        ]);
    }
}
