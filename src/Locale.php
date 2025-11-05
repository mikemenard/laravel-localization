<?php

namespace Mikemenard\Localization;

class Locale
{
    protected array $config = [];

    public function __construct(
        public string $code,
        public string $label,
        public string $language
    ) {}

    public static function fromConfig(array $config): static
    {
        $locale = new static(
            $config['code'],
            $config['label'],
            $config['language']
        );

        $locale->config = $config;

        return $locale;
    }

    public function __get(string $name): mixed
    {
        if (property_exists($this, $name)) {
            return $this->$name;
        }

        return $this->config[$name] ?? null;
    }

    public function __isset(string $name): bool
    {
        return property_exists($this, $name) || isset($this->config[$name]);
    }
}
