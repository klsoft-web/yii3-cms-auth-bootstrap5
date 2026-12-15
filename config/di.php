<?php

declare(strict_types=1);

use Klsoft\Yii3CmsAuthBootstrap5\Data\Auth\AuthKeyRepository;
use Klsoft\Yii3CmsAuthBootstrap5\Data\Auth\AuthKeyRepositoryInterface;
use Klsoft\Yii3CmsAuthBootstrap5\Data\Auth\AuthRepository;
use Klsoft\Yii3CmsAuthBootstrap5\Data\Auth\AuthRepositoryInterface;
use Klsoft\Yii3CmsAuthBootstrap5\Data\Auth\IdentityRepository;
use Klsoft\Yii3CmsAuthBootstrap5\Data\User\UserRepository;
use Klsoft\Yii3CmsAuthBootstrap5\Data\User\UserRepositoryInterface;
use Klsoft\Yii3CmsAuthBootstrap5\Domain\Auth\AuthManager;
use Klsoft\Yii3CmsAuthBootstrap5\Domain\Auth\AuthManagerInterface;
use Klsoft\Yii3CmsAuthBootstrap5\Presentation\Auth\AuthenticationFailurFailureHandler;
use Yiisoft\Aliases\Aliases;
use Yiisoft\Auth\IdentityRepositoryInterface;
use Yiisoft\Auth\Middleware\Authentication;
use Yiisoft\Definitions\Reference;
use Yiisoft\Translator\CategorySource;
use Yiisoft\Translator\MessageFormatterInterface;
use Yiisoft\Translator\Message\Php\MessageSource;
use Yiisoft\Translator\Translator;
use Yiisoft\Translator\TranslatorInterface;

/** @var array $params */

class_alias(Authentication::class, 'Klsoft\Yii3CmsAuthBootstrap5\Authentication');
class_alias(TranslatorInterface::class, 'Klsoft\Yii3CmsAuthBootstrap5\TranslatorInterface');

return [
    UserRepositoryInterface::class => UserRepository::class,
    AuthRepositoryInterface::class => [
        'class' => AuthRepository::class,
        '__construct()' => [
            'minPasswordLength' => $params['klsoft/yii3-cms']['auth']['minPasswordLength'],
            'minNumberOfUppercaseLettersInPassword' => $params['klsoft/yii3-cms']['auth']['minNumberOfUppercaseLettersInPassword'],
            'minNumberOfLowercaseLettersInPassword' => $params['klsoft/yii3-cms']['auth']['minNumberOfLowercaseLettersInPassword'],
            'minNumberOfDigitsInPassword' => $params['klsoft/yii3-cms']['auth']['minNumberOfDigitsInPassword'],
            'minNumberOfSpecialCharactersInPassword' => $params['klsoft/yii3-cms']['auth']['minNumberOfSpecialCharactersInPassword'],
            'redirectQueryParameterName' => $params['klsoft/yii3-cms']['auth']['redirectQueryParameterName'],
            'layout' => $params['klsoft/yii3-cms']['auth']['layout'],
        ],
    ],
    AuthKeyRepositoryInterface::class => [
        'class' => AuthKeyRepository::class,
        '__construct()' => [
            'duration' => $params['yiisoft/yii-auth-session']['cookieLogin']['duration'] !== null
                ? new DateInterval($params['yiisoft/yii-auth-session']['cookieLogin']['duration'])
                : null,
        ],
    ],
    IdentityRepositoryInterface::class => IdentityRepository::class,
    AuthManagerInterface::class => AuthManager::class,

    Klsoft\Yii3CmsAuthBootstrap5\Authentication::class => [
        '__construct()' => [
            'authenticationFailureHandler' => Reference::to(AuthenticationFailurFailureHandler::class),
        ],
    ],

    Klsoft\Yii3CmsAuthBootstrap5\TranslatorInterface::class => [
        'class' => Translator::class,
        '__construct()' => [
            'locale' => $params['application']['locale'],
            'fallbackLocale' => $params['yiisoft/translator']['fallbackLocale'],
            'defaultCategory' => $params['yiisoft/translator']['defaultCategory'],
            'defaultMessageFormatter ' => Reference::to(MessageFormatterInterface::class),
        ],
        'addCategorySources()' => ['categories' => [
            new CategorySource($params['yiisoft/translator']['defaultCategory'], new MessageSource($params['klsoft/yii3-cms']['auth']['messagesPath'])),
        ]],
        'reset' => function () use ($params) {
            /** @var Translator $this */
            $this->setLocale($params['application']['locale']);
        },
    ],
];
