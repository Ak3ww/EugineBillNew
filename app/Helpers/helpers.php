<?php

use App\Models\AppSetting;
use Illuminate\Support\Facades\Cache;

if (!function_exists('appSetting')) {
    /**
     * Get app setting value with caching
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    function appSetting($key, $default = null)
    {
        return Cache::remember("app_setting_{$key}", 3600, function () use ($key, $default) {
            return AppSetting::getValue($key, $default);
        });
    }
}

if (!function_exists('companyName')) {
    /**
     * Get company name from settings
     *
     * @return string
     */
    function companyName()
    {
        return appSetting('company_name', 'EUGINE MEDIA GROUP');
    }
}

if (!function_exists('companyPhone')) {
    /**
     * Get company phone from settings
     *
     * @return string
     */
    function companyPhone()
    {
        return appSetting('company_phone', '');
    }
}

if (!function_exists('companyEmail')) {
    /**
     * Get company email from settings
     *
     * @return string
     */
    function companyEmail()
    {
        return appSetting('company_email', '');
    }
}

if (!function_exists('companyAddress')) {
    /**
     * Get company address from settings
     *
     * @return string
     */
    function companyAddress()
    {
        return appSetting('company_address', '');
    }
}

if (!function_exists('themePrimary')) {
    function themePrimary() {
        return appSetting('theme_primary', '#1a2e5a');
    }
}

if (!function_exists('themeSecondary')) {
    function themeSecondary() {
        return appSetting('theme_secondary', '#0b0c10');
    }
}

if (!function_exists('themeAlabaster')) {
    function themeAlabaster() {
        return appSetting('theme_alabaster', '#fcfcfc');
    }
}

if (!function_exists('themeAzure')) {
    function themeAzure() {
        return appSetting('theme_azure', '#2563eb');
    }
}

if (!function_exists('sysPrefix')) {
    function sysPrefix() {
        return appSetting('system_prefix', 'EMG');
    }
}

if (!function_exists('generateCustomerUid')) {
    /**
     * Generate the next available zero-hole sequential Customer UID
     * Example: EMG-0001
     *
     * @return string
     */
    function generateCustomerUid()
    {
        $prefix = sysPrefix();
        
        $existingUsernames = \App\Models\Customer::where('username', 'LIKE', $prefix . '-%')
                                ->pluck('username')
                                ->toArray();
                                
        $usedNumbers = [];
        foreach ($existingUsernames as $username) {
            $parts = explode('-', $username);
            if (count($parts) >= 2 && is_numeric($parts[1])) {
                $usedNumbers[] = (int)$parts[1];
            }
        }
        
        $missingNumber = 1;
        while (in_array($missingNumber, $usedNumbers)) {
            $missingNumber++;
        }
        
        return $prefix . '-' . str_pad($missingNumber, 4, '0', STR_PAD_LEFT);
    }
}

if (!function_exists('clearAppSettingsCache')) {
    /**
     * Clear all app settings cache
     *
     * @return void
     */
    function clearAppSettingsCache()
    {
        $keys = ['company_name', 'company_phone', 'company_email', 'company_address', 
                 'default_commission_rate', 'tax_rate', 'currency', 'timezone',
                 'system_prefix', 'theme_primary', 'theme_secondary', 'theme_alabaster', 'theme_azure'];
        
        foreach ($keys as $key) {
            Cache::forget("app_setting_{$key}");
        }
    }
}
