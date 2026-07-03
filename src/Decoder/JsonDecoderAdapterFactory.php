<?php
declare(strict_types=1);

namespace Snortlin\JsonCodec\Decoder;

final class JsonDecoderAdapterFactory
{
    public static function create(): JsonDecoderAdapterInterface
    {
        if (\function_exists('simdjson_decode')) {
            return new SimdJsonDecoderAdapter();
        }

        return new NativeJsonDecoderAdapter();
    }
}
