<?php

declare(strict_types=1);

use Klsoft\Yii3CmsAuthBootstrap5\Presentation\Auth\AuthController;
use Yiisoft\Router\Group;
use Yiisoft\Router\Route;

return [
    Group::create(prefix: '/auth')
        ->routes(
            Route::methods(['GET', 'POST'], '/login')
                ->action([AuthController::class, 'login'])
                ->name('login'),
            Route::post('/logout')
                ->action([AuthController::class, 'logout'])
                ->name('logout'),
        ),
];
