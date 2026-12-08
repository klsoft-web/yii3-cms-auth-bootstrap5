<?php

namespace Klsoft\Yii3CmsAuthBootstrap5\Data\Auth;

use Klsoft\Yii3CmsEntities\Data\Entities\User;
use Yiisoft\Auth\IdentityInterface;
use Yiisoft\Yii\Auth\Session\Login\Cookie\CookieLoginIdentityInterface;

final readonly class CookieLoginIdentity implements CookieLoginIdentityInterface
{
    public function __construct(
        private IdentityInterface          $identity,
        private User                       $user,
        private AuthKeyRepositoryInterface $authKeyRepository
    ) {}

    #[\Override]
    public function getCookieLoginKey(): string
    {
        return $this->user->getAuthKey();
    }

    #[\Override]
    public function validateCookieLoginKey(string $key): bool
    {
        return $this->authKeyRepository->validate($key, $this->user->getAuthKey());
    }

    #[\Override]
    public function getId(): ?string
    {
        return $this->identity->getId();
    }
}
