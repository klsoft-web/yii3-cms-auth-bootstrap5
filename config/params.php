<?php

declare(strict_types=1);

use Klsoft\Yii3CmsAuthBootstrap5\Presentation\Auth\AuthController;
use Yiisoft\Router\Group;
use Yiisoft\Router\Route;

return [
    'klsoft/yii3-cms' => [
        'auth' => [
            'routes' => [
                Group::create(prefix: '/auth')
                    ->routes(
                        Route::methods(['GET', 'POST'], '/login')
                            ->action([AuthController::class, 'login'])
                            ->name('login'),
                        Route::post('/logout')
                            ->action([AuthController::class, 'logout'])
                            ->name('logout'),
                    ),
            ],

            'layout' => null,
            'redirectQueryParameterName' => 'redirect_uri',
            'minPasswordLength' => 6,
            'messagesPath' => __DIR__ . '/../src/Data/Messages',
        ],
    ],
];
