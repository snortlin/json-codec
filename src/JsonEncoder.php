<?php
declare(strict_types=1);

namespace Snortlin\JsonCodec;

use Snortlin\JsonCodec\Encoder\JsonEncoderAdapterFactory;
use Snortlin\JsonCodec\Encoder\JsonEncoderAdapterInterface;
use Snortlin\JsonCodec\Exception\JsonEncodeContextException;
use Snortlin\JsonCodec\Exception\JsonEncodeException;

final class JsonEncoder
{
    public const string RECURSION_DEPTH = 'json_encode_recursion_depth';
    public const string OPTIONS = 'json_encode_options';

    private JsonEncoderAdapterInterface $encoder;

    /**
     * @var array{
     *     json_encode_recursion_depth: int,
     *     json_encode_options: int
     * }
     */
    private array $defaultContext = [
        self::RECURSION_DEPTH => 512,
        self::OPTIONS => 0,
    ];

    /**
     * @param array{
     *     json_encode_recursion_depth?: int,
     *     json_encode_options?: int
     * } $defaultContext
     */
    public function __construct(
        ?JsonEncoderAdapterInterface $encoder = null,
        array                        $defaultContext = [],
    )
    {
        $this->encoder = $encoder ?? JsonEncoderAdapterFactory::create();
        $this->defaultContext = array_merge($this->defaultContext, $defaultContext);
    }

    private static function create(): self
    {
        return new self();
    }

    /**
     * Encodes data to JSON string.
     *
     * Supported context options:
     *
     * - self::OPTIONS: int
     *   JSON encoding flags.
     *
     * - self::RECURSION_DEPTH: int
     *   Maximum encoding depth.
     *
     * @param array{
     *     json_encode_recursion_depth?: mixed,
     *     json_encode_options?: mixed
     * } $context
     * @throws JsonEncodeContextException If the context contains an invalid option type or value.
     * @throws JsonEncodeException If JSON encoding fails.
     */
    public function encode(mixed $data, array $context = []): string
    {
        $flags = $context[self::OPTIONS] ?? $this->defaultContext[self::OPTIONS];
        $depth = $context[self::RECURSION_DEPTH] ?? $this->defaultContext[self::RECURSION_DEPTH];

        if (!\is_int($flags)) {
            throw JsonEncodeContextException::invalidOptions($flags);
        }

        if (!\is_int($depth) || $depth < 1) {
            throw JsonEncodeContextException::invalidRecursionDepth($depth);
        }

        return $this->encoder->encode(
            value: $data,
            flags: $flags,
            depth: $depth,
        );
    }

    /**
     * Shortcut for encoding data to JSON string using the default encoder.
     *
     * @param array{
     *     json_encode_recursion_depth?: positive-int,
     *     json_encode_options?: int
     * } $context
     * @throws JsonEncodeContextException If the context contains an invalid option type or value.
     * @throws JsonEncodeException If JSON encoding fails.
     */
    public static function json(mixed $data, array $context = []): string
    {
        return self::create()->encode($data, $context);
    }
}
