<div align="center">

<img src="https://raw.githubusercontent.com/twitter/twemoji/master/assets/svg/1f4ac.svg" width="100" alt="Google Chat Channel">

# `gboquizosanchez/google-chat-channel`

**Laravel logging channel for Google Chat**

[![Latest Stable Version](https://img.shields.io/packagist/v/gboquizosanchez/google-chat-channel.svg)](https://packagist.org/packages/gboquizosanchez/google-chat-channel)
[![Total Downloads](https://img.shields.io/packagist/dt/gboquizosanchez/google-chat-channel.svg)](https://packagist.org/packages/gboquizosanchez/google-chat-channel)
[![PHP](https://img.shields.io/badge/PHP-%5E8.2-777BB4?logo=php&logoColor=white)](https://packagist.org/packages/gboquizosanchez/google-chat-channel)
[![Laravel](https://img.shields.io/badge/Laravel-12%20%7C%2013-FF2D20?logo=laravel&logoColor=white)](https://packagist.org/packages/gboquizosanchez/google-chat-channel)
[![License: MIT](https://img.shields.io/badge/License-MIT-22C55E.svg)](LICENSE.md)
[![Tests](https://img.shields.io/badge/Tests-Pest%20v4-9C27B0)](https://pestphp.com/)

---

*Get instant alerts in Google Chat when your Laravel app logs an error. No setup beyond a webhook URL.*

</div>

---

## Overview

A lightweight Laravel logging channel that sends log entries directly to a Google Chat space via webhooks. Messages are formatted as rich cards with an emoji per log level, so your team can triage errors at a glance without leaving Chat.

---

## Version compatibility

| Package | Laravel     | PHP       |
|---------|-------------|-----------|
| 1.x     | 11.x – 12.x | 8.3 – 8.4 |
| 2.x     | 12.x – 13.x | 8.2 – 8.5 |

> Laravel 13 requires PHP 8.3 or higher, so PHP 8.2 works with Laravel 12 only.

> [!IMPORTANT]
> Version 1.x **won't receive** any further updates.

---

## ✨ Features

- 🚀 **Real-time delivery**: log entries are sent to your Google Chat space as they happen
- 📱 **Rich cards**: header with level emoji, app name, environment and timestamp
- ⚙️ **Env-based config**: no file to publish, just `.env` variables
- 🔧 **Context & exceptions**: optionally include extra context and exception details
- 🛟 **Safe failures**: if the webhook fails, the error goes to the `emergency` log channel instead of breaking your request
- 🔁 **Queue support**: optionally dispatch the notification as a queued job
- 🔗 **Log viewer link**: adds a **See Log File** button when [filament-log-viewer](https://github.com/gboquizosanchez/filament-log-viewer) is installed

---

## 📦 Installation

```bash
composer require gboquizosanchez/google-chat-channel
```

The `google_chat` channel is registered automatically.

---

## ⚙️ Configuration

Set your webhook URL in `.env`:

```env
GOOGLE_CHAT_WEBHOOK_URL=https://chat.googleapis.com/v1/spaces/XXX/messages?key=YYY&token=ZZZ
```

> To get a webhook URL, open a Google Chat space → **Manage webhooks** → **Add webhook**.

Then add the channel to your stack in `config/logging.php`:

```php
'stack' => [
    'driver'   => 'stack',
    'channels' => ['single', 'google_chat'],
],
```

### Available environment variables

| Variable | Default | Description |
|---|---|---|
| `GOOGLE_CHAT_WEBHOOK_URL` | — | **Required.** Google Chat incoming webhook URL |
| `GOOGLE_CHAT_LOG_LEVEL` | `error` | Minimum level to forward: `error`, `critical` or `emergency` |
| `GOOGLE_CHAT_IGNORE_CONTEXTS` | `true` | Exclude context data from the message |
| `GOOGLE_CHAT_IGNORE_EXCEPTIONS` | `true` | Exclude exception details from the message |
| `GOOGLE_CHAT_QUEUED` | `false` | Dispatch a queued job instead of sending synchronously |

> Only `error`, `critical` and `emergency` entries are ever sent. A lower level in `GOOGLE_CHAT_LOG_LEVEL` has no extra effect, and an unknown level name throws an `InvalidArgumentException`.

---

## 🚀 Usage

Once configured, use Laravel's standard logging. No changes needed in your code:

```php
// Sent to Google Chat
Log::error('Payment failed', ['order_id' => 1234]);
Log::critical('Database connection lost');

// Never sent: below the allowed levels
Log::warning('Disk usage at 80%');
Log::info('User logged in');
```

Each message arrives in Chat as a card showing the level, message, and optionally context or exception details.

---

## 🧪 Testing

```bash
composer fix        # fix code style
composer static     # PHPStan analysis
composer test       # run the Pest suite
```

---

## Contributing

Contributions are welcome!

- 🐛 **Report bugs** via [GitHub Issues](https://github.com/gboquizosanchez/google-chat-channel/issues/new)
- 💡 **Suggest features** or improvements
- 🔧 **Submit pull requests** with fixes or enhancements

---

## Credits

- **Author**: [Germán Boquizo Sánchez](mailto:germanboquizosanchez@gmail.com)
- **Contributors**: [View all contributors](../../contributors)

---

## 📄 License

This package is open-source software licensed under the [MIT License](LICENSE.md).
