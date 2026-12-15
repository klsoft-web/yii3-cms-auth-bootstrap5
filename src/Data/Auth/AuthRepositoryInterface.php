<?php

namespace Klsoft\Yii3CmsAuthBootstrap5\Data\Auth;

/** @api*/
interface AuthRepositoryInterface
{
    public function getMinPasswordLength(): int;

    public function getMinNumberOfUppercaseLettersInPassword(): int;

    public function getMinNumberOfLowercaseLettersInPassword(): int;

    public function getMinNumberOfDigitsInPassword(): int;

    public function getMinNumberOfSpecialCharactersInPassword(): int;

    public function getRedirectQueryParameterName(): string;

    public function getLayout(): ?string;
}
