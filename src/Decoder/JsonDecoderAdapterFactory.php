<?php
declare(strict_types=1);

namespace Snortlin\JsonCodec\Decoder;

final class JsonDecoderAdapterFactory
{
    public static function create(): JsonDecoderAdapterInterface
    {
        if (
            \extension_loaded('simdjson')
            && !\extension_loaded('simdjson_plus')
            && \function_exists('simdjson_decode')
            && \class_exists(\SimdJsonDecoderException::class, false)
        ) {
            return new SimdJsonDecoderAdapter();
        }

        return new NativeJsonDecoderAdapter();
    }
}
