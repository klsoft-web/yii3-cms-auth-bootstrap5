<?php

namespace Klsoft\Yii3CmsAuthBootstrap5\Domain\Auth;

/** @api*/
final readonly class PasswordValidationResult
{
    /**
     * @param array<string> $errors
     */
    public function __construct(
        public array $errors = []
    ) {}
}
