<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Testing;

use Cbox\TaxClient\Http\Sleeper;

/**
 * Records the delays the client would have waited, without waiting.
 */
class FakeSleeper implements Sleeper
{
    /** @var list<float> */
    public array $sleeps = [];

    public function sleep(float $seconds): void
    {
        $this->sleeps[] = $seconds;
    }

    public function total(): float
    {
        return array_sum($this->sleeps);
    }
}
