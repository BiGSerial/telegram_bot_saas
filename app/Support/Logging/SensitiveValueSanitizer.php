<?php

namespace App\Support\Logging;

use Stringable;
use Throwable;

final class SensitiveValueSanitizer
{
    public const REDACTED = '[REDACTED]';

    public const COMPLEX_VALUE = '[COMPLEX_VALUE]';

    private const MAX_DEPTH = 5;

    /** @var list<string> */
    private const SENSITIVE_KEY_FRAGMENTS = [
        'authorization', 'bearer', 'bot_token', 'bottoken', 'cookie', 'csrf',
        'password', 'passwd', 'session', 'secret', 'ticket', 'token', 'webhook',
    ];

    /** @var list<string> */
    private const AUTHORIZATION_PATTERNS = [
        '/\bauthorization(?:[\t ]*[:=])?[\t ]+(?:Bearer|Basic)[\t ]+[^\s,;]+/i',
        '/\bBearer[\t ]+(?=[^\s,;]{6,})(?=[^\s,;]*(?:\d|[_\.\/+@-]))[^\s,;]+/i',
        '/\bBasic[\t ]+(?=[^\s,;]{6,})(?=[^\s,;]*(?:\d|[_\.\/+@-]))[^\s,;]+/i',
    ];

    /** @var list<string> */
    private const SENSITIVE_LABEL_PATTERNS = [
        '/\b(?:bot(?:[\t _-]?token)|cookie|csrf(?:[\t _-]?token)?|password|passwd|session(?:[\t _-]?id)?|secret|ticket(?:[\t _-]?(?:code|token))?|token|webhook(?:[\t _-]?secret))[\t ]*[:=][\t ]*[^\s,;]+/i',
        '/\b(?:bot(?:[\t _-]?token)|cookie|csrf(?:[\t _-]?token)?|password|passwd|session(?:[\t _-]?id)?|secret|ticket(?:[\t _-]?(?:code|token))?|token|webhook(?:[\t _-]?secret))[\t ]+(?=[^\s,;]{6,})(?=[^\s,;]*(?:\d|[_\.\/+@-]))[^\s,;]+/i',
    ];

    /** @var list<string> */
    private const GENERIC_FALLBACK_PATTERNS = [
        '/\b\d{6,}:[A-Za-z0-9_-]{20,}\b/',
        '~(https?://[^\s:/@]+:)[^\s/@]+@~i',
        '/\b[A-Za-z0-9_.:-]*(?:SENTINEL|SECRET)[A-Za-z0-9_.:-]*\b/i',
    ];

    public function sanitizeText(string $value): string
    {
        $patterns = [
            ...self::AUTHORIZATION_PATTERNS,
            ...self::SENSITIVE_LABEL_PATTERNS,
            ...self::GENERIC_FALLBACK_PATTERNS,
        ];

        return preg_replace($patterns, self::REDACTED, $value) ?? self::REDACTED;
    }

    public function sanitizeValue(mixed $value, ?string $key = null, int $depth = 0): mixed
    {
        if ($key !== null && $this->isSensitiveKey($key)) {
            return self::REDACTED;
        }

        if ($depth >= self::MAX_DEPTH) {
            return self::COMPLEX_VALUE;
        }

        if (is_string($value)) {
            return $this->sanitizeText($value);
        }

        if (is_scalar($value) || $value === null) {
            return $value;
        }

        if (is_array($value)) {
            $safe = [];
            foreach ($value as $nestedKey => $nestedValue) {
                $safe[$nestedKey] = $this->sanitizeValue(
                    $nestedValue,
                    is_string($nestedKey) ? $nestedKey : null,
                    $depth + 1,
                );
            }

            return $safe;
        }

        if ($value instanceof Throwable) {
            return ['error_class' => $value::class];
        }

        if ($value instanceof Stringable) {
            try {
                return $this->sanitizeText((string) $value);
            } catch (Throwable) {
                return self::COMPLEX_VALUE;
            }
        }

        return '[object: '.$value::class.']';
    }

    private function isSensitiveKey(string $key): bool
    {
        $normalized = strtolower(str_replace(['-', '.', ' '], '_', $key));

        foreach (self::SENSITIVE_KEY_FRAGMENTS as $fragment) {
            if (str_contains($normalized, $fragment)) {
                return true;
            }
        }

        return false;
    }
}
