<?php

namespace Klsoft\Yii3CmsAuthBootstrap5\Domain\Auth;

use Klsoft\Yii3CmsAuthBootstrap5\Data\Auth\AuthRepositoryInterface;
use Klsoft\Yii3CmsAuthBootstrap5\Data\Auth\AuthKeyRepositoryInterface;
use Klsoft\Yii3CmsAuthBootstrap5\Data\Auth\Identity;
use Klsoft\Yii3CmsAuthBootstrap5\Data\Messages\App;
use Klsoft\Yii3CmsAuthBootstrap5\Data\User\UserRepositoryInterface;
use Klsoft\Yii3CmsEntities\Data\Entities\User;
use Klsoft\Yii3CmsEntities\Data\User\UserStatus;
use Yiisoft\Security\PasswordHasher;
use Klsoft\Yii3CmsAuthBootstrap5\TranslatorInterface;
use Yiisoft\Security\Random;

/** @api*/
final class AuthManager implements AuthManagerInterface
{
    private array $specialCharacters = ['~', '!', '@', '#', '$', ';', '%', '^', ':', '&', '?', '*', '(', ')', '-', '+', '=', '_'];
    private string $letters = 'abcdefghijklmnopqrstuvwxyz';

    public function __construct(
        private readonly UserRepositoryInterface     $userRepository,
        private readonly AuthRepositoryInterface     $authRepository,
        private readonly AuthKeyRepositoryInterface  $authKeyRepository,
        private readonly PasswordHasher              $passwordHasher,
        private readonly TranslatorInterface         $translator,
    ) {}

    #[\Override]
    public function validateCredentials(string $name, string $password): AuthResult
    {
        $user = $this->userRepository->findByName($name);
        if (
            $user === null
            || !$this->passwordHasher->validate($password, $user->getPasswordHash())
        ) {
            return new AuthResult(null, null, [$this->translator->translate(App::INCORRECT_LOGIN_OR_PASSWORD)]);
        }
        if ($user->getStatus() === UserStatus::Inactive) {
            return new AuthResult(null, null, [$this->translator->translate(App::THE_USER_IS_INACTIVE)]);
        }

        return new AuthResult(new Identity($user), $user);
    }

    #[\Override]
    public function validatePassword(string $password): PasswordValidationResult
    {
        $numberOfUppercaseLettersInPassword = 0;
        $numberOfLowercaseLettersInPassword = 0;
        $numberOfDigitsInPassword = 0;
        $numberOfSpecialCharactersInPassword = 0;
        $errors = [];

        if (mb_strlen($password) < $this->authRepository->getMinPasswordLength()) {
            $errors[] = $this->translator->translate(
                App::THE_PASSWORD_IS_SHORTER_THAN_THE_MINIMUM_REQUIRED_LENGTH,
                ['length' => $this->authRepository->getMinPasswordLength()]
            );
        } else {
            for ($i = 0; $i < mb_strlen($password); $i++) {
                $substr = mb_substr($password, $i, 1);
                if (in_array($substr, $this->specialCharacters)) {
                    $numberOfSpecialCharactersInPassword += 1;
                } elseif (ctype_digit($substr)) {
                    $numberOfDigitsInPassword += 1;
                } elseif (mb_strtoupper($substr) === $substr) {
                    $numberOfUppercaseLettersInPassword += 1;
                } else {
                    $numberOfLowercaseLettersInPassword += 1;
                }
            }

            if ($numberOfUppercaseLettersInPassword < $this->authRepository->getMinNumberOfUppercaseLettersInPassword()) {
                $errors[] = $this->translator->translate(
                    App::THE_PASSWORD_MUST_CONTAIN_AT_LEAST_LENGTH_UPPERCASE_LETTER,
                    ['length' => $this->authRepository->getMinNumberOfUppercaseLettersInPassword()]
                );
            }
            if ($numberOfLowercaseLettersInPassword < $this->authRepository->getMinNumberOfLowercaseLettersInPassword()) {
                $errors[] = $this->translator->translate(
                    App::THE_PASSWORD_MUST_CONTAIN_AT_LEAST_LENGTH_LOWERCASE_LETTER,
                    ['length' => $this->authRepository->getMinNumberOfLowercaseLettersInPassword()]
                );
            }
            if ($numberOfDigitsInPassword < $this->authRepository->getMinNumberOfDigitsInPassword()) {
                $errors[] = $this->translator->translate(
                    App::THE_PASSWORD_MUST_CONTAIN_AT_LEAST_LENGTH_DIGIT,
                    ['length' => $this->authRepository->getMinNumberOfDigitsInPassword()]
                );
            }
            if ($numberOfSpecialCharactersInPassword < $this->authRepository->getMinNumberOfSpecialCharactersInPassword()) {
                $errors[] = $this->translator->translate(
                    App::THE_PASSWORD_MUST_CONTAIN_AT_LEAST_LENGTH_SPECIAL_CHARACTER,
                    ['length' => $this->authRepository->getMinNumberOfSpecialCharactersInPassword()]
                );
            }
        }

        return new PasswordValidationResult($errors);
    }

    #[\Override]
    public function generatePassword(): string
    {
        $paswordCharacters = [];
        for ($i = 0; $i < $this->authRepository->getMinNumberOfUppercaseLettersInPassword(); $i++) {
            $paswordCharacters[] = mb_strtoupper($this->letters[random_int(0, strlen($this->letters) - 1)]);
        }
        for ($i = 0; $i < $this->authRepository->getMinNumberOfLowercaseLettersInPassword(); $i++) {
            $paswordCharacters[] = $this->letters[random_int(0, strlen($this->letters) - 1)];
        }
        for ($i = 0; $i < $this->authRepository->getMinNumberOfDigitsInPassword(); $i++) {
            $paswordCharacters[] = (string) random_int(0, 9);
        }
        for ($i = 0; $i < $this->authRepository->getMinNumberOfSpecialCharactersInPassword(); $i++) {
            $paswordCharacters[] = (string) $this->specialCharacters[random_int(0, count($this->specialCharacters) - 1)];
        }
        if (count($paswordCharacters) < $this->authRepository->getMinPasswordLength()) {
            $lenght = $this->authRepository->getMinPasswordLength() - count($paswordCharacters);
            for ($i = 0; $i < $lenght; $i++) {
                $paswordCharacters[] = Random::string(1);
            }
        }
        $password = '';
        for ($i = 0; $i < $this->authRepository->getMinPasswordLength(); $i++) {
            $index = random_int(0, count($paswordCharacters) - 1);
            $password .= $paswordCharacters[$index];
            array_splice($paswordCharacters, $index, 1);
        }

        return $password;
    }

    #[\Override]
    public function refreshAuthKey(User $user): void
    {
        $user->setAuthKey($this->authKeyRepository->generate());
        $this->userRepository->save($user);
    }
}
