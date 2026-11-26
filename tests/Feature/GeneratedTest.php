<?php

declare(strict_types=1);

use Cbox\TaxClient\Tests\Support\Spec;

it('keeps src/Generated in step with the spec', function (): void {
    $root = dirname(__DIR__, 2);
    $spec = (string) Spec::path();

    exec(sprintf('%s %s --check --spec=%s 2>&1', escapeshellarg(PHP_BINARY), escapeshellarg($root.'/bin/generate.php'), escapeshellarg($spec)), $output, $exit);

    expect($exit)->toBe(0, implode("\n", $output));
})->skip(fn (): bool => Spec::path() === null, 'The OpenAPI spec is not in this checkout.');

it('fails the check when the spec changes', function (): void {
    $root = dirname(__DIR__, 2);
    $source = new Spec;
    $spec = Spec::set($source->document(), ['components', 'schemas', 'EuThreshold', 'enum', 3], 'unheard_of');

    $dir = sys_get_temp_dir().'/cboxtax-spec-'.bin2hex(random_bytes(4));
    mkdir($dir.'/schemas', 0777, true);
    foreach (glob(dirname((string) Spec::path()).'/schemas/*.json') ?: [] as $schema) {
        copy($schema, $dir.'/schemas/'.basename($schema));
    }
    file_put_contents($dir.'/cboxtax.json', json_encode($spec, JSON_THROW_ON_ERROR));

    exec(sprintf('%s %s --check --spec=%s 2>&1', escapeshellarg(PHP_BINARY), escapeshellarg($root.'/bin/generate.php'), escapeshellarg($dir.'/cboxtax.json')), $output, $exit);

    array_map('unlink', [...(glob($dir.'/schemas/*.json') ?: []), $dir.'/cboxtax.json']);
    rmdir($dir.'/schemas');
    rmdir($dir);

    expect($exit)->toBe(1)
        ->and(implode("\n", $output))->toContain('changed   Enums/EuThreshold.php');
})->skip(fn (): bool => Spec::path() === null, 'The OpenAPI spec is not in this checkout.');
