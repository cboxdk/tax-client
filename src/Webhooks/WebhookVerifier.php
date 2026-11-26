<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Webhooks;

use Cbox\TaxClient\Exceptions\UnexpectedResponseException;
use Cbox\TaxClient\Exceptions\WebhookSignatureException;
use Cbox\TaxClient\Generated\Models\Event;
use JsonException;

/**
 * Verifies a webhook delivery and returns its event.
 *
 * Cbox Tax signs each delivery with `X-Cbox-Signature: t=<unix>,v1=<hex>`, where
 * the hex is HMAC-SHA256 over `"{t}.{raw body}"` keyed with the endpoint's secret
 * (the whole `whsec_…` string). The timestamp is inside the signature, so a
 * captured delivery cannot be replayed outside the tolerance window.
 *
 * `X-Cbox-Timestamp` is informational and unsigned; it is ignored here. Pass the
 * raw request body, byte for byte: a re-encoded JSON body will not verify.
 */
class WebhookVerifier
{
    public const string HEADER = 'X-Cbox-Signature';

    public const int DEFAULT_TOLERANCE = 300;

    /**
     * @param  string  $payload  The raw request body.
     * @param  string  $signatureHeader  The `X-Cbox-Signature` header value.
     * @param  string|list<string>  $secrets  The endpoint secret; several while rotating one.
     * @param  int  $tolerance  Seconds a signature stays valid, either side of now.
     * @param  int|null  $now  Unix time to verify against; the clock when null.
     *
     * @throws WebhookSignatureException
     */
    public static function verify(string $payload, string $signatureHeader, string|array $secrets, int $tolerance = self::DEFAULT_TOLERANCE, ?int $now = null): Event
    {
        $secrets = array_values(array_filter(is_array($secrets) ? $secrets : [$secrets], static fn (string $s): bool => $s !== ''));

        if ($secrets === []) {
            throw new WebhookSignatureException('No webhook secret was given to verify against.');
        }

        [$timestamp, $signatures] = self::parse($signatureHeader);

        $now ??= time();

        if (abs($now - $timestamp) > $tolerance) {
            throw new WebhookSignatureException(sprintf('The signature timestamp is %d seconds from now, outside the %d-second tolerance.', $now - $timestamp, $tolerance));
        }

        $signed = $timestamp.'.'.$payload;
        $matched = false;

        foreach ($secrets as $secret) {
            $expected = hash_hmac('sha256', $signed, $secret);

            foreach ($signatures as $signature) {
                // Compare every pair: no early exit that would time which one matched.
                $matched = hash_equals($expected, $signature) || $matched;
            }
        }

        if (! $matched) {
            throw new WebhookSignatureException('No signature matches the payload for the given secret.');
        }

        try {
            $data = json_decode($payload, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw new WebhookSignatureException('The signed payload is not JSON: '.$e->getMessage());
        }

        if (! is_array($data)) {
            throw new WebhookSignatureException('The signed payload is not a JSON object.');
        }

        try {
            return Event::fromArray($data);
        } catch (UnexpectedResponseException $e) {
            throw new WebhookSignatureException('The signed payload is not an event: '.$e->detail);
        }
    }

    /**
     * Computes a header for a payload, the way Cbox Tax does. For tests and local
     * tooling that need to send a correctly signed delivery.
     */
    public static function sign(string $payload, string $secret, ?int $timestamp = null): string
    {
        $timestamp ??= time();

        return sprintf('t=%d,v1=%s', $timestamp, hash_hmac('sha256', $timestamp.'.'.$payload, $secret));
    }

    /**
     * @return array{0: int, 1: non-empty-list<string>}
     */
    private static function parse(string $header): array
    {
        $timestamp = null;
        $signatures = [];

        foreach (explode(',', $header) as $part) {
            $pair = explode('=', trim($part), 2);

            if (count($pair) !== 2) {
                continue;
            }

            [$key, $value] = $pair;

            if ($key === 't' && ctype_digit($value)) {
                $timestamp = (int) $value;
            } elseif ($key === 'v1' && preg_match('/^[0-9a-f]{64}$/', $value) === 1) {
                $signatures[] = $value;
            }
        }

        if ($timestamp === null) {
            throw new WebhookSignatureException('The X-Cbox-Signature header has no timestamp (t=).');
        }

        if ($signatures === []) {
            throw new WebhookSignatureException('The X-Cbox-Signature header has no v1 signature.');
        }

        return [$timestamp, $signatures];
    }
}
