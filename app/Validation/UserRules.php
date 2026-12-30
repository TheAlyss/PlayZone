<?php

namespace App\Validation;

/**
 * Our own validation rules, added to app/Config/Validation.php.
 */
class UserRules
{
    /**
     * min_age[13] passes when the date of birth is at least 13 years ago.
     */
    public function min_age($value, string $years): bool
    {
        $birthday = \DateTime::createFromFormat('!Y-m-d', (string) $value);

        return $birthday !== false && $birthday <= new \DateTime("today -{$years} years");
    }

    /**
     * max_age[100] passes when the date of birth is not more than 100 years ago.
     */
    public function max_age($value, string $years): bool
    {
        $birthday = \DateTime::createFromFormat('!Y-m-d', (string) $value);

        return $birthday !== false && $birthday >= new \DateTime("today -{$years} years");
    }
}
