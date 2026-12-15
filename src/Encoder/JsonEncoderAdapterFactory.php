<?php
declare(strict_types=1);

namespace Snortlin\JsonCodec\Encoder;

final class JsonEncoderAdapterFactory
{
    public static function create(): JsonEncoderAdapterInterface
    {
        if (
            \extension_loaded('simdjson')
            && !\extension_loaded('simdjson_plus')
            && \function_exists('simdjson_encode')
            && \class_exists(\SimdJsonEncoderException::class, false)
        ) {
            return new SimdJsonEncoderAdapter();
        }

        return new NativeJsonEncoderAdapter();
    }
}
