<?php

namespace Mikemenard\Localization\Facades;

use Illuminate\Support\Facades\Facade;

class Localization extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Mikemenard\Localization\Localization::class;
    }
}
