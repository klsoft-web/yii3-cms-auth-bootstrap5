<?php

namespace Klsoft\Yii3CmsAuthBootstrap5\Data\Auth;

use Klsoft\Yii3CmsAuthBootstrap5\Data\User\UserRepositoryInterface;
use Throwable;
use Yiisoft\Auth\IdentityInterface;
use Yiisoft\Auth\IdentityRepositoryInterface;

/** @api*/
final readonly class IdentityRepository implements IdentityRepositoryInterface
{
    public function __construct(
        private UserRepositoryInterface    $userRepository,
        private AuthKeyRepositoryInterface $authKeyRepository
    ) {}


    /**
     * @throws Throwable
     */
    #[\Override]
    public function findIdentity(string $id): ?IdentityInterface
    {
        $user = $this->userRepository->find((int) $id);
        if ($user !== null) {
            return new CookieLoginIdentity(new Identity($user), $user, $this->authKeyRepository);
        }
        return null;
    }
}
