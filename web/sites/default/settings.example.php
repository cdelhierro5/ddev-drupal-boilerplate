<?php

/**
 * @file
 * Drupal site configuration — boilerplate version.
 *
 * Copy this file to settings.php and adjust as needed.
 * The ddev drupal-setup command does this automatically.
 */

// DDEV database connection (auto-configured by DDEV).
$databases['default']['default'] = [
  'database' => getenv('MYSQL_DATABASE') ?: 'db',
  'username' => getenv('MYSQL_USER') ?: 'db',
  'password' => getenv('MYSQL_PASSWORD') ?: 'db',
  'host' => getenv('DDEV_DATABASE_HOST') ?: 'db',
  'port' => '3306',
  'driver' => 'mysql',
  'prefix' => '',
  'collation' => 'utf8mb4_general_ci',
];

// Config sync directory.
$settings['config_sync_directory'] = '../config/sync';

// Hash salt — regenerate for production!
$settings['hash_salt'] = 'change-this-in-production-use-a-random-string';

// Trusted host patterns — adjust for production domains.
$settings['trusted_host_patterns'] = [
  '^.+\.ddev\.site$',
  '^localhost$',
];

// Performance settings.
$settings['container_yamls'][] = DRUPAL_ROOT . '/sites/development.services.yml';

// File system paths.
$settings['file_public_path'] = 'sites/default/files';
$settings['file_private_path'] = '../private';
$settings['file_temp_path'] = '/tmp';

// Load local settings override (not committed to git).
if (file_exists(DRUPAL_ROOT . '/sites/default/settings.local.php')) {
  include DRUPAL_ROOT . '/sites/default/settings.local.php';
}
