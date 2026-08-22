<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class PasswordStrength implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (strlen($value) < 8) {
            $fail('パスワードは8文字以上で入力してください。');
            return;
        }
        if (
            !preg_match('/[A-Z]/', $value) ||
            !preg_match('/[a-z]/', $value) ||
            !preg_match('/[0-9]/', $value) ||
            !preg_match('/[^A-Za-z0-9]/', $value)
        ) {
            $fail('パスワードは大文字・英数字・記号を含めてください。');
        }
    }
}