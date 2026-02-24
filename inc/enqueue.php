<?php
if (!defined('ABSPATH')) exit;

/**
 * Enqueue theme assets
 */
add_action('wp_enqueue_scripts', function () {

    // Decide min vs dev
    $use_min = (!defined('WP_DEBUG') || WP_DEBUG === false);

    // Paths (relative to theme root)
    $css_min = 'assets/dist/main.min.css';
    $js_min  = 'assets/dist/main.min.js';

    $css_dev = 'assets/css/main.css';
    $js_dev  = 'assets/js/main.js';

    // Pick best available files
    $css_rel = ($use_min && file_exists(BTR_THEME_DIR . $css_min)) ? $css_min : $css_dev;
    $js_rel  = ($use_min && file_exists(BTR_THEME_DIR . $js_min))  ? $js_min  : $js_dev;

    // Versions from filemtime (best cache-busting)
    $css_ver = file_exists(BTR_THEME_DIR . $css_rel) ? filemtime(BTR_THEME_DIR . $css_rel) : BTR_THEME_VERSION;
    $js_ver  = file_exists(BTR_THEME_DIR . $js_rel)  ? filemtime(BTR_THEME_DIR . $js_rel)  : BTR_THEME_VERSION;

    // CSS
    wp_enqueue_style(
        'btr-main',
        BTR_THEME_URI . $css_rel,
        [],
        $css_ver
    );

    // JS (in footer)
    wp_enqueue_script(
        'btr-main',
        BTR_THEME_URI . $js_rel,
        [],
        $js_ver,
        true
    );

    // Defer main JS (good for performance). Remove if any dependency breaks.
    if (function_exists('wp_script_add_data')) {
        wp_script_add_data('btr-main', 'defer', true);
    }
});
