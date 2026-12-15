<?php
declare(strict_types=1);

namespace Snortlin\JsonCodec\Decoder;

use Snortlin\JsonCodec\Exception\JsonDecodeException;

final class SimdJsonDecoderAdapter implements JsonDecoderAdapterInterface
{
    #[\Override]
    public function decode(string $json, bool $associative = false, int $depth = 512): mixed
    {
        try {
            /** @var \stdClass|array<mixed>|string|float|int|bool|null */
            return \simdjson_decode(json: $json, associative: $associative, depth: $depth);
        } catch (\SimdJsonDecoderException|\ValueError $e) {
            throw new JsonDecodeException(message: 'JSON decode failed', previous: $e);
        }
    }
}
