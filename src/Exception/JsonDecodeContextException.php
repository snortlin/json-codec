<?php
declare(strict_types=1);

namespace Snortlin\JsonCodec\Exception;

final class JsonDecodeContextException extends JsonDecodeException
{
    public static function invalidAssociative(mixed $value): self
    {
        return new self(\sprintf(
            'JSON decode associative option must be bool, %s given.',
            \get_debug_type($value),
        ));
    }

    public static function invalidRecursionDepth(mixed $value): self
    {
        return new self(\sprintf(
            'JSON decode recursion depth must be positive int, %s given.',
            \get_debug_type($value),
        ));
    }
}
