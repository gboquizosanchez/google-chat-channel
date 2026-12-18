<?php

declare(strict_types=1);

use Boquizo\GoogleChatChannel\Services\ContextFormatterService;
use Boquizo\GoogleChatChannel\Services\ExceptionFormatterService;
use Boquizo\GoogleChatChannel\Services\GoogleChatMessageFormatter;
use Monolog\Level;
use Monolog\LogRecord;

function record(Level $level, string $message, array $context = []): LogRecord
{
    return new LogRecord(
        new DateTimeImmutable('2026-01-02 03:04:05'),
        'test',
        $level,
        $message,
        $context,
    );
}

it('builds a card with the level emoji, app name and environment', function (): void {
    config()->set('app.name', 'Demo');
    config()->set('app.env', 'staging');

    $card = resolve(GoogleChatMessageFormatter::class)
        ->format(record(Level::Critical, 'Boom'))['cards'][0];

    expect($card['header']['title'])->toBe('💔 [CRITICAL] Demo')
        ->and($card['header']['subtitle'])->toBe('staging - 2026-01-02 03:04:05')
        ->and($card['sections'][0]['widgets'][0]['textParagraph']['text'])->toBe('Boom');
});

it('skips the exception section when exceptions are ignored', function (): void {
    config()->set('logging.channels.google_chat.ignore_exceptions', true);

    $section = resolve(ExceptionFormatterService::class)
        ->createSection(['exception' => new RuntimeException('x')]);

    expect($section)->toBeNull();
});

it('formats the exception when exceptions are not ignored', function (): void {
    config()->set('logging.channels.google_chat.ignore_exceptions', false);

    $section = resolve(ExceptionFormatterService::class)
        ->createSection(['exception' => new RuntimeException('x')]);

    expect($section['widgets'][0]['textParagraph']['text'])
        ->toContain('Exception Details')
        ->toContain('FormatterTest.php');
});

it('ignores an exception key that is not a throwable', function (): void {
    config()->set('logging.channels.google_chat.ignore_exceptions', false);

    $section = resolve(ExceptionFormatterService::class)
        ->createSection(['exception' => 'not an exception']);

    expect($section)->toBeNull();
});

it('encodes the context without the exception', function (): void {
    config()->set('logging.channels.google_chat.ignore_contexts', false);

    $section = resolve(ContextFormatterService::class)->createSection([
        'user' => 42,
        'exception' => new RuntimeException('x'),
    ]);

    $text = $section['widgets'][0]['textParagraph']['text'];

    expect($text)->toContain('"user": 42')->not->toContain('exception');
});

it('skips the context section when it is ignored or empty', function (): void {
    $service = resolve(ContextFormatterService::class);

    config()->set('logging.channels.google_chat.ignore_contexts', true);
    expect($service->createSection(['user' => 42]))->toBeNull();

    config()->set('logging.channels.google_chat.ignore_contexts', false);
    expect($service->createSection(['exception' => new RuntimeException('x')]))->toBeNull();
});
