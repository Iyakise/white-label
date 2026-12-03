<?php

class ModuleLoader {

    private static ?string $activeModule = null;
    private static array   $config       = [];

    public function boot() {
    $configFile = BASE_PATH . '/app/config/installed.php';
    if (!file_exists($configFile)) return;

    $install = require $configFile;
    $module  = $install['industry'] ?? null;

    if (!$module) return;

    $manifestFile = MOD_PATH . '/' . $module . '/module.json';
    if (!file_exists($manifestFile)) return;

    self::$activeModule = $module;
    self::$config       = json_decode(file_get_contents($manifestFile), true) ?? [];

    $modelsPath = MOD_PATH . '/' . $module . '/models/';
    if (is_dir($modelsPath)) {
        foreach (glob($modelsPath . '*.php') as $modelFile) {
            require_once $modelFile;
        }
    }
}

    public static function getActive(): ?string {
        return self::$activeModule;
    }

    public static function getConfig(): array {
        return self::$config;
    }

    public static function get($key, $default = null) {
        return self::$config[$key] ?? $default;
    }

    public static function getNav(): array {
        return self::$config['nav'] ?? [];
    }

    public static function getFeatures(): array {
        return self::$config['features'] ?? [];
    }

    public static function hasFeature($feature): bool {
        return in_array($feature, self::getFeatures());
    }

    public static function getName(): string {
        return self::$config['name'] ?? 'Nexora';
    }

    public static function getTerminology($key, $default = ''): string {
        return self::$config['terminology'][$key] ?? $default;
    }
}