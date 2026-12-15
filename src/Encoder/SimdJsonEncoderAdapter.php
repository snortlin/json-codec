<?php
declare(strict_types=1);

namespace Snortlin\JsonCodec\Encoder;

use Snortlin\JsonCodec\Exception\JsonEncodeException;

final class SimdJsonEncoderAdapter implements JsonEncoderAdapterInterface
{
    private const int SIMD_FLAGS = JSON_PRETTY_PRINT | JSON_INVALID_UTF8_IGNORE | JSON_INVALID_UTF8_SUBSTITUTE;
    private const int IMPLICIT_FLAGS = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR;

    #[\Override]
    public function encode(mixed $value, int $flags = 0, int $depth = 512): string
    {
        // PHP's JSON_UNESCAPED_LINE_TERMINATORS bit means APPEND_NEWLINE in SIMDJSON.
        if (($flags & ~(self::SIMD_FLAGS | self::IMPLICIT_FLAGS)) !== 0) {
            return new NativeJsonEncoderAdapter()->encode(value: $value, flags: $flags, depth: $depth);
        }

        try {
            return \simdjson_encode(value: $value, flags: $flags & self::SIMD_FLAGS, depth: $depth);
        } catch (\SimdJsonEncoderException|\ValueError $e) {
            throw new JsonEncodeException(message: 'JSON encode failed', previous: $e);
        }
    }
}
