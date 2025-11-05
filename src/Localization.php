<?php

namespace Mikemenard\Localization;

use Illuminate\Config\Repository as ConfigRepository;
use Illuminate\Contracts\Session\Session;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Mikemenard\Localization\Exceptions\InvalidLocaleClassException;
use Mikemenard\Localization\Exceptions\InvalidRouteParameterException;
use Mikemenard\Localization\Exceptions\UnsupportedLocaleException;

class Localization
{
    protected const string SESSION_KEY = 'localization:locale';

    protected array $locales = [];

    public function __construct(
        protected Application $app,
        protected ConfigRepository $config,
        protected Session $session,
        protected Request $request,
    ) {}

    public function supported(): array
    {
        if ($this->locales) {
            return $this->locales;
        }

        $this->locales = $this->getLocales()
            ->map(fn(Locale $locale) => $locale->code)
            ->toArray();

        return $this->locales;
    }

    /**
     * Get the current locale instance
     *
     * @return Locale The configured locale class instance (could be custom subclass)
     * @throws InvalidLocaleClassException
     */
    public function currentLocale(): Locale
    {
        return $this->getLocales()
            ->first(fn(Locale $locale) => $locale->code === $this->app->getLocale());
    }

    /**
     * Get all configured locales
     *
     * @return Collection<int, Locale> Collection of locale instances
     * @throws InvalidLocaleClassException
     */
    public function getLocales(): Collection
    {
        $localeClass = $this->getLocaleClass();

        return collect($this->config->get('localization.supported_locales', []))
            ->map(function (array $locale, string $key) use ($localeClass) {
                $locale['code'] = $this->formatLocale($key);

                return $localeClass::fromConfig($locale);
            });
    }

    public function getRouteParameter(): string
    {
        $parameter = $this->config->get('localization.route_parameter', 'locale');

        // Validate: must be a single word (alphanumeric and underscores only)
        if ( ! preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $parameter)) {
            throw InvalidRouteParameterException::invalidFormat($parameter);
        }

        return $parameter;
    }

    public function isSupported(string|Locale|null $locale = null): bool
    {
        if ( ! $locale) {
            return false;
        }

        $locale = $this->extractLocalCode($locale);

        return (bool) $locale;
    }

    public function resolveLocale(): string
    {
        $candidates = [
            $this->session->get(static::SESSION_KEY, ''),
            $this->getLocaleFromBrowser(),
            $this->app->getLocale(),
        ];

        foreach ($candidates as $locale) {
            if ($this->isSupported($locale)) {
                return $this->getLocaleCode($locale);
            }
        }

        return $this->supported()[0];
    }

    public function setLocale(string|Locale $locale): string
    {
        $locale = $this->extractLocalCode($locale);

        if ( ! $this->isSupported($locale)) {
            throw new UnsupportedLocaleException($locale, $this->supported());
        }

        $this->app->setLocale($locale);
        URL::defaults([$this->getRouteParameter() => $locale]);
        $this->session->put(static::SESSION_KEY, $locale);

        return $locale;
    }

    public function localizeCurrentUrl(string|Locale $locale): string
    {
        $locale = $this->extractLocalCode($locale);

        $segments = $this->request->segments();

        if ($this->isLocale($segments[0])) {
            $segments[0] = $locale;
            $url = '/'.implode('/', $segments);
        } else {
            $url = "/$locale/".implode('/', $segments);
        }

        if (count($this->request->query())) {
            $url .= '?'.$this->request->getQueryString();
        }

        return $url;
    }

    public function isCurrentLocale(string|Locale $locale): bool
    {
        $locale = $this->extractLocalCode($locale);

        return $locale === $this->app->getLocale();
    }

    public function isLocale(string $locale): bool
    {
        return (bool) preg_match('/^[a-z]{2}([-_][a-z]{2})?$/i', $locale);
    }

    public function getLocaleFromUrl(): ?string
    {
        return $this->request->route($this->getRouteParameter());
    }

    public function isCanonical(string $locale): bool
    {
        return in_array($locale, $this->supported());
    }

    protected function getLocaleFromBrowser(): string
    {
        $acceptLanguage = $this->request->header('Accept-Language');

        if ( ! $acceptLanguage) {
            return '';
        }

        return explode(',', $acceptLanguage)[0];
    }

    protected function formatLocale(string $locale): string
    {
        return Str::of($locale)->lower()->replace('_', '-')->toString();
    }

    /**
     * Get and validate the configured locale class
     *
     * @return class-string<Locale> The Locale class or a custom subclass
     * @throws InvalidLocaleClassException If the class doesn't exist or doesn't extend Locale
     */
    protected function getLocaleClass(): string
    {
        $localeClass = $this->config->get('localization.locale_class', Locale::class);

        // Check if class exists
        if ( ! class_exists($localeClass)) {
            throw InvalidLocaleClassException::doesNotExist($localeClass);
        }

        // Check if it extends Locale (unless it IS Locale)
        if ($localeClass !== Locale::class && ! is_subclass_of($localeClass, Locale::class)) {
            throw InvalidLocaleClassException::doesNotExtend($localeClass);
        }

        return $localeClass;
    }

    protected function extractLocalCode(string|Locale $locale): ?string
    {
        $locale = $locale instanceof Locale ? $locale->code : $locale;

        return $this->getLocaleCode($locale);
    }

    protected function getLocaleCode(string $locale): ?string
    {
        $locale = $this->formatLocale($locale);

        // Exact match
        if (in_array($locale, $this->supported())) {
            return $locale;
        }

        // Match when locale ex: 'fr' and supported is 'fr-fr'
        foreach ($this->supported() as $supportedLocale) {
            if (str_starts_with($supportedLocale, $locale)) {
                return $supportedLocale;
            }
        }

        // Math when locale ex: 'fr-ca' and supported is 'fr'
        $languageCode = explode('-', $locale)[0];
        if (in_array($languageCode, $this->supported())) {
            return $languageCode;
        }

        return null;
    }
}
