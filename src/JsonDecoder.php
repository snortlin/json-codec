<?php
declare(strict_types=1);

namespace Snortlin\JsonCodec;

use Snortlin\JsonCodec\Decoder\JsonDecoderAdapterFactory;
use Snortlin\JsonCodec\Decoder\JsonDecoderAdapterInterface;
use Snortlin\JsonCodec\Exception\JsonDecodeContextException;
use Snortlin\JsonCodec\Exception\JsonDecodeException;

final class JsonDecoder
{
    public const string ASSOCIATIVE = 'json_decode_associative';
    public const string RECURSION_DEPTH = 'json_decode_recursion_depth';

    private JsonDecoderAdapterInterface $decoder;

    /**
     * @var array{
     *     json_decode_associative: bool,
     *     json_decode_recursion_depth: int
     * }
     */
    private array $defaultContext = [
        self::ASSOCIATIVE => false,
        self::RECURSION_DEPTH => 512,
    ];

    /**
     * @param array{
     *     json_decode_associative?: bool,
     *     json_decode_recursion_depth?: positive-int
     * } $defaultContext
     */
    public function __construct(
        ?JsonDecoderAdapterInterface $decoder = null,
        array                        $defaultContext = [],
    )
    {
        $this->decoder = $decoder ?? JsonDecoderAdapterFactory::create();
        $this->defaultContext = array_merge($this->defaultContext, $defaultContext);
    }

    private static function create(): self
    {
        return new self();
    }

    /**
     * Decodes JSON data.
     *
     * Supported context options:
     *
     * - self::ASSOCIATIVE: bool
     *   If true, JSON objects are decoded as associative arrays.
     *   If false, JSON objects are decoded as stdClass instances.
     * - self::RECURSION_DEPTH: int
     *   Maximum decoding depth. Must be greater than 0.
     *
     * @param array{
     *     json_decode_associative?: mixed,
     *     json_decode_recursion_depth?: mixed
     * } $context
     * @return \stdClass|array<mixed>|string|float|int|bool|null
     * @throws JsonDecodeContextException If the context contains an invalid option type or value.
     * @throws JsonDecodeException If JSON decoding fails.
     */
    public function decode(string $data, array $context = []): mixed
    {
        $associative = $context[self::ASSOCIATIVE] ?? $this->defaultContext[self::ASSOCIATIVE];
        $depth = $context[self::RECURSION_DEPTH] ?? $this->defaultContext[self::RECURSION_DEPTH];

        if (!\is_bool($associative)) {
            throw JsonDecodeContextException::invalidAssociative($associative);
        }

        if (!\is_int($depth) || $depth < 1) {
            throw JsonDecodeContextException::invalidRecursionDepth($depth);
        }

        return $this->decoder->decode(
            json: $data,
            associative: $associative,
            depth: $depth,
        );
    }

    /**
     * Decodes JSON data.
     *
     * JSON objects will be returned as associative arrays
     *
     * @param array{
     *     json_decode_recursion_depth?: positive-int
     * } $context
     * @return array<mixed>|string|float|int|bool|null
     * @throws JsonDecodeContextException If the context contains an invalid option type or value.
     * @throws JsonDecodeException If JSON decoding fails.
     */
    public function decodeArray(string $data, array $context = []): array|string|float|int|bool|null
    {
        $context[self::ASSOCIATIVE] = true;

        /** @var array<mixed>|string|float|int|bool|null */
        return $this->decode($data, $context);
    }

    /**
     * Decodes JSON data.
     *
     * JSON objects will be returned as objects.
     *
     * @param array{
     *     json_decode_recursion_depth?: positive-int
     * } $context
     * @return \stdClass|array<mixed>|string|float|int|bool|null
     * @throws JsonDecodeContextException If the context contains an invalid option type or value.
     * @throws JsonDecodeException If JSON decoding fails.
     */
    public function decodeObject(string $data, array $context = []): \stdClass|array|string|float|int|bool|null
    {
        $context[self::ASSOCIATIVE] = false;

        return $this->decode($data, $context);
    }

    /**
     * Decodes JSON data.
     *
     * JSON objects will be returned as associative arrays
     * @param array{
     *     json_decode_recursion_depth?: positive-int
     * } $context
     * @return array<mixed>|string|float|int|bool|null
     *
     * @throws JsonDecodeContextException If the context contains an invalid option type or value.
     * @throws JsonDecodeException If JSON decoding fails.
     */
    public static function array(string $data, array $context = []): array|string|float|int|bool|null
    {
        return self::create()->decodeArray($data, $context);
    }

    /**
     * Decodes JSON data.
     *
     * JSON objects will be returned as objects.
     *
     * @param array{
     *     json_decode_recursion_depth?: positive-int
     * } $context
     * @return \stdClass|array<mixed>|string|float|int|bool|null
     * @throws JsonDecodeContextException If the context contains an invalid option type or value.
     * @throws JsonDecodeException If JSON decoding fails.
     */
    public static function object(string $data, array $context = []): \stdClass|array|string|float|int|bool|null
    {
        return self::create()->decodeObject($data, $context);
    }
}
