<?php

/**
 * Performance helpers: preload LCP image + critical fonts.
 */

if (! defined('ABSPATH')) {
    exit;
}

function btr_preload_critical_assets()
{

    // Only preload on the front page (Home).
    if (! is_front_page()) {
        return;
    }

    $theme_uri = get_template_directory_uri();

    // HERO (first slide)
    $hero_1920 = $theme_uri . '/assets/img/home/hero-section/slide-1-1920.webp';
    $hero_1280 = $theme_uri . '/assets/img/home/hero-section/slide-1-1280.webp';
    $hero_768  = $theme_uri . '/assets/img/home/hero-section/slide-1-768.webp';

    // Preload hero with srcset so browser can pick correct size early.
    echo '<link rel="preload" as="image" href="' . esc_url($hero_1280) . '" fetchpriority="high" imagesrcset="' . esc_attr($hero_768) . ' 768w, ' . esc_attr($hero_1280) . ' 1280w, ' . esc_attr($hero_1920) . ' 1920w" imagesizes="100vw">' . "\n";

    // Fonts — preload only what is needed above the fold.
    $poppins_bold = $theme_uri . '/assets/fonts/Poppins-Bold.woff2';
    $inter_reg    = $theme_uri . '/assets/fonts/Inter-Regular.woff2';

    echo '<link rel="preload" href="' . esc_url($poppins_bold) . '" as="font" type="font/woff2" crossorigin>' . "\n";
    echo '<link rel="preload" href="' . esc_url($inter_reg) . '" as="font" type="font/woff2" crossorigin>' . "\n";
}
add_action('wp_head', 'btr_preload_critical_assets', 1);
