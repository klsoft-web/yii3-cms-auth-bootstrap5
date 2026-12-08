<?php

namespace Klsoft\Yii3CmsAuthBootstrap5\Presentation\Auth;

use Klsoft\Yii3CmsEntities\Data\Entities\User;
use Yiisoft\FormModel\Attribute\Safe;
use Yiisoft\FormModel\FormModel;
use Yiisoft\Hydrator\Attribute\Parameter\Trim;
use Yiisoft\Validator\Rule\Length;
use Yiisoft\Validator\Rule\Required;

/** @api*/
final class LoginForm extends FormModel
{
    public function __construct() {}

    #[Trim]
    #[Required]
    #[Length(max: User::NAME_LENGTH)]
    public string $login = '';

    #[Trim]
    #[Required]
    public string $password = '';

    #[Safe]
    public bool $rememberMe = false;

    #[\Override]
    public function getFormName(): string
    {
        return '';
    }
}
