<?php

if (!function_exists('setting')) {
    /**
     * Get a setting value by key.
     * 
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    function setting(string $key, $default = null)
    {
        return \App\Helpers\SettingsHelper::get($key, $default);
    }
}

if (!function_exists('default_currency')) {
    /**
     * Get the default currency.
     * 
     * @return string
     */
    function default_currency(): string
    {
        return \App\Helpers\SettingsHelper::getDefaultCurrency();
    }
}

