<?php

namespace Klsoft\Yii3CmsAuthBootstrap5\Domain\Auth;

use Klsoft\Yii3CmsAuthBootstrap5\Data\Auth\AuthKeyRepositoryInterface;
use Klsoft\Yii3CmsAuthBootstrap5\Data\Auth\Identity;
use Klsoft\Yii3CmsAuthBootstrap5\Data\Messages\App;
use Klsoft\Yii3CmsAuthBootstrap5\Data\User\UserRepositoryInterface;
use Klsoft\Yii3CmsEntities\Data\Entities\User;
use Klsoft\Yii3CmsEntities\Data\User\UserStatus;
use Yiisoft\Security\PasswordHasher;
use Klsoft\Yii3CmsAuthBootstrap5\TranslatorInterface;

/** @api*/
final readonly class AuthManager implements AuthManagerInterface
{
    public function __construct(
        private UserRepositoryInterface     $userRepository,
        private AuthKeyRepositoryInterface  $authKeyRepository,
        private PasswordHasher              $passwordHasher,
        private TranslatorInterface         $translator,
    ) {}

    #[\Override]
    public function validateCredentials(string $name, string $password): AuthResult
    {
        $user = $this->userRepository->findByName($name);
        if ($user === null
            || !$this->passwordHasher->validate($password, $user->getPasswordHash())) {
            return new AuthResult(null, null, [$this->translator->translate(App::INCORRECT_LOGIN_OR_PASSWORD)]);
        }
        if ($user->getStatus() === UserStatus::Inactive) {
            return new AuthResult(null, null, [$this->translator->translate(App::THE_USER_IS_INACTIVE)]);
        }

        return new AuthResult(new Identity($user), $user);
    }

    #[\Override]
    public function refreshAuthKey(User $user): void
    {
        $user->setAuthKey($this->authKeyRepository->generate());
        $this->userRepository->save($user);
    }
}
