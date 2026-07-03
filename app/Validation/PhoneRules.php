<?php

namespace App\Validation;

class PhoneRules
{
    /**
     * @return array<int, string>
     */
    public static function required(): array
    {
        return ['required', 'digits:10'];
    }

    /**
     * @return array<int, string>
     */
    public static function optional(): array
    {
        return ['nullable', 'digits:10'];
    }
}
