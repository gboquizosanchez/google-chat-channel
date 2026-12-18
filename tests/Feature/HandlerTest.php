<?php

declare(strict_types=1);

use Boquizo\GoogleChatChannel\GoogleChatDriver;
use Boquizo\GoogleChatChannel\GoogleChatHandler;
use Boquizo\GoogleChatChannel\Jobs\SendGoogleChatNotification;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;

const WEBHOOK = 'https://chat.googleapis.com/v1/spaces/X/messages?key=k';

it('registers the channel configuration', function (): void {
    expect(config('logging.channels.google_chat.driver'))->toBe('custom')
        ->and(config('logging.channels.google_chat.via'))->toBe(GoogleChatDriver::class);
});

it('posts critical logs to the webhook', function (): void {
    Http::fake();
    config()->set('logging.channels.google_chat.url', WEBHOOK);

    $logger = resolve(GoogleChatDriver::class)();
    $logger->critical('Disk full');

    Http::assertSent(static fn(Request $request): bool => $request->url() === WEBHOOK
        && $request['cards'][0]['sections'][0]['widgets'][0]['textParagraph']['text'] === 'Disk full');
});

it('does not post logs below the allowed levels', function (): void {
    Http::fake();

    $logger = new Monolog\Logger('t', [new GoogleChatHandler(WEBHOOK, Monolog\Level::Debug)]);
    $logger->warning('Just a warning');

    Http::assertNothingSent();
});

it('dispatches a job instead of posting when queued', function (): void {
    Http::fake();
    Queue::fake();
    config()->set('logging.channels.google_chat.queued', true);

    (new GoogleChatHandler(WEBHOOK))->handle(
        new Monolog\LogRecord(
            new DateTimeImmutable(),
            't',
            Monolog\Level::Error,
            'Queued',
        ),
    );

    Queue::assertPushed(SendGoogleChatNotification::class);
    Http::assertNothingSent();
});

it('sends the payload when the queued job runs', function (): void {
    Http::fake();

    (new SendGoogleChatNotification(WEBHOOK, ['text' => 'hi']))->handle();

    Http::assertSent(static fn(Request $request): bool => $request['text'] === 'hi');
});

it('falls back to the emergency log when the webhook fails', function (): void {
    $path = sys_get_temp_dir() . '/google-chat-emergency-' . uniqid() . '.log';
    config()->set('logging.channels.emergency', [
        'driver' => 'single',
        'path' => $path,
    ]);
    Http::fake([WEBHOOK => Http::response('no', 500)]);

    (new GoogleChatHandler(WEBHOOK))->handle(
        new Monolog\LogRecord(
            new DateTimeImmutable(),
            't',
            Monolog\Level::Error,
            'Oops',
        ),
    );

    expect(file_get_contents($path))->toContain('Google Chat notification failed');

    unlink($path);
});
