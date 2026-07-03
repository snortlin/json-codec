<?php
declare(strict_types=1);

namespace Snortlin\JsonCodec\Encoder;

use Snortlin\JsonCodec\Exception\JsonEncodeException;

final class NativeJsonEncoderAdapter implements JsonEncoderAdapterInterface
{
    #[\Override]
    public function encode(mixed $value, int $flags = 0, int $depth = 512): string
    {
        try {
            return \json_encode(value: $value, flags: $flags | JSON_THROW_ON_ERROR, depth: $depth);
        } catch (\JsonException $e) {
            throw new JsonEncodeException(message: 'JSON encode failed', previous: $e);
        }
    }
}
