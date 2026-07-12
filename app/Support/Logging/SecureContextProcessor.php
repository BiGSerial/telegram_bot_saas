<?php

namespace App\Support\Logging;

use Monolog\LogRecord;
use Throwable;

final class SecureContextProcessor
{
    private const ALLOWED = ['request_id', 'correlation_id', 'operation', 'component', 'duration_ms', 'result', 'error_class'];

    public function __construct(private readonly SensitiveValueSanitizer $sanitizer = new SensitiveValueSanitizer) {}

    public function __invoke(LogRecord $record): LogRecord
    {
        $context = $record->context;
        $exception = $context['exception'] ?? null;

        if ($exception instanceof Throwable) {
            $context['error_class'] = $exception::class;
        }

        return $record->with(
            message: $this->sanitizer->sanitizeText($record->message),
            context: $this->filter($context),
            extra: $this->filter($record->extra),
        );
    }

    /**
     * @param  array<mixed>  $values
     * @return array<string, mixed>
     */
    private function filter(array $values): array
    {
        $safe = [];
        foreach ($values as $key => $value) {
            if (is_string($key) && in_array($key, self::ALLOWED, true)) {
                $safe[$key] = $this->sanitizer->sanitizeValue($value, $key);
            }
        }

        return $safe;
    }
}
