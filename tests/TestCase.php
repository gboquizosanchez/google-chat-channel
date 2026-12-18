<?php

declare(strict_types=1);

namespace Boquizo\GoogleChatChannel\Tests;

use Boquizo\GoogleChatChannel\GoogleChatChannelServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use Override;

abstract class TestCase extends Orchestra
{
    /**
     * @param  \Illuminate\Foundation\Application  $app
     * @return list<class-string>
     */
    #[Override]
    protected function getPackageProviders($app): array
    {
        return [
            GoogleChatChannelServiceProvider::class,
        ];
    }
}
