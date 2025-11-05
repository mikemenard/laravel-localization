<?php

namespace Mikemenard\Localization\Exceptions;

use Exception;

class InvalidLocaleClassException extends Exception
{
    public static function doesNotExtend(string $class): self
    {
        return new self(
            "The locale class '{$class}' must extend ".
            "\\Mikemenard\\Localization\\Locale."
        );
    }

    public static function doesNotExist(string $class): self
    {
        return new self(
            "The locale class '{$class}' does not exist."
        );
    }
}
