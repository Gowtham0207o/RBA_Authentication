<?php
/**
 * Loads configuration from JSON outside web root
 * This file contains NO credentials directly
 */

global $_authconfig;

$configPath = $_SERVER['DOCUMENT_ROOT'] . '/../authconfig.json';

if (!file_exists($configPath)) {
    throw new Exception('Configuration file not found');
}

$_authconfig = file_get_contents($configPath);

/**
 * Get config value by key
 */
function auth_config(string $key, $default = null)
{
    global $_authconfig;
    $config = json_decode($_authconfig, true);

    if (isset($config[$key])) {
        return $config[$key];
    }

    return $default;
}
