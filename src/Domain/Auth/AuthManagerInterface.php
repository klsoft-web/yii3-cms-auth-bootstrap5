<?php

namespace Klsoft\Yii3CmsAuthBootstrap5\Domain\Auth;

use Exception;
use Klsoft\Yii3CmsEntities\Data\Entities\User;
use Throwable;

interface AuthManagerInterface
{
    public function validateCredentials(string $name, string $password): AuthResult;

    /**
     * @throws Exception
     */
    public function refreshAuthKey(User $user): void;
}
