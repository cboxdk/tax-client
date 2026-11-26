<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Http;

/**
 * Waits between retries. Swap it for Testing\FakeSleeper to assert delays without
 * waiting for them.
 */
interface Sleeper
{
    public function sleep(float $seconds): void;
}
