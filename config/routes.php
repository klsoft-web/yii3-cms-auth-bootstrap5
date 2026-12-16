<?php

declare(strict_types=1);

use Klsoft\Yii3CmsAuthBootstrap5\Presentation\Auth\AuthController;
use Yiisoft\Csrf\CsrfTokenMiddleware;
use Yiisoft\ErrorHandler\Middleware\ErrorCatcher;
use Yiisoft\Router\Group;
use Yiisoft\Router\Route;
use Yiisoft\Session\SessionMiddleware;
use Yiisoft\Yii\Auth\Session\Login\Cookie\CookieLoginMiddleware;

return [
    Group::create(prefix: '/auth')
        ->prependMiddleware(
            ErrorCatcher::class,
            SessionMiddleware::class,
            CookieLoginMiddleware::class,
            CsrfTokenMiddleware::class
        )
        ->routes(
            Route::methods(['GET', 'POST'], '/login')
                ->action([AuthController::class, 'login'])
                ->name('login'),
            Route::post('/logout')
                ->action([AuthController::class, 'logout'])
                ->name('logout'),
        ),
];
