<?php

namespace Klsoft\Yii3CmsAuthBootstrap5\Data\Auth;

/** @api*/
interface AuthRepositoryInterface
{
    public function getMinPasswordLength(): int;

    public function getRedirectQueryParameterName(): string;

    public function getLayout(): ?string;
}
