<?php

use Flarum\Extend;
use Flarum\Flags\Event\Created;
use Flarum\User\Event\Activated;
use Flarum\User\Event\Registered;
use Stezkoy\FlarumTelegramAudit\Api\TestMessageController;
use Stezkoy\FlarumTelegramAudit\Listeners\DiscussionFlagged;
use Stezkoy\FlarumTelegramAudit\Listeners\EmailConfirmed;
use Stezkoy\FlarumTelegramAudit\Listeners\UserRegistered;
use Stezkoy\FlarumTelegramAudit\TelegramServiceProvider;

return [
    new Extend\ServiceProvider(TelegramServiceProvider::class),

    (new Extend\Event())
        ->listen(Registered::class, UserRegistered::class)
        ->listen(Activated::class, EmailConfirmed::class)
        ->listen(Created::class, DiscussionFlagged::class),

    (new Extend\Routes('api'))
        ->post('/telegram-audit/test', 'stezkoy-telegram-audit.test', TestMessageController::class),

    (new Extend\Frontend('admin'))
        ->js(__DIR__ . '/js/dist/admin.js')
        ->css(__DIR__ . '/less/admin.less'),

    (new Extend\Settings())
        ->default('stezkoy-telegram-audit.notify_on_register', '1')
        ->default('stezkoy-telegram-audit.notify_on_email_confirmed', '1')
        ->default('stezkoy-telegram-audit.notify_on_flag', '1'),

    new Extend\Locales(__DIR__ . '/locale'),
];
