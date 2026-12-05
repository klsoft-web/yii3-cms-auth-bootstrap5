<?php

namespace Klsoft\Yii3CmsAuthBootstrap5\Data\User;

use Klsoft\Yii3CmsEntities\Data\Entities\User;
use Throwable;

interface UserRepositoryInterface
{
    public function save(User $user): void;

    /**
     * @throws Throwable
     */
    public function find(int $id): ?User;

    public function findByName(string $name): ?User;
}
