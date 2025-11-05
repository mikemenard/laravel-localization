<?php

namespace Mikemenard\Localization\Middleware;

use Closure;
use Illuminate\Http\Request;
use Mikemenard\Localization\Localization;
use Symfony\Component\HttpFoundation\Response;

class EnforceLocale
{
    public function __construct(
        protected Localization $localization
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $this->localization->getLocaleFromUrl();

        if ( ! $this->localization->isLocale($locale)) {
            $locale = $this->localization->resolveLocale();

            return redirect($this->localization->localizeCurrentUrl($locale));
        }

        if ( ! $this->localization->isSupported($locale)) {
            abort(Response::HTTP_NOT_FOUND);
        }

        if ( ! $this->localization->isCanonical($locale)) {
            return redirect($this->localization->localizeCurrentUrl($locale));
        }

        return $next($request);
    }
}
