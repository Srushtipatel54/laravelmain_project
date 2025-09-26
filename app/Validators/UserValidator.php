<?php

namespace App\Validators;

use \Prettus\Validator\Contracts\ValidatorInterface;
use \Prettus\Validator\LaravelValidator;

class UserValidator extends LaravelValidator
{
    protected $rules = [
        ValidatorInterface::RULE_CREATE => [
            'name' => 'required',
            'email' =>  'required|unique:users',
            'password' => 'required|min:6|confirmed'

        ],
        ValidatorInterface::RULE_UPDATE => [
            'name' => 'required',
        ],
    ];
}
