<?php

/**
 * @file
 * Local development settings — NOT committed to git.
 *
 * Copy this to settings.local.php and adjust.
 */

// Disable CSS/JS aggregation for development.
$config['system.performance']['css']['preprocess'] = FALSE;
$config['system.performance']['js']['preprocess'] = FALSE;

// Enable verbose error reporting.
$config['system.logging']['error_level'] = 'verbose';

// Disable cache bins for development.
// ⚠️  Do not use in production.
$settings['cache']['bins']['render'] = 'cache.backend.null';
$settings['cache']['bins']['discovery_migration'] = 'cache.backend.memory';
$settings['cache']['bins']['page'] = 'cache.backend.null';
$settings['cache']['bins']['dynamic_page_cache'] = 'cache.backend.null';

// Enable Twig debug mode.
$settings['twig_debug'] = TRUE;
$settings['twig_auto_reload'] = TRUE;
$settings['twig_cache'] = FALSE;
