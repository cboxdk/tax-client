<?php

declare(strict_types=1);

use Cbox\TaxClient\Http\HttpRequest;
use Cbox\TaxClient\RequestOptions;

/**
 * @return array<string, mixed>
 */
function importBody(): array
{
    return [
        'id' => 'tximp_1', 'object' => 'import', 'livemode' => false, 'seller' => 'sel_1',
        'filename' => 'sales.csv', 'dry_run' => true, 'status' => 'queued', 'rows' => 0,
        'valid_rows' => 0, 'written' => 0, 'errors' => [], 'summary' => [],
        'completed_at' => null, 'created_at' => '2026-09-23T10:00:00Z',
    ];
}

it('uploads a CSV as multipart/form-data, dry_run as 1', function (): void {
    [$client, $transport] = fakeClient();
    $transport->pushJson(202, importBody());

    $import = $client->imports->create(['seller' => 'sel_1', 'contents' => "reference,date\nINV-1,2026-01-01\n", 'filename' => 'sales.csv', 'dry_run' => true]);

    $request = $transport->lastRequest();
    expect($import->id)->toBe('tximp_1')
        ->and($import->meta?->status)->toBe(202)
        ->and($request->header('Content-Type'))->toStartWith('multipart/form-data; boundary=cboxtax-')
        ->and($request->body)->toContain("name=\"seller\"\r\n\r\nsel_1\r\n")
        ->and($request->body)->toContain("name=\"dry_run\"\r\n\r\n1\r\n")
        ->and($request->body)->toContain("name=\"file\"; filename=\"sales.csv\"\r\nContent-Type: text/csv\r\n\r\nreference,date\nINV-1,2026-01-01\n\r\n");
});

it('reads the file from a path', function (): void {
    [$client, $transport] = fakeClient();
    $transport->pushJson(202, importBody());
    $path = tempnam(sys_get_temp_dir(), 'cbx');
    file_put_contents((string) $path, "a,b\n1,2\n");

    $client->imports->create(['seller' => 'sel_1', 'file' => (string) $path]);
    unlink((string) $path);

    expect($transport->lastRequest()->body)->toContain('filename="'.basename((string) $path).'"')
        ->and($transport->lastRequest()->body)->toContain("a,b\n1,2\n")
        ->and($transport->lastRequest()->body)->not->toContain('dry_run');
});

it('resends byte-identical bytes on a retry', function (): void {
    [$client, $transport] = fakeClient();
    $transport->pushConnectionError()->pushError(503, 'source_unavailable')->pushJson(202, importBody());

    $client->imports->create(['seller' => 'sel_1', 'contents' => "x\n"]);

    $requests = $transport->requests();
    expect($requests)->toHaveCount(3)
        ->and(array_unique(array_map(static fn (HttpRequest $r): string => $r->body, $requests)))->toHaveCount(1)
        ->and(array_unique(array_map(static fn (HttpRequest $r): ?string => $r->header('Content-Type'), $requests)))->toHaveCount(1);
});

it('builds the same bytes again for the same idempotency key', function (): void {
    [$client, $transport] = fakeClient();
    $transport->pushJson(202, importBody())->pushJson(202, importBody());

    $client->imports->create(['seller' => 'sel_1', 'contents' => "x\n"], new RequestOptions(idempotencyKey: 'import-7'));
    $client->imports->create(['seller' => 'sel_1', 'contents' => "x\n"], new RequestOptions(idempotencyKey: 'import-7'));

    [$first, $second] = $transport->requests();
    expect($first->body)->toBe($second->body);
});

it('needs a file or contents', function (): void {
    [$client] = fakeClient();

    $client->imports->create(['seller' => 'sel_1']);
})->throws(InvalidArgumentException::class);
