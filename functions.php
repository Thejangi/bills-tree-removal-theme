<?php

/**
 * Theme bootstrap file.
 */

if (! defined('ABSPATH')) {
    exit;
}

define('BTR_THEME_VERSION', '1.0.0');
define('BTR_THEME_DIR', trailingslashit(get_template_directory()));
define('BTR_THEME_URI', trailingslashit(get_template_directory_uri()));

// Load theme files.
require_once BTR_THEME_DIR . 'inc/helpers.php';
require_once BTR_THEME_DIR . 'inc/setup.php';
require_once BTR_THEME_DIR . 'inc/enqueue.php';
require_once BTR_THEME_DIR . 'inc/performance.php';
require_once BTR_THEME_DIR . 'inc/ghls.php';
