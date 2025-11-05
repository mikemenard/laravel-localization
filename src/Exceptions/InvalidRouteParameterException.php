<?php

namespace Mikemenard\Localization\Exceptions;

use Exception;

class InvalidRouteParameterException extends Exception
{
    public static function invalidFormat(string $parameter): self
    {
        return new self(
            "The route parameter '{$parameter}' is invalid. ".
            "It must be a single word without slashes, optionals (?), or special characters. ".
            "Valid examples: 'locale', 'lang', etc."
        );
    }
}
