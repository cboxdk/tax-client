<?php

declare(strict_types=1);

use Cbox\TaxClient\Exceptions\WebhookSignatureException;
use Cbox\TaxClient\Generated\Enums\EventType;
use Cbox\TaxClient\Webhooks\WebhookVerifier;

const SECRET = 'whsec_5kq9XbL0mPz7RtY1aVw4cJ2';
const NOW = 1_790_000_000;

function delivery(): string
{
    return json_encode([
        'id' => 'txevt_1',
        'object' => 'event',
        'type' => 'transaction.created',
        'livemode' => false,
        'api_version' => '2026-09-23',
        'created_at' => '2026-09-23T10:00:00Z',
        'data' => ['object' => ['id' => 'txn_1', 'object' => 'transaction', 'reference' => 'INV-1']],
    ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
}

/**
 * The header exactly as the API computes it: HMAC-SHA256 over "{t}.{body}".
 */
function signed(string $body, string $secret = SECRET, int $t = NOW): string
{
    return 't='.$t.',v1='.hash_hmac('sha256', $t.'.'.$body, $secret);
}

it('verifies a genuine delivery and returns the event', function (): void {
    $event = WebhookVerifier::verify(delivery(), signed(delivery()), SECRET, now: NOW);

    expect($event->id)->toBe('txevt_1')
        ->and($event->type)->toBe(EventType::TransactionCreated)
        ->and($event->data->object['id'])->toBe('txn_1')
        ->and($event->raw['api_version'])->toBe('2026-09-23');
});

it('verifies through the client too', function (): void {
    [$client] = fakeClient();

    expect($client->webhooks->verify(delivery(), signed(delivery()), SECRET, now: NOW)->id)->toBe('txevt_1');
});

it('signs the way it verifies', function (): void {
    expect(WebhookVerifier::sign(delivery(), SECRET, NOW))->toBe(signed(delivery()));
});

it('rejects a tampered body', function (): void {
    WebhookVerifier::verify(str_replace('INV-1', 'INV-2', delivery()), signed(delivery()), SECRET, now: NOW);
})->throws(WebhookSignatureException::class, 'No signature matches');

it('rejects the wrong secret', function (): void {
    WebhookVerifier::verify(delivery(), signed(delivery()), 'whsec_other', now: NOW);
})->throws(WebhookSignatureException::class, 'No signature matches');

it('rejects a stale timestamp and one from the future', function (int $skew): void {
    $header = signed(delivery(), t: NOW + $skew);

    expect(fn () => WebhookVerifier::verify(delivery(), $header, SECRET, now: NOW))
        ->toThrow(WebhookSignatureException::class, 'outside the 300-second tolerance');
})->with([-301, 301, -86400]);

it('accepts a timestamp at the edge of the tolerance', function (): void {
    expect(WebhookVerifier::verify(delivery(), signed(delivery(), t: NOW - 300), SECRET, now: NOW)->id)->toBe('txevt_1');
});

it('rejects a malformed header', function (string $header, string $message): void {
    expect(fn () => WebhookVerifier::verify(delivery(), $header, SECRET, now: NOW))
        ->toThrow(WebhookSignatureException::class, $message);
})->with([
    'empty' => ['', 'no timestamp'],
    'no v1' => ['t='.NOW, 'no v1 signature'],
    'no t' => ['v1='.str_repeat('a', 64), 'no timestamp'],
    'v1 not hex' => ['t='.NOW.',v1=zz', 'no v1 signature'],
    'garbage' => ['nonsense', 'no timestamp'],
]);

it('ignores an unsigned X-Cbox-Timestamp: only the signed t counts', function (): void {
    // A replayer could set X-Cbox-Timestamp to now; the verifier never reads it.
    $header = signed(delivery(), t: NOW - 3600);

    expect(fn () => WebhookVerifier::verify(delivery(), $header, SECRET, now: NOW))
        ->toThrow(WebhookSignatureException::class);
});

it('accepts any of several secrets while one is rotated', function (): void {
    $new = 'whsec_new_secret';

    expect(WebhookVerifier::verify(delivery(), signed(delivery(), $new), [SECRET, $new], now: NOW)->id)->toBe('txevt_1')
        ->and(WebhookVerifier::verify(delivery(), signed(delivery()), [SECRET, $new], now: NOW)->id)->toBe('txevt_1');
});

it('accepts a header carrying several v1 signatures', function (): void {
    $header = 't='.NOW.',v1='.hash_hmac('sha256', NOW.'.'.delivery(), 'whsec_old').',v1='.hash_hmac('sha256', NOW.'.'.delivery(), SECRET);

    expect(WebhookVerifier::verify(delivery(), $header, SECRET, now: NOW)->id)->toBe('txevt_1');
});

it('rejects a signed payload that is not an event', function (): void {
    $body = '{"hello":"world"}';

    WebhookVerifier::verify($body, signed($body), SECRET, now: NOW);
})->throws(WebhookSignatureException::class, 'not an event');

it('needs a secret', function (): void {
    WebhookVerifier::verify(delivery(), signed(delivery()), [], now: NOW);
})->throws(WebhookSignatureException::class, 'No webhook secret');
