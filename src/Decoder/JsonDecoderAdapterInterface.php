<?php
declare(strict_types=1);

namespace Snortlin\JsonCodec\Decoder;

use Snortlin\JsonCodec\Exception\JsonDecodeException;

interface JsonDecoderAdapterInterface
{
    /**
     * @param positive-int $depth
     * @return \stdClass|array<mixed>|string|float|int|bool|null
     * @throws JsonDecodeException
     */
    public function decode(string $json, bool $associative = false, int $depth = 512): mixed;
}
