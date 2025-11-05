<?php

namespace Mikemenard\Localization\Exceptions;

use InvalidArgumentException;

class UnsupportedLocaleException extends InvalidArgumentException
{
    public function __construct(string $locale, array $supportedLocales = [])
    {
        $message = "Locale '{$locale}' is not supported.";

        if ( ! empty($supportedLocales)) {
            $message .= ' Supported locales: '.implode(', ', $supportedLocales).'.';
        }

        parent::__construct($message);
    }
}
