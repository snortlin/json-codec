<?php
declare(strict_types=1);

use Snortlin\JsonCodec\Decoder\JsonDecoderAdapterFactory;
use Snortlin\JsonCodec\Decoder\NativeJsonDecoderAdapter;
use Snortlin\JsonCodec\Decoder\SimdJsonDecoderAdapter;
use Snortlin\JsonCodec\Encoder\JsonEncoderAdapterFactory;
use Snortlin\JsonCodec\Encoder\NativeJsonEncoderAdapter;
use Snortlin\JsonCodec\Encoder\SimdJsonEncoderAdapter;
use Snortlin\JsonCodec\Exception\JsonDecodeContextException;
use Snortlin\JsonCodec\Exception\JsonDecodeException;
use Snortlin\JsonCodec\Exception\JsonEncodeContextException;
use Snortlin\JsonCodec\Exception\JsonEncodeException;
use Snortlin\JsonCodec\JsonDecoder;
use Snortlin\JsonCodec\JsonEncoder;

if (!class_exists(\Snortlin\JsonCodec\JsonEncoder::class)) {
    require_once dirname(__DIR__) . '/vendor/autoload.php';
}

function check(bool $ok, string $message): void
{
    if (!$ok) {
        throw new RuntimeException($message);
    }
}

/** @param class-string<Throwable> $expected */
function expectException(string $expected, Closure $operation): void
{
    try {
        $operation();
    } catch (Throwable $e) {
        if (!$e instanceof $expected) {
            throw $e;
        }
        return;
    }
    throw new RuntimeException("Expected $expected");
}

$mode = $argv[1] ?? 'auto';
check(in_array($mode, ['native', 'simd', 'auto'], true), 'Expected native, simd or auto');
$encoder = JsonEncoderAdapterFactory::create();
$decoder = JsonDecoderAdapterFactory::create();
printf("%s / %s\n", $encoder::class, $decoder::class);

if ($mode === 'native' || extension_loaded('simdjson_plus') || !extension_loaded('simdjson')) {
    check($encoder instanceof NativeJsonEncoderAdapter, 'Expected native encoder');
    check($decoder instanceof NativeJsonDecoderAdapter, 'Expected native decoder');
}
if ($mode === 'simd') {
    check($encoder instanceof SimdJsonEncoderAdapter, 'Expected SIMD encoder');
    check($decoder instanceof SimdJsonDecoderAdapter, 'Expected SIMD decoder');
}

$data = ['text' => 'Příliš žluťoučký kůň / 🐘', 'values' => [PHP_INT_MAX, 12.25, true, false, null, []]];
$json = JsonEncoder::json($data);

check(JsonDecoder::array($json) === $data, 'Round trip');

$decoded = JsonDecoder::object($json);
check($decoded instanceof stdClass && (array)$decoded === $data, 'Object decoding');
check(JsonDecoder::object('{}') instanceof stdClass, 'Empty object');
check(JsonDecoder::object('[]') === [], 'Empty list');
check(JsonDecoder::array('null') === null, 'JSON null');
check(JsonDecoder::array('false') === false, 'JSON false');

$pretty = JsonEncoder::json($data, [JsonEncoder::OPTIONS => JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR]);
check(str_contains($pretty, "\n") && JsonDecoder::array($pretty) === $data, 'Pretty print');
foreach ([JSON_INVALID_UTF8_IGNORE => 'ab', JSON_INVALID_UTF8_SUBSTITUTE => "a\u{FFFD}b"] as $flags => $expected) {
    $encoded = JsonEncoder::json("a\xffb", [JsonEncoder::OPTIONS => $flags]);
    check(JsonDecoder::array($encoded) === $expected, 'Invalid UTF-8 handling');
}

// Exercise the fallback directly even on machines without the optional extension.
$simd = new SimdJsonEncoderAdapter();
$native = new NativeJsonEncoderAdapter();
foreach ([
             [1.0, JSON_PRESERVE_ZERO_FRACTION],
             [[], JSON_FORCE_OBJECT],
             ['<tag>', JSON_HEX_TAG | JSON_UNESCAPED_UNICODE],
             ["a\u{2028}b", JSON_UNESCAPED_LINE_TERMINATORS | JSON_UNESCAPED_UNICODE],
             [['42'], JSON_NUMERIC_CHECK | JSON_PRETTY_PRINT],
         ] as [$value, $flags]) {
    $expected = $native->encode($value, $flags);
    check($simd->encode($value, $flags) === $expected, "Fallback flags $flags");
    check(JsonEncoder::json($value, [JsonEncoder::OPTIONS => $flags]) === $expected, "Public flags $flags");
}

expectException(JsonEncodeException::class, fn() => $simd->encode([[1]], JSON_FORCE_OBJECT, 1));
expectException(JsonDecodeException::class, fn() => JsonDecoder::array('{bad'));
expectException(JsonEncodeException::class, fn() => JsonEncoder::json("\xff"));
expectException(JsonEncodeContextException::class, fn() => (new JsonEncoder())->encode([], [JsonEncoder::RECURSION_DEPTH => 0]));
expectException(JsonDecodeContextException::class, fn() => (new JsonDecoder())->decode('{}', [JsonDecoder::ASSOCIATIVE => 1]));

$custom = new JsonEncoder(encoder: $native, defaultContext: [JsonEncoder::OPTIONS => JSON_FORCE_OBJECT]);
check($custom->encode([]) === '{}', 'Injected encoder defaults');
check($custom->encode([], [JsonEncoder::OPTIONS => 0]) === '[]', 'Per-call override');
echo "OK\n";
