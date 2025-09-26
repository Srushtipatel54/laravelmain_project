<?php

namespace App\Validators;

use \Prettus\Validator\Contracts\ValidatorInterface;
use \Prettus\Validator\LaravelValidator;

class ProductValidator extends LaravelValidator
{
    protected $rules = [
        ValidatorInterface::RULE_CREATE => [
            'productname' => 'required'
        ],

        ValidatorInterface::RULE_UPDATE => [
            'productname' => 'required',
        ],
    ];

    protected $messages = [
        'required' => 'The :attribute field is required.',
    ];
//only for a specific field.
    // protected $messages = [
    //     'email.required' => 'We need to know your e-mail address!',
    // ];
}
