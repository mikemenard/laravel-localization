<?php

namespace Mikemenard\Localization\Middleware;

use Closure;
use Illuminate\Http\Request;
use Mikemenard\Localization\Localization;
use Symfony\Component\HttpFoundation\Response;

class Localize
{
    public function __construct(
        protected Localization $localization
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->segment(1);

        if ( ! $locale || ! $this->localization->isSupported($locale)) {
            $locale = $this->localization->resolveLocale();
        }

        $this->localization->setLocale($locale);

        return $next($request);
    }
}
