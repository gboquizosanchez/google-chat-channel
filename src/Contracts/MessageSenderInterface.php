<?php

declare(strict_types=1);

namespace Boquizo\GoogleChatChannel\Contracts;

interface MessageSenderInterface
{
    /** @param array<string, mixed> $message */
    public function send(array $message): void;
}
