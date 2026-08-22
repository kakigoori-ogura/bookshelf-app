<?php

namespace App\Actions\Fortify;

use Illuminate\Contracts\Validation\Rule;
use App\Rules\PasswordStrength;

trait PasswordValidationRules
{
    /**
     * Get the validation rules used to validate passwords.
     *
     * @return array<int, Rule|array<mixed>|string>
     */
    protected function passwordRules(): array
    {
        return [
            'required',
            'string',
            'min:8',
            new PasswordStrength(),
        ];
    }
}