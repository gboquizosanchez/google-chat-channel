<?php

declare(strict_types=1);

namespace Boquizo\GoogleChatChannel\Services;

use Throwable;

final readonly class ExceptionFormatterService
{
    public function __construct(
        private ConfigurationService $config
    ) {}

    /**
     * @param array<string, mixed> $context
     * @return array<string, mixed>|null
     */
    public function createSection(array $context): ?array
    {
        $exception = $context['exception'] ?? null;

        if (! $exception instanceof Throwable || $this->config->shouldIgnoreExceptions()) {
            return null;
        }

        $exceptionDetails = $this->formatException($exception);

        return [
            'widgets' => [
                [
                    'textParagraph' => [
                        'text' => "<b>Exception Details:</b><br>{$exceptionDetails}",
                    ],
                ],
            ],
        ];
    }

    private function formatException(Throwable $exception): string
    {
        return sprintf(
            "<b>File:</b> %s:%d\n<b>Trace:</b> %s",
            $exception->getFile(),
            $exception->getLine(),
            $exception->getTraceAsString(),
        );
    }
}
