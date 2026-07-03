<?php
declare(strict_types=1);

namespace Snortlin\JsonCodec\Encoder;

use Snortlin\JsonCodec\Exception\JsonEncodeException;

interface JsonEncoderAdapterInterface
{
    /**
     * @param positive-int $depth
     * @throws JsonEncodeException
     */
    public function encode(mixed $value, int $flags = 0, int $depth = 512): string;
}
