<?php
declare(strict_types=1);

namespace Snortlin\JsonCodec\Exception;

final class JsonEncodeContextException extends JsonEncodeException
{
    public static function invalidOptions(mixed $value): self
    {
        return new self(\sprintf(
            'JSON encode options must be int, %s given.',
            \get_debug_type($value),
        ));
    }

    public static function invalidRecursionDepth(mixed $value): self
    {
        return new self(\sprintf(
            'JSON encode recursion depth must be positive int, %s given.',
            \get_debug_type($value),
        ));
    }
}
