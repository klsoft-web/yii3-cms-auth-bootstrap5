<?php

namespace Klsoft\Yii3CmsAuthBootstrap5\Data\Auth;

use InvalidArgumentException;

/** @api*/
final readonly class AuthRepository implements AuthRepositoryInterface
{
    public function __construct(
        private int     $minPasswordLength,
        private int     $minNumberOfUppercaseLettersInPassword,
        private int     $minNumberOfLowercaseLettersInPassword,
        private int     $minNumberOfDigitsInPassword,
        private int     $minNumberOfSpecialCharactersInPassword,
        private string  $redirectQueryParameterName,
        private ?string $layout
    ) {
        if ($this->minPasswordLength < 1) {
            throw new InvalidArgumentException("The 'minPasswordLength' parameter, set via the 'klsoft/yii3-cms' key in the 'config/common/params.php' file, has an invalid value.");
        }

        if ($this->minNumberOfUppercaseLettersInPassword < 0) {
            throw new InvalidArgumentException("The 'minNumberOfUppercaseLettersInPassword' parameter, set via the 'klsoft/yii3-cms' key in the 'config/common/params.php' file, has an invalid value.");
        }

        if ($this->minNumberOfLowercaseLettersInPassword < 0) {
            throw new InvalidArgumentException("The 'minNumberOfLowercaseLettersInPassword' parameter, set via the 'klsoft/yii3-cms' key in the 'config/common/params.php' file, has an invalid value.");
        }

        if ($this->minNumberOfDigitsInPassword < 0) {
            throw new InvalidArgumentException("The 'minNumberOfDigitsInPassword' parameter, set via the 'klsoft/yii3-cms' key in the 'config/common/params.php' file, has an invalid value.");
        }

        if ($this->minNumberOfSpecialCharactersInPassword < 0) {
            throw new InvalidArgumentException("The 'minNumberOfSpecialCharactersInPassword' parameter, set via the 'klsoft/yii3-cms' key in the 'config/common/params.php' file, has an invalid value.");
        }

        if ($this->minPasswordLength < $this->minNumberOfUppercaseLettersInPassword + $this->minNumberOfLowercaseLettersInPassword + $this->minNumberOfDigitsInPassword + $this->minNumberOfSpecialCharactersInPassword) {
            throw new InvalidArgumentException("The 'minPasswordLength' parameter, set via the 'klsoft/yii3-cms' key in the 'config/common/params.php' file, , must have a value that is equal to or greater than the sum of additional restrictions.");
        }
    }

    #[\Override]
    public function getMinPasswordLength(): int
    {
        return $this->minPasswordLength;
    }

    #[\Override]
    public function getMinNumberOfUppercaseLettersInPassword(): int
    {
        return $this->minNumberOfUppercaseLettersInPassword;
    }

    #[\Override]
    public function getMinNumberOfLowercaseLettersInPassword(): int
    {
        return $this->minNumberOfLowercaseLettersInPassword;
    }

    #[\Override]
    public function getMinNumberOfDigitsInPassword(): int
    {
        return $this->minNumberOfDigitsInPassword;
    }

    #[\Override]
    public function getMinNumberOfSpecialCharactersInPassword(): int
    {
        return $this->minNumberOfSpecialCharactersInPassword;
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
