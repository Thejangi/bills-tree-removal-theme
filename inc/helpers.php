<?php

/**
 * Helper utilities.
 */

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Load an inline SVG icon from /assets/img/icons/.
 * Usage: echo btr_icon('search', 'btr-icon');
 */
function btr_icon($name, $class = '')
{

    $path = BTR_THEME_DIR . 'assets/icons/' . $name . '.svg';

    if (! file_exists($path)) {
        return '';
    }

    $svg = file_get_contents($path); // phpcs:ignore WordPressVIPMinimum.Performance.FetchingRemoteData.FileGetContents

    if (! $svg) {
        return '';
    }

    /**
     * Force SVG to follow CSS currentColor (fixes “invisible” icons on dark footer).
     * - Replace hard-coded hex fills/strokes with currentColor
     * - Also fix inline style fill/stroke hex if present
     */
    $svg = preg_replace('/fill=\"#[^\"]+\"/i', 'fill="currentColor"', $svg);
    $svg = preg_replace('/stroke=\"#[^\"]+\"/i', 'stroke="currentColor"', $svg);

    // Replace inline style declarations like style="...fill:#000...; stroke:#000..."
    $svg = preg_replace('/style=\"([^\"]*)fill:\s*#[0-9a-fA-F]{3,6}([^"]*)\"/i', 'style="$1fill:currentColor$2"', $svg);
    $svg = preg_replace('/style=\"([^\"]*)stroke:\s*#[0-9a-fA-F]{3,6}([^"]*)\"/i', 'style="$1stroke:currentColor$2"', $svg);

    // Also replace named colors like fill="black" / stroke="black" and rgb(...) values.
    $svg = preg_replace('/\bfill=\"(black|rgb\([^\"]+\))\"/i', 'fill="currentColor"', $svg);
    $svg = preg_replace('/\bstroke=\"(black|rgb\([^\"]+\))\"/i', 'stroke="currentColor"', $svg);

    // Replace CSS inside <style> blocks or inline style fragments: fill:black; stroke:black; fill:#000; etc.
    $svg = preg_replace('/(fill|stroke)\s*:\s*(black|#[0-9a-fA-F]{3,6}|rgb\([^)]+\))/i', '$1:currentColor', $svg);

    // Add class to root <svg> (merge if class already exists).
    if ($class) {
        if (preg_match('/<svg[^>]*class=\"/i', $svg)) {
            $svg = preg_replace(
                '/<svg([^>]*)class=\"([^\"]*)\"/i',
                '<svg$1class="' . esc_attr($class) . ' $2"',
                $svg,
                1
            );
        } else {
            $svg = preg_replace(
                '/<svg\b/i',
                '<svg class="' . esc_attr($class) . '"',
                $svg,
                1
            );
        }
    }

    return $svg;
}
