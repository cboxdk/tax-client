<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\CalculationLineConfidence;
use Cbox\TaxClient\Generated\Enums\CalculationLineRateKind;
use Cbox\TaxClient\Generated\Enums\CalculationLineTreatment;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/components/schemas/CalculationLine` by bin/generate.php; do not edit.
 */
readonly class CalculationLine
{
    /**
     * @param  string  $amount  A decimal string in the currency's decimals.
     * @param  bool  $categoryAssumed  No category was sent and the standard rate was assumed.
     * @param  CalculationLineTreatment|string  $treatment  `margin_scheme`: taxed on the seller's margin. `tax` is inside `gross`, owed by the seller and not shown on the invoice.
     * @param  ?string  $jurisdiction  The place of supply: `FR`, or `US-WA` for a state; `XI` for goods taxed in Northern Ireland under the EU rules (Windsor Framework). Null for a delivery charge split across goods taxed in different places; `portions` then says where each share is taxed.
     * @param  ?string  $rate  Null for a delivery charge split across goods taxed at different rates; `portions` then carries each.
     * @param  CalculationLineRateKind|string|null  $rateKind  The kind of rate. `increased` is above the standard rate (a surcharge on certain supplies). New kinds can be added; treat an unknown one as the rate itself says.
     * @param  ?string  $net  Null only for a margin sale under the `global` method, which has no VAT figure of its own.
     * @param  ?string  $tax  Null only for a margin sale under the `global` method, which has no VAT figure of its own. The totals count it as zero.
     * @param  string  $gross  A decimal string in the currency's decimals.
     * @param  bool  $taxShownOnInvoice  Whether the invoice states this line's VAT. False for a margin sale, which bears VAT the invoice must not show, and wherever no VAT is charged.
     * @param  ?MarginSchemeResult  $marginScheme  Set where the line was taxed under the margin scheme.
     * @param  bool  $confident  Nothing stood between the facts and the answer. When false, `limits` says what did.
     * @param  string  $reason  Why, in a sentence an accountant can read.
     * @param  list<CalculationLineInvoiceMention>  $invoiceMentions  Text the invoice has to carry, such as a reverse-charge notice.
     * @param  list<RateLimit>  $limits
     * @param  list<string>  $openFacts  The register's fact names this answer still waits on, such as `evidence.onPrescriptionFromLicensedPractitioner` or `use.forHomeUse`. Send them in the line's `facts` (or the calculation's) and the answer can settle. Empty when nothing you could state would change it.
     * @param  list<CalculationLinePortion>  $portions  A delivery charge carrying goods taxed differently is split between them in proportion to their value and taxed as each. Here is each share, in the order of the lines it follows. Empty for every other line. The shares add up to the line's net, tax and gross.
     * @param  list<CalculationLineBreakdown>  $breakdown  The authorities that make up a combined rate (US state, county, city, district).
     * @param  ?CalculationLineSource  $source  Where the rate was read from.
     * @param  list<Charge>|null  $charges  What the place charges on this line beside the price, each its own invoice line: a deposit on the container, a carrier-bag or single-use plastic levy. Decided by the line's `facts` (`packaging.material`, `packaging.volumeCl`, `packaging.isCarrierBag`, and so on); a fact the deposit turns on and the line does not state is in `open_facts`. Absent on calculations made before 2026-12-07.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $id,
        public string $amount,
        public int $quantity,
        public ?string $category,
        public bool $categoryAssumed,
        public CalculationLineTreatment|string $treatment,
        public ?string $jurisdiction,
        public ?string $rate,
        public CalculationLineRateKind|string|null $rateKind,
        public ?string $net,
        public ?string $tax,
        public string $gross,
        public bool $taxShownOnInvoice,
        public ?MarginSchemeResult $marginScheme,
        public bool $confident,
        public CalculationLineConfidence|string|null $confidence,
        public string $reason,
        public array $invoiceMentions,
        public array $limits,
        public array $openFacts,
        public array $portions,
        public array $breakdown,
        public ?CalculationLineSource $source,
        public ?string $commodityCode = null,
        public ?string $delivery = null,
        public ?array $charges = null,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'CalculationLine'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            id: $r->string('id'),
            amount: $r->string('amount'),
            quantity: $r->int('quantity'),
            category: $r->nullableString('category'),
            categoryAssumed: $r->bool('category_assumed'),
            treatment: $r->enum('treatment', CalculationLineTreatment::class),
            jurisdiction: $r->nullableString('jurisdiction'),
            rate: $r->nullableString('rate'),
            rateKind: $r->nullableEnum('rate_kind', CalculationLineRateKind::class),
            net: $r->nullableString('net'),
            tax: $r->nullableString('tax'),
            gross: $r->string('gross'),
            taxShownOnInvoice: $r->bool('tax_shown_on_invoice'),
            marginScheme: $r->nullableObject('margin_scheme', MarginSchemeResult::fromReader(...)),
            confident: $r->bool('confident'),
            confidence: $r->nullableEnum('confidence', CalculationLineConfidence::class),
            reason: $r->string('reason'),
            invoiceMentions: $r->list('invoice_mentions', CalculationLineInvoiceMention::fromReader(...)),
            limits: $r->list('limits', RateLimit::fromReader(...)),
            openFacts: $r->stringList('open_facts'),
            portions: $r->list('portions', CalculationLinePortion::fromReader(...)),
            breakdown: $r->list('breakdown', CalculationLineBreakdown::fromReader(...)),
            source: $r->nullableObject('source', CalculationLineSource::fromReader(...)),
            commodityCode: $r->nullableString('commodity_code'),
            delivery: $r->nullableString('delivery'),
            charges: $r->nullableList('charges', Charge::fromReader(...)),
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
            'id' => $this->id,
            'amount' => $this->amount,
            'quantity' => $this->quantity,
            'category' => $this->category,
            'category_assumed' => $this->categoryAssumed,
            'treatment' => Values::enum($this->treatment),
            'jurisdiction' => $this->jurisdiction,
            'rate' => $this->rate,
            'rate_kind' => Values::enum($this->rateKind),
            'net' => $this->net,
            'tax' => $this->tax,
            'gross' => $this->gross,
            'tax_shown_on_invoice' => $this->taxShownOnInvoice,
            'margin_scheme' => $this->marginScheme?->toArray(),
            'confident' => $this->confident,
            'confidence' => Values::enum($this->confidence),
            'reason' => $this->reason,
            'invoice_mentions' => array_map(static fn (CalculationLineInvoiceMention $v): array => $v->toArray(), $this->invoiceMentions),
            'limits' => array_map(static fn (RateLimit $v): array => $v->toArray(), $this->limits),
            'open_facts' => $this->openFacts,
            'portions' => array_map(static fn (CalculationLinePortion $v): array => $v->toArray(), $this->portions),
            'breakdown' => array_map(static fn (CalculationLineBreakdown $v): array => $v->toArray(), $this->breakdown),
            'source' => $this->source?->toArray(),
        ];

        if ($this->commodityCode !== null) {
            $out['commodity_code'] = $this->commodityCode;
        }

        if ($this->delivery !== null) {
            $out['delivery'] = $this->delivery;
        }

        if ($this->charges !== null) {
            $out['charges'] = array_map(static fn (Charge $v): array => $v->toArray(), $this->charges);
        }

        return array_merge($this->raw, $out);
    }
}
