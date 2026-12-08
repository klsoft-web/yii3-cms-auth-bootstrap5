<?php

namespace Klsoft\Yii3CmsAuthBootstrap5\Data\Auth;

/** @api*/
final readonly class AuthRepository implements AuthRepositoryInterface
{
    public function __construct(
        private int     $minPasswordLength,
        private string  $redirectQueryParameterName,
        private ?string $layout
    ) {}

    #[\Override]
    public function getMinPasswordLength(): int
    {
        return $this->minPasswordLength;
    }

    #[\Override]
    public function getRedirectQueryParameterName(): string
    {
        return $this->redirectQueryParameterName;
    }

    #[\Override]
    public function getLayout(): ?string
    {
        return $this->layout;
    }
}
