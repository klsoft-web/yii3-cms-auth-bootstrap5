<?php

declare(strict_types=1);

return [
    'klsoft/yii3-cms' => [
        'auth' => [
            'layout' => null,
            'redirectQueryParameterName' => 'redirect_uri',
            'minPasswordLength' => 8,
            'minNumberOfUppercaseLettersInPassword' => 1,
            'minNumberOfLowercaseLettersInPassword' => 1,
            'minNumberOfDigitsInPassword' => 1,
            'minNumberOfSpecialCharactersInPassword' => 1,
            'messagesPath' => __DIR__ . '/../src/Data/Messages',
        ],
    ],
];
