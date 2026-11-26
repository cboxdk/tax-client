#!/usr/bin/env php
<?php

declare(strict_types=1);

/**
 * Generates src/Generated/** from the Cbox Tax OpenAPI spec (JSON):
 *
 *   Enums/*          string-backed enums, one per enum in the spec
 *   Models/*         readonly response models with fromArray()/toArray()
 *   Operation.php    every operationId: method, path, path and query parameters
 *   RequestShapes.php  PHPStan array shapes for every request body and query
 *   Spec.php         the API version the models describe
 *
 *   php bin/generate.php                  # write
 *   php bin/generate.php --check          # exit 1 when src/Generated is stale
 *   php bin/generate.php --spec=path.json # or CBOXTAX_SPEC=path.json
 *
 * The default spec is ../../openapi/cboxtax.json, where it sits in the Cbox Tax
 * repository. The output is deterministic, so --check is a plain byte comparison.
 */
$root = dirname(__DIR__);
$check = in_array('--check', $argv, true);
$specPath = getenv('CBOXTAX_SPEC') ?: $root.'/../../openapi/cboxtax.json';

foreach ($argv as $arg) {
    if (str_starts_with($arg, '--spec=')) {
        $specPath = substr($arg, strlen('--spec='));
    }
}

if (! is_file($specPath)) {
    fwrite(STDERR, "OpenAPI spec not found at {$specPath}. Pass --spec=<path> or set CBOXTAX_SPEC.\n");
    exit(2);
}

try {
    $generator = new SpecGenerator(
        json_decode((string) file_get_contents($specPath), true, 512, JSON_THROW_ON_ERROR),
        dirname((string) realpath($specPath)),
    );
    $files = $generator->run();
} catch (Throwable $e) {
    fwrite(STDERR, 'Generation failed: '.$e->getMessage()."\n");
    exit(2);
}

$outDir = $root.'/src/Generated';
$existing = [];

if (is_dir($outDir)) {
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($outDir, FilesystemIterator::SKIP_DOTS));
    foreach ($iterator as $file) {
        if ($file->isFile()) {
            $existing[substr($file->getPathname(), strlen($outDir) + 1)] = (string) file_get_contents($file->getPathname());
        }
    }
}

ksort($existing);

if ($check) {
    $stale = [];

    foreach ($files as $path => $content) {
        if (! isset($existing[$path])) {
            $stale[] = "missing   {$path}";
        } elseif ($existing[$path] !== $content) {
            $stale[] = "changed   {$path}";
        }
    }

    foreach (array_keys(array_diff_key($existing, $files)) as $path) {
        $stale[] = "obsolete  {$path}";
    }

    if ($stale !== []) {
        fwrite(STDERR, "src/Generated is stale against {$specPath}:\n\n  ".implode("\n  ", $stale)."\n\nRun `composer generate`.\n");
        exit(1);
    }

    echo 'src/Generated is up to date ('.count($files)." files).\n";
    exit(0);
}

foreach (array_keys(array_diff_key($existing, $files)) as $path) {
    unlink($outDir.'/'.$path);
}

foreach ($files as $path => $content) {
    $target = $outDir.'/'.$path;
    if (! is_dir(dirname($target))) {
        mkdir(dirname($target), 0777, true);
    }
    if (($existing[$path] ?? null) !== $content) {
        file_put_contents($target, $content);
    }
}

echo 'Wrote '.count($files)." files to src/Generated.\n";
exit(0);

final class SpecGenerator
{
    private const string NS = 'Cbox\\TaxClient\\Generated';

    /** Component schemas that are not response models. */
    private const array SKIP_MODELS = ['Error', 'ListEnvelope'];

    /** Inline enums named by their values, where several properties share one set. */
    private const array ENUM_NAMES_BY_VALUES = [
        'business|consumer' => 'CustomerType',
        'exclusive|inclusive' => 'Pricing',
        'invoice|line' => 'Rounding',
        'live|test' => 'Environment',
    ];

    /** Inline objects that get a name other than Owner + Property. */
    private const array MODEL_NAMES = [
        'Calculation.totals' => 'Totals',
        'MonitoringMeasurementDetail.counted_transactions' => 'CountedTransaction',
    ];

    /** Operations whose success response composes a model with more fields. */
    private const array RESPONSE_MODEL_NAMES = [
        'getMonitoring' => 'MonitoringMeasurementDetail',
    ];

    /** Operations whose body is not JSON: the client builds it by hand. */
    private const array HAND_BUILT_BODIES = ['createImport'];

    /** @var array<string, array{values: list<string>, description: ?string, source: string}> */
    private array $enums = [];

    /** @var array<string, array{schema: array<string, mixed>, source: string}> */
    private array $models = [];

    /** @var array<string, string> */
    private array $shapes = [];

    /** @var array<string, array<string, mixed>> */
    private array $external = [];

    /**
     * @param  array<string, mixed>  $spec
     */
    public function __construct(private array $spec, private string $specDir) {}

    /**
     * @return array<string, string> relative path => content
     */
    public function run(): array
    {
        $schemas = $this->spec['components']['schemas'];

        $this->registerEnum('ErrorType', $schemas['Error']['properties']['error']['properties']['type'], '#/components/schemas/Error/properties/error/properties/type');

        foreach ($schemas as $name => $schema) {
            if (isset($schema['enum'])) {
                $this->registerEnum($name, $schema, '#/components/schemas/'.$name);
            }
        }

        $operations = $this->operations();

        foreach ($operations as $op) {
            $this->responseModel($op);
        }

        // Models register nested models as they are rendered; loop until stable.
        $rendered = [];
        do {
            $pending = array_diff(array_keys($this->models), array_keys($rendered));
            foreach ($pending as $name) {
                $rendered[$name] = $this->renderModel($name);
            }
        } while ($pending !== []);

        foreach ($operations as $op) {
            $this->requestShapes($op);
        }

        $files = [];
        ksort($rendered);
        foreach ($rendered as $name => $code) {
            $files['Models/'.$name.'.php'] = $code;
        }

        ksort($this->enums);
        foreach ($this->enums as $name => $enum) {
            $files['Enums/'.$name.'.php'] = $this->renderEnum($name, $enum);
        }

        $files['Operation.php'] = $this->renderOperations($operations);
        $files['RequestShapes.php'] = $this->renderShapes();
        $files['Spec.php'] = $this->renderSpec();

        ksort($files);

        return $files;
    }

    // ---------------------------------------------------------------- operations

    /**
     * @return list<array{id: string, method: string, path: string, summary: string, pathParams: list<string>, query: list<array{name: string, required: bool, schema: array<string, mixed>}>, body: ?array<string, mixed>, bodyType: ?string, idempotent: bool, responses: array<string, mixed>}>
     */
    private function operations(): array
    {
        $out = [];

        foreach ($this->spec['paths'] as $path => $item) {
            $shared = $item['parameters'] ?? [];

            foreach (['get', 'post', 'patch', 'put', 'delete'] as $method) {
                if (! isset($item[$method])) {
                    continue;
                }

                $op = $item[$method];
                $pathParams = [];
                $query = [];
                $idempotent = false;

                foreach ([...$shared, ...($op['parameters'] ?? [])] as $param) {
                    $param = $this->deref($param);

                    match ($param['in']) {
                        'path' => $pathParams[] = $param['name'],
                        'query' => $query[] = ['name' => $param['name'], 'required' => (bool) ($param['required'] ?? false), 'schema' => $param['schema'] ?? []],
                        'header' => $idempotent = $idempotent || $param['name'] === 'Idempotency-Key',
                        default => null,
                    };
                }

                preg_match_all('/\{([^}]+)\}/', $path, $m);
                if ($m[1] !== $pathParams) {
                    throw new RuntimeException("{$op['operationId']}: path parameters do not match the template {$path}.");
                }

                $content = $op['requestBody']['content'] ?? [];
                $bodyType = array_key_first($content);

                $out[] = [
                    'id' => $op['operationId'],
                    'method' => strtoupper($method),
                    'path' => $path,
                    'summary' => (string) ($op['summary'] ?? ''),
                    'pathParams' => $pathParams,
                    'query' => $query,
                    'body' => $bodyType === null ? null : ($content[$bodyType]['schema'] ?? null),
                    'bodyType' => $bodyType,
                    'idempotent' => $idempotent,
                    'responses' => $op['responses'],
                ];
            }
        }

        return $out;
    }

    /**
     * @param  array<string, mixed>  $op
     */
    private function responseModel(array $op): void
    {
        foreach ($op['responses'] as $code => $response) {
            if (! preg_match('/^(2\d\d|503)$/', (string) $code)) {
                continue;
            }

            $schema = $this->deref($response)['content']['application/json']['schema'] ?? null;
            if ($schema === null) {
                continue;
            }

            if (isset($schema['$ref'])) {
                $this->typeOf($schema, 'Response', $op['id']);

                continue;
            }

            if (isset($schema['allOf'])) {
                $base = $schema['allOf'][0]['$ref'] ?? '';
                $extension = $schema['allOf'][1] ?? [];

                if ($base === '#/components/schemas/ListEnvelope') {
                    $this->typeOf($extension['properties']['data']['items'], 'Response', $op['id']);

                    continue;
                }

                $extraProps = $extension['properties'] ?? [];
                $onlyConsts = array_filter($extraProps, static fn (array $p): bool => ! array_key_exists('const', $p)) === [];

                if ($onlyConsts) {
                    $this->typeOf(['$ref' => $base], 'Response', $op['id']);

                    continue;
                }

                $name = self::RESPONSE_MODEL_NAMES[$op['id']] ?? throw new RuntimeException("{$op['id']}: its response composes a model; name it in RESPONSE_MODEL_NAMES.");
                $this->registerModel($name, $this->merge($schema), '#/paths/'.str_replace(['~', '/'], ['~0', '~1'], $op['path']).'/'.strtolower($op['method']).'/responses/'.$code.'/content/application~1json/schema');

                continue;
            }

            if (($schema['type'] ?? null) === 'object' && ! isset($schema['properties'])) {
                continue; // a free-form document (openapi.json)
            }

            throw new RuntimeException("{$op['id']}: unsupported response schema.");
        }
    }

    // ------------------------------------------------------------------- schemas

    /**
     * @param  array<string, mixed>  $schema
     * @return array<string, mixed>
     */
    private function deref(array $schema): array
    {
        while (isset($schema['$ref'])) {
            [, $schema] = $this->resolve($schema['$ref']);
        }

        return $schema;
    }

    /**
     * @return array{0: ?string, 1: array<string, mixed>}
     */
    private function resolve(string $ref): array
    {
        if (str_starts_with($ref, '#/')) {
            $node = $this->spec;
            foreach (explode('/', substr($ref, 2)) as $segment) {
                $node = $node[str_replace(['~1', '~0'], ['/', '~'], $segment)] ?? throw new RuntimeException("Unresolvable \$ref {$ref}.");
            }

            $name = preg_match('#^\#/components/schemas/([^/]+)$#', $ref, $m) ? $m[1] : null;

            return [$name, $node];
        }

        // https://data.cboxtax.com/schema/2.6.1.json#/$defs/percentage lives beside the spec.
        if (preg_match('#^https://data\.cboxtax\.com/schema/([\d.]+)\.json\#/(.+)$#', $ref, $m)) {
            $file = $this->specDir.'/schemas/cadastre-'.$m[1].'.json';
            $this->external[$file] ??= json_decode((string) file_get_contents($file), true, 512, JSON_THROW_ON_ERROR);
            $node = $this->external[$file];
            foreach (explode('/', $m[2]) as $segment) {
                $node = $node[$segment] ?? throw new RuntimeException("Unresolvable \$ref {$ref}.");
            }

            return [null, $node];
        }

        throw new RuntimeException("Unsupported \$ref {$ref}.");
    }

    /**
     * Folds an allOf into one object schema.
     *
     * @param  array<string, mixed>  $schema
     * @return array<string, mixed>
     */
    private function merge(array $schema): array
    {
        $merged = ['type' => 'object', 'required' => [], 'properties' => []];

        foreach ($schema['allOf'] as $part) {
            // Inline objects of a referenced model keep that model's names.
            $owner = isset($part['$ref']) ? $this->resolve($part['$ref'])[0] : null;
            $part = $this->deref($part);
            if (isset($part['allOf'])) {
                $part = $this->merge($part);
            }
            $merged['required'] = array_values(array_unique([...$merged['required'], ...($part['required'] ?? [])]));
            foreach ($part['properties'] ?? [] as $name => $property) {
                $merged['properties'][$name] = $owner === null || isset($property['x-owner']) ? $property : [...$property, 'x-owner' => $owner];
            }
            if (isset($part['description']) && ! isset($merged['description'])) {
                $merged['description'] = $part['description'];
            }
        }

        return $merged;
    }

    /**
     * @param  array<string, mixed>  $schema
     */
    private function isObjectModel(array $schema): bool
    {
        return isset($schema['properties']) || isset($schema['allOf']);
    }

    /**
     * @param  array<string, mixed>  $schema
     */
    private function registerModel(string $name, array $schema, string $source): string
    {
        if (in_array($name, self::SKIP_MODELS, true)) {
            throw new RuntimeException("{$name} is not a response model.");
        }

        if (isset($schema['allOf'])) {
            $schema = $this->merge($schema);
        }

        if (isset($this->models[$name])) {
            if (json_encode($this->models[$name]['schema']) !== json_encode($schema)) {
                throw new RuntimeException("Two different objects want the model name {$name} ({$this->models[$name]['source']} and {$source}). Add a MODEL_NAMES entry.");
            }

            // Name the component schema as the source when an inline copy came first.
            if (preg_match('#^\#/components/schemas/[^/]+$#', $source) === 1) {
                $this->models[$name]['source'] = $source;
            }

            return $name;
        }

        if (isset($this->enums[$name])) {
            throw new RuntimeException("The model name {$name} is already an enum.");
        }

        $this->models[$name] = ['schema' => $schema, 'source' => $source];

        return $name;
    }

    /**
     * @param  array<string, mixed>  $schema
     */
    private function registerEnum(string $name, array $schema, string $source): string
    {
        $values = array_values(array_filter($schema['enum'], static fn (mixed $v): bool => $v !== null));

        foreach ($values as $value) {
            if (! is_string($value)) {
                throw new RuntimeException("{$source}: only string enums are supported.");
            }
        }

        if (isset($this->enums[$name])) {
            if ($this->enums[$name]['values'] !== $values) {
                throw new RuntimeException("Two different enums want the name {$name} ({$this->enums[$name]['source']} and {$source}).");
            }

            return $name;
        }

        $this->enums[$name] = ['values' => $values, 'description' => $schema['description'] ?? null, 'source' => $source];

        return $name;
    }

    /**
     * An inline enum: shared by value set where one is declared, else Owner + Property.
     *
     * @param  array<string, mixed>  $schema
     */
    private function inlineEnum(array $schema, string $owner, string $property, string $source): string
    {
        $values = array_values(array_filter($schema['enum'], static fn (mixed $v): bool => $v !== null));
        $sorted = $values;
        sort($sorted);

        $name = self::ENUM_NAMES_BY_VALUES[implode('|', $sorted)] ?? null;

        if ($name === null) {
            foreach ($this->enums as $existing => $enum) {
                $known = $enum['values'];
                sort($known);
                if ($known === $sorted && ! str_starts_with($enum['source'], '#/components/schemas/Error')) {
                    return $existing;
                }
            }
        }

        return $this->registerEnum($name ?? $owner.self::studly($property), $schema, $source);
    }

    /**
     * The type of one property, registering the models and enums it needs.
     *
     * @param  array<string, mixed>  $schema
     * @return array<string, mixed> kind + details
     */
    private function typeOf(array $schema, string $owner, string $property, bool $item = false, string $source = ''): array
    {
        $source = $source !== '' ? $source : "{$owner}.{$property}";
        unset($schema['x-owner']);

        if (isset($schema['$ref'])) {
            [$name, $target] = $this->resolve($schema['$ref']);

            if ($name === null) {
                return $this->typeOf($target, $owner, $property, $item, $schema['$ref']);
            }

            if (isset($target['enum'])) {
                return ['kind' => 'enum', 'class' => $this->registerEnum($name, $target, '#/components/schemas/'.$name), 'nullable' => false];
            }

            if ($this->isObjectModel($target)) {
                return ['kind' => 'model', 'class' => $this->registerModel($name, $target, '#/components/schemas/'.$name), 'nullable' => false];
            }

            return $this->typeOf($target, $owner, $property, $item, '#/components/schemas/'.$name);
        }

        foreach (['oneOf', 'anyOf'] as $keyword) {
            if (isset($schema[$keyword])) {
                $variants = array_values(array_filter($schema[$keyword], static fn (array $v): bool => ($v['type'] ?? null) !== 'null'));
                $nullable = count($variants) < count($schema[$keyword]);

                if (count($variants) === 1) {
                    $type = $this->typeOf($variants[0], $owner, $property, $item, $source);
                    $type['nullable'] = $type['nullable'] || $nullable;

                    return $type;
                }

                $classes = [];
                $discriminators = [];
                foreach ($variants as $variant) {
                    $type = $this->typeOf($variant, $owner, $property, $item, $source);
                    if ($type['kind'] !== 'model') {
                        return ['kind' => 'unsupported', 'nullable' => $nullable, 'why' => "{$source}: a oneOf that is not all objects"];
                    }
                    $classes[] = $type['class'];
                    $discriminators[$type['class']] = $this->discriminator($this->deref($variant));
                }

                return ['kind' => 'union', 'classes' => $classes, 'discriminators' => $discriminators, 'nullable' => $nullable];
            }
        }

        if (isset($schema['allOf'])) {
            $name = self::MODEL_NAMES["{$owner}.{$property}"] ?? $owner.self::studly($item ? self::singular($property) : $property);

            return ['kind' => 'model', 'class' => $this->registerModel($name, $this->merge($schema), $source), 'nullable' => false];
        }

        if (array_key_exists('const', $schema)) {
            return ['kind' => match (true) {
                is_bool($schema['const']) => 'bool',
                is_int($schema['const']) => 'int',
                default => 'string',
            }, 'nullable' => false];
        }

        $types = (array) ($schema['type'] ?? (isset($schema['enum']) ? 'string' : (isset($schema['properties']) ? 'object' : [])));
        $nullable = in_array('null', $types, true) || in_array(null, $schema['enum'] ?? [1], true);
        $types = array_values(array_diff($types, ['null']));

        if (isset($schema['enum'])) {
            return ['kind' => 'enum', 'class' => $this->inlineEnum($schema, $owner, $property, $source), 'nullable' => $nullable];
        }

        if (count($types) > 1) {
            return ['kind' => 'unsupported', 'nullable' => $nullable, 'why' => "{$source}: several types"];
        }

        return match ($types[0] ?? 'null') {
            'string' => ['kind' => 'string', 'nullable' => $nullable],
            'integer' => ['kind' => 'int', 'nullable' => $nullable],
            'number' => ['kind' => 'float', 'nullable' => $nullable],
            'boolean' => ['kind' => 'bool', 'nullable' => $nullable],
            // `{type: null}` alone: always null, typed as the string it would be.
            'null' => ['kind' => 'string', 'nullable' => true],
            'array' => ['kind' => 'list', 'item' => isset($schema['items']) ? $this->typeOf($schema['items'], $owner, $property, true, $source.'/items') : ['kind' => 'mixed', 'nullable' => true], 'nullable' => $nullable],
            'object' => match (true) {
                isset($schema['properties']) => ['kind' => 'model', 'class' => $this->registerModel(self::MODEL_NAMES["{$owner}.{$property}"] ?? $owner.self::studly($item ? self::singular($property) : $property), $schema, $source), 'nullable' => $nullable],
                is_array($schema['additionalProperties'] ?? null) => ['kind' => 'map', 'item' => $this->typeOf($schema['additionalProperties'], $owner, $property, true, $source.'/additionalProperties'), 'nullable' => $nullable],
                default => ['kind' => 'map', 'item' => ['kind' => 'mixed', 'nullable' => true], 'nullable' => $nullable],
            },
            default => ['kind' => 'unsupported', 'nullable' => $nullable, 'why' => "{$source}: type {$types[0]}"],
        };
    }

    /**
     * How to tell one variant of a oneOf from the others: a property with a const.
     *
     * @param  array<string, mixed>  $schema
     * @return array{0: string, 1: mixed}|null
     */
    private function discriminator(array $schema): ?array
    {
        foreach ($schema['properties'] ?? [] as $name => $property) {
            if (array_key_exists('const', $property)) {
                return [$name, $property['const']];
            }
        }

        return null;
    }

    // -------------------------------------------------------------------- models

    private function renderModel(string $name): string
    {
        $schema = $this->models[$name]['schema'];
        $source = $this->models[$name]['source'];
        $required = $schema['required'] ?? [];
        $props = [];

        foreach ($schema['properties'] ?? [] as $wire => $property) {
            $type = $this->typeOf($property, $property['x-owner'] ?? $name, $wire, false, str_starts_with($source, '#') ? "{$source}/properties/{$wire}" : '');
            $php = self::camel($wire);

            if (in_array($php, ['raw', 'meta'], true)) {
                throw new RuntimeException("{$name}.{$wire}: the property name {$php} is reserved.");
            }

            $props[] = [
                'wire' => $wire,
                'php' => $php,
                'type' => $type,
                'required' => in_array($wire, $required, true),
                'description' => $property['description'] ?? $this->deref($property)['description'] ?? null,
            ];
        }

        // Required parameters first, then optional ones with a null default.
        usort($props, static fn (array $a, array $b): int => $b['required'] <=> $a['required']);

        $uses = ['Cbox\\TaxClient\\ResponseMeta', 'Cbox\\TaxClient\\Support\\Reader'];
        $params = [];
        $docs = [];
        $reads = [];
        $writes = [];
        $optionalWrites = [];

        foreach ($props as $prop) {
            $type = $prop['type'];
            $nullable = $type['nullable'] || ! $prop['required'];

            if ($type['kind'] === 'unsupported') {
                throw new RuntimeException("{$name}.{$prop['wire']}: {$type['why']}.");
            }

            foreach ($this->classesIn($type) as $class) {
                if (isset($this->enums[$class])) {
                    $uses[] = self::NS.'\\Enums\\'.$class;
                    $uses[] = 'Cbox\\TaxClient\\Support\\Values';
                }
            }

            $native = $this->nativeType($type, $nullable);
            $doc = $this->docType($type, $nullable);
            $params[] = sprintf('public %s $%s%s,', $native, $prop['php'], $prop['required'] ? '' : ' = null');

            $description = $prop['description'] === null ? '' : '  '.self::oneLine($prop['description']);
            if ($doc !== null || $description !== '') {
                $docs[] = sprintf('@param  %s  $%s%s', $doc ?? $native, $prop['php'], $description);
            }

            $reads[] = sprintf('%s: %s,', $prop['php'], $this->readExpr($type, $nullable, $prop['wire']));

            if ($prop['required']) {
                $writes[] = sprintf("'%s' => %s,", $prop['wire'], $this->writeExpr($type, $nullable, '$this->'.$prop['php']));
            } else {
                // Guarded by a null check, so written as non-nullable.
                $optionalWrites[] = [$prop['wire'], $prop['php'], $this->writeExpr($type, false, '$this->'.$prop['php'])];
            }
        }

        $docs[] = '@param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.';
        $docs[] = '@param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.';

        $uses = array_values(array_unique($uses));
        sort($uses);

        $description = $schema['description'] ?? null;
        $classDoc = [];
        if ($description !== null) {
            foreach (self::wrap($description) as $line) {
                $classDoc[] = $line;
            }
            $classDoc[] = '';
        }
        $classDoc[] = sprintf('Generated from `%s` by bin/generate.php; do not edit.', $source);

        $code = "<?php\n\ndeclare(strict_types=1);\n\nnamespace ".self::NS."\\Models;\n\n";
        foreach ($uses as $use) {
            $code .= "use {$use};\n";
        }
        $code .= "\n".self::docblock($classDoc, 0);
        $code .= "readonly class {$name}\n{\n";
        $code .= self::docblock($docs, 4);
        $code .= "    public function __construct(\n";
        foreach ($params as $param) {
            $code .= "        {$param}\n";
        }
        $code .= "        public array \$raw = [],\n";
        $code .= "        public ?ResponseMeta \$meta = null,\n";
        $code .= "    ) {}\n\n";

        $code .= self::docblock(['@param  array<mixed>  $data  A decoded JSON object.'], 4);
        $code .= "    public static function fromArray(array \$data, ?ResponseMeta \$meta = null): self\n    {\n";
        $code .= "        return self::fromReader(new Reader(\$data, '{$name}'), \$meta);\n    }\n\n";

        $code .= self::docblock(['@internal'], 4);
        $code .= "    public static function fromReader(Reader \$r, ?ResponseMeta \$meta = null): self\n    {\n";
        $code .= "        return new self(\n";
        foreach ($reads as $read) {
            $code .= "            {$read}\n";
        }
        $code .= "            raw: \$r->data(),\n";
        $code .= "            meta: \$meta,\n";
        $code .= "        );\n    }\n\n";

        $code .= self::docblock(['The object in its wire form: the known fields over `raw`, so fields this', 'SDK version does not know survive a round trip.', '', '@return array<mixed>'], 4);
        $code .= "    public function toArray(): array\n    {\n";
        if ($optionalWrites === []) {
            $code .= "        return array_merge(\$this->raw, [\n";
            foreach ($writes as $write) {
                $code .= "            {$write}\n";
            }
            $code .= "        ]);\n";
        } else {
            $code .= $writes === [] ? "        \$out = [];\n" : "        \$out = [\n";
            foreach ($writes as $write) {
                $code .= "            {$write}\n";
            }
            $code .= $writes === [] ? '' : "        ];\n";
            foreach ($optionalWrites as [$wire, $php, $write]) {
                $code .= "\n        if (\$this->{$php} !== null) {\n            \$out['{$wire}'] = {$write};\n        }\n";
            }
            $code .= "\n        return array_merge(\$this->raw, \$out);\n";
        }
        $code .= "    }\n}\n";

        return $code;
    }

    /**
     * @param  array<string, mixed>  $type
     * @return list<string>
     */
    private function classesIn(array $type): array
    {
        return match ($type['kind']) {
            'enum', 'model' => [$type['class']],
            'union' => $type['classes'],
            'list', 'map' => $this->classesIn($type['item']),
            default => [],
        };
    }

    /**
     * @param  array<string, mixed>  $type
     */
    private function nativeType(array $type, bool $nullable): string
    {
        $base = match ($type['kind']) {
            'string', 'int', 'float', 'bool' => $type['kind'],
            'enum' => $type['class'].'|string',
            'model' => $type['class'],
            'union' => implode('|', $type['classes']),
            'list', 'map' => 'array',
            'mixed' => 'mixed',
        };

        if (! $nullable || $base === 'mixed') {
            return $base;
        }

        return str_contains($base, '|') ? $base.'|null' : '?'.$base;
    }

    /**
     * The PHPDoc type, where it says more than the native one.
     *
     * @param  array<string, mixed>  $type
     */
    private function docType(array $type, bool $nullable): ?string
    {
        $doc = match ($type['kind']) {
            'list' => 'list<'.$this->itemDoc($type['item']).'>',
            'map' => 'array<'.$this->itemDoc($type['item']).'>',
            default => null,
        };

        return $doc === null ? null : ($nullable ? $doc.'|null' : $doc);
    }

    /**
     * @param  array<string, mixed>  $type
     */
    private function itemDoc(array $type): string
    {
        return match ($type['kind']) {
            'string', 'int', 'float', 'bool', 'mixed' => $type['kind'],
            'model' => $type['class'],
            'union' => implode('|', $type['classes']),
            'enum' => $type['class'].'|string',
            default => throw new RuntimeException('Unsupported item kind '.$type['kind'].'.'),
        };
    }

    /**
     * @param  array<string, mixed>  $type
     */
    private function readExpr(array $type, bool $nullable, string $wire): string
    {
        $n = $nullable ? 'nullable' : '';
        $method = static fn (string $base): string => $nullable ? $n.ucfirst($base) : $base;

        return match ($type['kind']) {
            'string', 'int', 'float', 'bool' => sprintf("\$r->%s('%s')", $method($type['kind']), $wire),
            'enum' => sprintf("\$r->%s('%s', %s::class)", $method('enum'), $wire, $type['class']),
            'model' => sprintf("\$r->%s('%s', %s::fromReader(...))", $method('object'), $wire, $type['class']),
            'union' => sprintf("\$r->%s('%s', %s)", $method('object'), $wire, $this->unionFactory($type)),
            'list' => match ($type['item']['kind']) {
                'string' => sprintf("\$r->%s('%s')", $method('stringList'), $wire),
                'mixed' => sprintf("\$r->%s('%s')", $method('mixedList'), $wire),
                'model' => sprintf("\$r->%s('%s', %s::fromReader(...))", $method('list'), $wire, $type['item']['class']),
                'union' => sprintf("\$r->%s('%s', %s)", $method('list'), $wire, $this->unionFactory($type['item'])),
                default => throw new RuntimeException("{$wire}: unsupported list item {$type['item']['kind']}."),
            },
            'map' => match ($type['item']['kind']) {
                'string' => sprintf("\$r->%s('%s')", $method('stringMap'), $wire),
                'mixed' => sprintf("\$r->%s('%s')", $method('mixedMap'), $wire),
                default => throw new RuntimeException("{$wire}: unsupported map value {$type['item']['kind']}."),
            },
            default => throw new RuntimeException("{$wire}: unsupported kind {$type['kind']}."),
        };
    }

    /**
     * @param  array<string, mixed>  $type
     */
    private function unionFactory(array $type): string
    {
        $fallback = null;
        $checks = [];

        foreach ($type['classes'] as $class) {
            $discriminator = $type['discriminators'][$class];
            if ($discriminator === null) {
                if ($fallback !== null) {
                    throw new RuntimeException("{$class} and {$fallback} cannot be told apart.");
                }
                $fallback = $class;
            } else {
                $checks[] = sprintf("\$v->peek('%s') === %s ? %s::fromReader(\$v)", $discriminator[0], var_export($discriminator[1], true), $class);
            }
        }

        if ($fallback === null) {
            throw new RuntimeException('A oneOf needs one variant without a const discriminator as the fallback.');
        }

        $checks[] = $fallback.'::fromReader($v)';

        return sprintf('static fn (Reader $v): %s => %s', implode('|', $type['classes']), implode(' : ', $checks));
    }

    /**
     * @param  array<string, mixed>  $type
     */
    private function writeExpr(array $type, bool $nullable, string $expr): string
    {
        $q = $nullable ? '?' : '';

        return match ($type['kind']) {
            'enum' => "Values::enum({$expr})",
            'model', 'union' => "{$expr}{$q}->toArray()",
            'list' => match ($type['item']['kind']) {
                'model', 'union' => ($nullable ? "{$expr} === null ? null : " : '').sprintf('array_map(static fn (%s $v): array => $v->toArray(), %s)', $this->itemDoc($type['item']), $expr),
                default => $expr,
            },
            default => $expr,
        };
    }

    // --------------------------------------------------------------------- enums

    /**
     * @param  array{values: list<string>, description: ?string, source: string}  $enum
     */
    private function renderEnum(string $name, array $enum): string
    {
        $doc = [];
        if ($enum['description'] !== null) {
            $doc = self::wrap($enum['description']);
            $doc[] = '';
        }
        $doc[] = 'A value this SDK version does not know is read as a plain string, never an error:';
        $doc[] = 'models type these properties `'.$name.'|string`.';
        $doc[] = '';
        $doc[] = sprintf('Generated from `%s` by bin/generate.php; do not edit.', $enum['source']);

        $code = "<?php\n\ndeclare(strict_types=1);\n\nnamespace ".self::NS."\\Enums;\n\n";
        $code .= self::docblock($doc, 0);
        $code .= "enum {$name}: string\n{\n";
        $cases = [];
        foreach ($enum['values'] as $value) {
            $case = self::studly($value);
            if (isset($cases[$case])) {
                throw new RuntimeException("{$name}: two values map to the case {$case}.");
            }
            $cases[$case] = true;
            $code .= "    case {$case} = '".addcslashes($value, "'\\")."';\n";
        }

        return $code."}\n";
    }

    // ---------------------------------------------------------------- operations

    /**
     * @param  list<array<string, mixed>>  $operations
     */
    private function renderOperations(array $operations): string
    {
        $code = "<?php\n\ndeclare(strict_types=1);\n\nnamespace ".self::NS.";\n\n";
        $code .= self::docblock([
            'Every operation in the Cbox Tax API: its method, path template, and parameters.',
            'The client builds every request from this table, and a test proves every',
            'operation is reachable through a resource method.',
            '',
            'Generated from the spec\'s `paths` by bin/generate.php; do not edit.',
        ], 0);
        $code .= "enum Operation: string\n{\n";
        foreach ($operations as $op) {
            $code .= self::docblock([$op['summary'].'.', '', "`{$op['method']} {$op['path']}`"], 4);
            $code .= '    case '.self::studly($op['id'])." = '{$op['id']}';\n\n";
        }

        $methods = [
            ['method', 'string', 'The HTTP method.', static fn (array $op): string => "'{$op['method']}'"],
            ['path', 'string', 'The path template, with `{name}` placeholders.', static fn (array $op): string => "'{$op['path']}'"],
            ['pathParams', 'array', "The path placeholders, in order.\n\n@return list<string>", static fn (array $op): string => self::stringList($op['pathParams'])],
            ['queryParams', 'array', "The query parameters the spec declares.\n\n@return list<string>", static fn (array $op): string => self::stringList(array_column($op['query'], 'name'))],
            ['requestContentType', '?string', 'The request body\'s media type, or null when it has none.', static fn (array $op): string => $op['bodyType'] === null ? 'null' : "'{$op['bodyType']}'"],
            ['acceptsIdempotencyKey', 'bool', 'Whether the operation takes an `Idempotency-Key` header.', static fn (array $op): string => $op['idempotent'] ? 'true' : 'false'],
        ];

        foreach ($methods as $i => [$method, $return, $doc, $value]) {
            $code .= ($i === 0 ? '' : "\n").self::docblock(explode("\n", $doc), 4);
            $code .= "    public function {$method}(): {$return}\n    {\n        return match (\$this) {\n";

            // One arm per distinct value keeps the table readable.
            $arms = [];
            foreach ($operations as $op) {
                $arms[$value($op)][] = 'self::'.self::studly($op['id']);
            }
            foreach ($arms as $result => $cases) {
                $code .= '            '.implode(', ', $cases)." => {$result},\n";
            }
            $code .= "        };\n    }\n";
        }

        return $code."}\n";
    }

    /**
     * @param  list<string>  $values
     */
    private static function stringList(array $values): string
    {
        return '['.implode(', ', array_map(static fn (string $v): string => "'{$v}'", $values)).']';
    }

    // -------------------------------------------------------------------- shapes

    /**
     * @param  array<string, mixed>  $op
     */
    private function requestShapes(array $op): void
    {
        if ($op['query'] !== []) {
            $fields = [];
            foreach ($op['query'] as $param) {
                $fields[] = [$param['name'], $param['required'], $this->shapeOf($param['schema'], 1)];
            }
            $this->shapes[self::studly($op['id']).'Query'] = self::arrayShape($fields, 0);
        }

        if ($op['body'] === null || $op['bodyType'] !== 'application/json') {
            if ($op['body'] !== null && ! in_array($op['id'], self::HAND_BUILT_BODIES, true)) {
                throw new RuntimeException("{$op['id']}: a {$op['bodyType']} body needs a hand-built request; add it to HAND_BUILT_BODIES.");
            }

            return;
        }

        if (isset($op['body']['$ref'])) {
            $this->shapeOf($op['body'], 0);

            return;
        }

        $this->shapes[self::studly($op['id']).'Body'] = $this->shapeOf($op['body'], 0);
    }

    /**
     * A PHPStan type for a request value. Named object schemas become aliases of
     * their own, so a shape reads like the spec.
     *
     * @param  array<string, mixed>  $schema
     */
    private function shapeOf(array $schema, int $depth): string
    {
        if (isset($schema['$ref'])) {
            [$name, $target] = $this->resolve($schema['$ref']);

            if ($name !== null && ($this->isObjectModel($target) || ($target['type'] ?? null) === 'array')) {
                if (! isset($this->shapes[$name])) {
                    $this->shapes[$name] = 'array'; // placeholder: breaks cycles
                    $this->shapes[$name] = $this->shapeOf($target, 0);
                }

                return $name;
            }

            return $this->shapeOf($target, $depth);
        }

        foreach (['oneOf', 'anyOf'] as $keyword) {
            if (isset($schema[$keyword])) {
                return implode('|', array_values(array_unique(array_map(fn (array $v): string => $this->shapeOf($v, $depth), $schema[$keyword]))));
            }
        }

        if (isset($schema['allOf'])) {
            return $this->shapeOf($this->merge($schema), $depth);
        }

        if (array_key_exists('const', $schema)) {
            return var_export($schema['const'], true);
        }

        $types = (array) ($schema['type'] ?? (isset($schema['enum']) ? 'string' : (isset($schema['properties']) ? 'object' : [])));
        $parts = [];

        if (isset($schema['enum'])) {
            $values = array_values(array_filter($schema['enum'], static fn (mixed $v): bool => $v !== null));
            $sorted = $values;
            sort($sorted);
            foreach ($this->enums as $name => $enum) {
                $known = $enum['values'];
                sort($known);
                if ($known === $sorted) {
                    $parts[] = $name;
                    break;
                }
            }
            foreach ($values as $value) {
                $parts[] = var_export($value, true);
            }
            if (in_array('null', $types, true) || in_array(null, $schema['enum'], true)) {
                $parts[] = 'null';
            }

            return implode('|', $parts);
        }

        foreach ($types as $type) {
            $parts[] = match ($type) {
                'string' => 'string',
                'integer' => 'int',
                'number' => 'int|float',
                'boolean' => 'bool',
                'null' => 'null',
                'array' => 'list<'.(isset($schema['items']) ? $this->shapeOf($schema['items'], $depth) : 'mixed').'>',
                'object' => match (true) {
                    isset($schema['properties']) => self::arrayShape(array_map(
                        fn (string $name, array $property): array => [$name, in_array($name, $schema['required'] ?? [], true), $this->shapeOf($property, $depth + 1)],
                        array_keys($schema['properties']),
                        array_values($schema['properties']),
                    ), $depth),
                    is_array($schema['additionalProperties'] ?? null) => 'array<string, '.$this->shapeOf($schema['additionalProperties'], $depth).'>',
                    default => 'array<string, mixed>',
                },
                default => throw new RuntimeException("Unsupported request type {$type}."),
            };
        }

        return $parts === [] ? 'mixed' : implode('|', $parts);
    }

    /**
     * @param  list<array{0: string, 1: bool, 2: string}>  $fields
     */
    private static function arrayShape(array $fields, int $depth): string
    {
        $indent = str_repeat('    ', $depth);
        $out = "array{\n";
        foreach ($fields as [$name, $required, $type]) {
            $out .= $indent.'    '.$name.($required ? '' : '?').': '.$type.",\n";
        }

        return $out.$indent.'}';
    }

    private function renderShapes(): string
    {
        ksort($this->shapes);

        $uses = [];
        foreach ($this->shapes as $shape) {
            foreach (array_keys($this->enums) as $enum) {
                if (preg_match('/(?<![\w\\\\\'])'.$enum.'(?![\w\'])/', $shape) === 1) {
                    $uses[] = self::NS.'\\Enums\\'.$enum;
                }
            }
        }
        $uses = array_values(array_unique($uses));
        sort($uses);

        $doc = [
            'PHPStan array shapes for every request body and query string, so a typo in a',
            'field name or a float where an amount string belongs fails static analysis',
            'instead of the API call. Import one with',
            '`@phpstan-import-type SellerCreate from RequestShapes`.',
            '',
            'Generated from the spec by bin/generate.php; do not edit.',
            '',
            'Amounts are strings (`"100.00"`), never floats. Keys not listed here are sent',
            'as-is, so a field the API adds later works before this SDK knows it.',
            '',
        ];

        foreach ($this->shapes as $name => $shape) {
            foreach (explode("\n", '@phpstan-type '.$name.' '.$shape) as $line) {
                $doc[] = $line;
            }
        }

        $code = "<?php\n\ndeclare(strict_types=1);\n\nnamespace ".self::NS.";\n\n";
        foreach ($uses as $use) {
            $code .= "use {$use};\n";
        }
        $code .= ($uses === [] ? '' : "\n").self::docblock($doc, 0);

        return $code."final class RequestShapes\n{\n    private function __construct() {}\n}\n";
    }

    private function renderSpec(): string
    {
        $info = $this->spec['info'];
        $servers = $this->spec['servers'] ?? [];

        $code = "<?php\n\ndeclare(strict_types=1);\n\nnamespace ".self::NS.";\n\n";
        $code .= self::docblock(['The spec these files were generated from.', '', 'Generated by bin/generate.php; do not edit.'], 0);
        $code .= "final class Spec\n{\n";
        $code .= "    /** The API version the models describe, sent as `Cboxtax-Version`. */\n";
        $code .= "    public const string API_VERSION = '".addcslashes((string) $info['version'], "'\\")."';\n\n";
        $code .= "    public const string TITLE = '".addcslashes((string) $info['title'], "'\\")."';\n\n";
        $code .= "    public const string DEFAULT_SERVER = '".addcslashes((string) ($servers[0]['url'] ?? 'https://api.cboxtax.com'), "'\\")."';\n";

        return $code."}\n";
    }

    // -------------------------------------------------------------------- helpers

    /**
     * @param  list<string>  $lines
     */
    private static function docblock(array $lines, int $indent): string
    {
        $pad = str_repeat(' ', $indent);
        $out = $pad."/**\n";
        foreach ($lines as $line) {
            $out .= $pad.' *'.($line === '' ? '' : ' '.str_replace('*/', '*\\/', $line))."\n";
        }

        return $out.$pad." */\n";
    }

    /**
     * @return list<string>
     */
    private static function wrap(string $text): array
    {
        $out = [];
        foreach (preg_split('/\n\s*\n/', trim($text)) ?: [] as $i => $paragraph) {
            if ($i > 0) {
                $out[] = '';
            }
            foreach (explode("\n", wordwrap(self::oneLine($paragraph), 80)) as $line) {
                $out[] = $line;
            }
        }

        return $out;
    }

    private static function oneLine(string $text): string
    {
        return trim((string) preg_replace('/\s+/', ' ', $text));
    }

    public static function studly(string $value): string
    {
        return implode('', array_map(ucfirst(...), preg_split('/[^A-Za-z0-9]+/', $value, -1, PREG_SPLIT_NO_EMPTY) ?: []));
    }

    private static function camel(string $value): string
    {
        return lcfirst(self::studly($value));
    }

    private static function singular(string $value): string
    {
        return match (true) {
            str_ends_with($value, 'ies') => substr($value, 0, -3).'y',
            str_ends_with($value, 'ss') => $value,
            str_ends_with($value, 's') => substr($value, 0, -1),
            default => $value,
        };
    }
}
