<?php

declare(strict_types=1);

use Boquizo\GoogleChatChannel\Services\ConfigurationService;
use Boquizo\GoogleChatChannel\Services\CriticalLogLevelValidator;
use Monolog\Level;

it('only allows emergency, critical and error levels', function (Level $level, bool $allowed): void {
    expect((new CriticalLogLevelValidator())->isAllowed($level))->toBe($allowed);
})->with([
    'emergency' => [Level::Emergency, true],
    'critical' => [Level::Critical, true],
    'error' => [Level::Error, true],
    'warning' => [Level::Warning, false],
    'info' => [Level::Info, false],
]);

it('parses the configured level name case-insensitively', function (string $name, Level $expected): void {
    config()->set('logging.channels.google_chat.level', $name);

    expect((new ConfigurationService())->getGoogleChatLevel())->toBe($expected);
})->with([
    ['error', Level::Error],
    ['ERROR', Level::Error],
    ['Critical', Level::Critical],
    ['emergency', Level::Emergency],
]);

it('rejects an unknown level name', function (): void {
    config()->set('logging.channels.google_chat.level', 'nope');

    (new ConfigurationService())->getGoogleChatLevel();
})->throws(InvalidArgumentException::class, 'Invalid Google Chat log level "nope".');
