<?php

namespace Tests\Unit;

use App\Support\Logging\SecureContextProcessor;
use Monolog\Formatter\JsonFormatter;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use Stringable;

final class SecureLoggingTest extends TestCase
{
    /** @return iterable<string, array{string, array<string, mixed>, list<string>}> */
    public static function sensitiveCases(): iterable
    {
        yield 'secret and bearer in message' => [
            'request failed with Bearer SENTINEL_BEARER_SECRET and secret=SENTINEL_MESSAGE_SECRET',
            [],
            ['SENTINEL_BEARER_SECRET', 'SENTINEL_MESSAGE_SECRET'],
        ];
        yield 'capitalization and key variants' => [
            'request failed',
            ['AUTHORIZATION' => 'SENTINEL_AUTH_SECRET', 'Session-ID' => 'SENTINEL_SESSION_SECRET', 'csrfToken' => 'SENTINEL_CSRF_SECRET'],
            ['SENTINEL_AUTH_SECRET', 'SENTINEL_SESSION_SECRET', 'SENTINEL_CSRF_SECRET'],
        ];
        yield 'foundation secret classes' => [
            'request failed',
            [
                'bot_token' => '123456789:SENTINEL_TELEGRAM_TOKEN_1234567890',
                'cookie' => 'SENTINEL_COOKIE_SECRET',
                'password' => 'SENTINEL_PASSWORD_SECRET',
                'webhook_secret' => 'SENTINEL_WEBHOOK_SECRET',
                'ticket_code' => 'SENTINEL_TICKET_SECRET',
            ],
            ['SENTINEL_TELEGRAM_TOKEN_1234567890', 'SENTINEL_COOKIE_SECRET', 'SENTINEL_PASSWORD_SECRET', 'SENTINEL_WEBHOOK_SECRET', 'SENTINEL_TICKET_SECRET'],
        ];
        yield 'secret in allowed field' => [
            'request failed',
            ['error_class' => 'SENTINEL_ALLOWED_FIELD_SECRET', 'operation' => 'token=SENTINEL_OPERATION_TOKEN'],
            ['SENTINEL_ALLOWED_FIELD_SECRET', 'SENTINEL_OPERATION_TOKEN'],
        ];
        yield 'authorization and credentials in url' => [
            'Authorization: Basic SENTINEL_BASIC_CREDENTIAL at https://service-user:SENTINEL_URL_PASSWORD@example.test/resource',
            [],
            ['SENTINEL_BASIC_CREDENTIAL', 'SENTINEL_URL_PASSWORD'],
        ];
        yield 'nested array and object are safe' => [
            'request failed',
            [
                'operation' => ['nested' => ['password' => 'SENTINEL_NESTED_SECRET']],
                'component' => (object) ['secret' => 'SENTINEL_OBJECT_SECRET'],
                'result' => new class implements Stringable
                {
                    public function __toString(): string
                    {
                        return 'Bearer SENTINEL_STRINGABLE_SECRET';
                    }
                },
            ],
            ['SENTINEL_NESTED_SECRET', 'SENTINEL_OBJECT_SECRET', 'SENTINEL_STRINGABLE_SECRET'],
        ];
    }

    /** @return iterable<string, array{string, string}> */
    public static function opaqueStructuralCases(): iterable
    {
        yield 'password whitespace' => ['password REVIEW_7X9Q', 'REVIEW_7X9Q'];
        yield 'password colon' => ['password: VALUE_8Y2W', 'VALUE_8Y2W'];
        yield 'password equals' => ['password=OPAQUE_4K6M', 'OPAQUE_4K6M'];
        yield 'cookie whitespace' => ['cookie VALUE_3J8N', 'VALUE_3J8N'];
        yield 'cookie colon' => ['cookie: OPAQUE_6P2R', 'OPAQUE_6P2R'];
        yield 'cookie equals' => ['cookie=VALUE_9T4H', 'VALUE_9T4H'];
        yield 'authorization basic whitespace' => ['Authorization Basic OPAQUE_2D7L', 'OPAQUE_2D7L'];
        yield 'authorization basic colon' => ['Authorization: Basic VALUE_5F3K', 'VALUE_5F3K'];
        yield 'authorization basic equals' => ['Authorization=Basic REVIEW_8M4Q', 'REVIEW_8M4Q'];
        yield 'authorization bearer whitespace' => ['Authorization Bearer VALUE_7C2V', 'VALUE_7C2V'];
        yield 'authorization bearer colon' => ['Authorization: Bearer OPAQUE_3B9X', 'OPAQUE_3B9X'];
        yield 'capitalization and tabs' => ["PaSsWoRd\t\tVALUE_6N4Z", 'VALUE_6N4Z'];
        yield 'session whitespace' => ['session id VALUE_2Q8P', 'VALUE_2Q8P'];
        yield 'csrf whitespace' => ['csrf VALUE_4W7D', 'VALUE_4W7D'];
        yield 'webhook whitespace' => ['webhook secret VALUE_9R3J', 'VALUE_9R3J'];
        yield 'ticket whitespace' => ['ticket code VALUE_5L8S', 'VALUE_5L8S'];
    }

    #[DataProvider('sensitiveCases')]
    public function test_sensitive_values_never_reach_serialized_json(string $message, array $context, array $sentinels): void
    {
        $json = $this->emit($message, $context);

        foreach ($sentinels as $sentinel) {
            self::assertStringNotContainsString($sentinel, $json);
        }
    }

    #[DataProvider('opaqueStructuralCases')]
    public function test_structural_detection_does_not_depend_on_sensitive_words_in_value(string $message, string $opaqueValue): void
    {
        self::assertStringNotContainsString($opaqueValue, $this->emit($message, []));
    }

    public function test_exception_and_previous_exception_emit_only_technical_class(): void
    {
        $previous = new RuntimeException('Bearer SENTINEL_PREVIOUS_SECRET');
        $exception = new RuntimeException('password=SENTINEL_EXCEPTION_SECRET', 0, $previous);

        $json = $this->emit('operation failed', ['exception' => $exception]);

        self::assertStringContainsString(RuntimeException::class, $json);
        self::assertStringNotContainsString('SENTINEL_EXCEPTION_SECRET', $json);
        self::assertStringNotContainsString('SENTINEL_PREVIOUS_SECRET', $json);
        self::assertStringNotContainsString('trace', $json);
    }

    public function test_safe_operational_context_remains_useful(): void
    {
        $json = $this->emit('health check completed', [
            'request_id' => 'req-123',
            'correlation_id' => 'corr-456',
            'operation' => 'health-check',
            'component' => 'http',
            'duration_ms' => 12,
            'result' => 'success',
            'unexpected' => 'discard-me',
        ]);

        self::assertStringContainsString('health check completed', $json);
        self::assertStringContainsString('req-123', $json);
        self::assertStringContainsString('corr-456', $json);
        self::assertStringContainsString('health-check', $json);
        self::assertStringContainsString('success', $json);
        self::assertStringNotContainsString('discard-me', $json);
    }

    /** @return iterable<string, array{string}> */
    public static function ordinaryOperationalMessages(): iterable
    {
        yield ['password policy updated'];
        yield ['cookie parser initialized'];
        yield ['basic health check completed'];
    }

    #[DataProvider('ordinaryOperationalMessages')]
    public function test_ordinary_operational_messages_are_preserved(string $message): void
    {
        self::assertStringContainsString($message, $this->emit($message, []));
    }

    /** @param array<string, mixed> $context */
    private function emit(string $message, array $context): string
    {
        $stream = fopen('php://temp', 'w+');
        self::assertIsResource($stream);
        $handler = new StreamHandler($stream);
        $handler->setFormatter(new JsonFormatter);
        $handler->pushProcessor(new SecureContextProcessor);
        (new Logger('sentinel', [$handler]))->error($message, $context);
        rewind($stream);
        $json = stream_get_contents($stream);
        self::assertIsString($json);

        return $json;
    }
}
