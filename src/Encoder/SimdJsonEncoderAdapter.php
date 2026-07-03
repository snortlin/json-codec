<?php
declare(strict_types=1);

namespace Snortlin\JsonCodec\Encoder;

use Snortlin\JsonCodec\Exception\JsonEncodeException;

final class SimdJsonEncoderAdapter implements JsonEncoderAdapterInterface
{
    #[\Override]
    public function encode(mixed $value, int $flags = 0, int $depth = 512): string
    {
        try {
            return \simdjson_encode(value: $value, flags: $flags, depth: $depth);
        } catch (\SimdJsonEncoderException|\ValueError $e) {
            throw new JsonEncodeException(message: 'JSON encode failed', previous: $e);
        }
    }
}
