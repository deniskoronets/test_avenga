<?php

namespace TestAvenga\Validation;

use TestAvenga\Exceptions\TenantConfigException;
use TestAvenga\Tenants;
use TestAvenga\Validation\Rules\ValidationRule;

readonly class TenantValidationRulesLoader
{
    const CONFIGS_PATH = __DIR__ . '/../../tenant-configs/';

    public function load(Tenants $tenant) : array
    {
        if (!file_exists($path = self::CONFIGS_PATH . $tenant->value . '.php')) {
            throw new TenantConfigException('Tenant ' . $tenant->name . ' configuration file not found (path ' . $path . ')');
        }

        $config = include $path;

        if (!$issues = $this->isValidConfig($config)) {
            throw new TenantConfigException('Invalid configuration for ' . $tenant->name . ' : ' . implode(', ', $issues));
        }

        return $config;
    }

    public function isValidConfig(mixed $config) : true|array
    {
        if (!is_array($config)) {
            return ['Non array stored in config'];
        }

        if (!array_all($config, fn (mixed $item) => $item instanceof ValidationRule)) {
            return ['Config array contains non-validation rule element'];
        }

        return true;
    }
}