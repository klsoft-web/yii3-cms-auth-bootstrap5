<?php

declare(strict_types=1);

return [
    'klsoft/yii3-cms' => [
        'auth' => [
            'layout' => null,
            'redirectQueryParameterName' => 'redirect_uri',
            'minPasswordLength' => 6,
            'messagesPath' => __DIR__ . '/../src/Data/Messages',
        ],
    ],
];
