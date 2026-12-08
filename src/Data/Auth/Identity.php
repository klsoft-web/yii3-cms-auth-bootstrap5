<?php

namespace Klsoft\Yii3CmsAuthBootstrap5\Data\Auth;

use Klsoft\Yii3CmsEntities\Data\Entities\User;
use Yiisoft\Auth\IdentityInterface;

final readonly class Identity implements IdentityInterface
{
    public function __construct(private ?User $user) {}

    /**
     * @inheritDoc
     */
    #[\Override]
    public function getId(): ?string
    {
        return $this->user ? (string) $this->user->getId() : null;
    }
}
