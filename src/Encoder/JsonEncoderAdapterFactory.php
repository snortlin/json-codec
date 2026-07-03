<?php
declare(strict_types=1);

namespace Snortlin\JsonCodec\Encoder;

final class JsonEncoderAdapterFactory
{
    public static function create(): JsonEncoderAdapterInterface
    {
        if (\function_exists('simdjson_encode')) {
            return new SimdJsonEncoderAdapter();
        }

        return new NativeJsonEncoderAdapter();
    }
}
