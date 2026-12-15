<?php

namespace Klsoft\Yii3CmsAuthBootstrap5\Domain\Auth;

use Exception;
use Klsoft\Yii3CmsEntities\Data\Entities\User;

/** @api*/
interface AuthManagerInterface
{
    public function validateCredentials(string $name, string $password): AuthResult;

    public function validatePassword(string $password): PasswordValidationResult;

    public function generatePassword(): string;

    /**
     * @throws Exception
     */
    public function refreshAuthKey(User $user): void;
}
