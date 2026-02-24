<?php

/**
 * Theme setup: supports, menus, CPTs, meta boxes.
 */

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Theme base supports + menus
 */
function btr_theme_setup()
{

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        )
    );

    register_nav_menus(
        array(
            'primary' => __('Primary Menu', 'bills-tree-removal'),
            'footer'  => __('Footer Menu', 'bills-tree-removal'),
        )
    );

    add_theme_support('post-thumbnails');

    /**
     * Blog images (performance + consistent UI)
     * Hard crop + top-center focus.
     */
    add_image_size('btr_blog_card', 960, 600, ['center', 'top']);       // /blog cards (2-col grid), 8:5 hard crop (top-center)
    add_image_size('btr_blog_featured', 1280, 720, ['center', 'top']);  // single post featured image, 16:9 hard crop (top-center)

    // make these selectable in Media modal
    add_filter('image_size_names_choose', function ($sizes) {
        return array_merge($sizes, [
            'btr_blog_card'     => __('BTR Blog Card (960x600)', 'btr'),
            'btr_blog_featured' => __('BTR Blog Featured (1280x720)', 'btr'),
        ]);
    });
}
add_action('after_setup_theme', 'btr_theme_setup');


/**
 * Register Service CPT
 * Archive: /services/
 * Single: root-level via custom rewrites
 */
function btr_register_service_cpt()
{

    register_post_type(
        'service',
        array(
            'labels' => array(
                'name'          => __('Services', 'bills-tree-removal'),
                'singular_name' => __('Service', 'bills-tree-removal'),
                'menu_name'     => __('Services', 'bills-tree-removal'),
            ),
            'public'       => true,
            'show_in_rest' => true,

            // archive at /services/
            'has_archive'  => 'services',

            // we handle single rewrites ourselves
            'rewrite'      => false,

            // excerpt used on cards, plus ordering
            'supports'     => array('title', 'editor', 'excerpt', 'thumbnail', 'page-attributes'),

            'menu_position' => 20,
            'menu_icon'    => 'dashicons-hammer',
        )
    );
}
add_action('init', 'btr_register_service_cpt');


/**
 * Store all published service slugs in an option (performance-friendly).
 */
function btr_update_service_slugs_cache()
{

    $ids = get_posts(array(
        'post_type'      => 'service',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'fields'         => 'ids',
        'no_found_rows'  => true,
    ));

    $slugs = array();

    foreach ($ids as $id) {
        $slug = get_post_field('post_name', $id);
        if ($slug) {
            $slugs[] = $slug;
        }
    }

    update_option('btr_service_slugs', $slugs, false);
}

/**
 * Flag rewrite flush after saving a service (so you don’t do it manually).
 */
function btr_service_flag_flush_on_save($post_id, $post, $update)
{

    if (wp_is_post_revision($post_id)) return;
    if (! $post || $post->post_type !== 'service') return;

    // update cached slugs and flag flush
    btr_update_service_slugs_cache();
    update_option('btr_flush_rewrite', 1, false);
}
add_action('save_post', 'btr_service_flag_flush_on_save', 10, 3);

function btr_flush_rewrite_on_admin_init()
{
    if (! is_admin()) return;

    if (get_option('btr_flush_rewrite')) {
        flush_rewrite_rules(false);
        delete_option('btr_flush_rewrite');
    }
}
add_action('admin_init', 'btr_flush_rewrite_on_admin_init');


/**
 * Custom rewrite rules:
 * - /services/ archive
 * - /{service-slug}/ singles (only cached slugs)
 */
function btr_service_custom_rewrites()
{

    // Archive
    add_rewrite_rule('^services/?$', 'index.php?post_type=service', 'top');
    add_rewrite_rule('^services/page/([0-9]{1,})/?$', 'index.php?post_type=service&paged=$matches[1]', 'top');

    $slugs = get_option('btr_service_slugs', array());

    // If cache empty (first run), build once.
    if (empty($slugs) && is_admin()) {
        btr_update_service_slugs_cache();
        $slugs = get_option('btr_service_slugs', array());
    }

    if (is_array($slugs)) {
        foreach ($slugs as $slug) {
            $slug = trim((string) $slug);
            if ($slug !== '') {
                add_rewrite_rule('^' . preg_quote($slug, '/') . '/?$', 'index.php?post_type=service&name=' . $slug, 'top');
            }
        }
    }
}
add_action('init', 'btr_service_custom_rewrites', 20);


/**
 * Force service permalinks to root-level: /{slug}/
 */
function btr_service_post_type_link($permalink, $post)
{
    if (isset($post->post_type) && $post->post_type === 'service') {
        return home_url('/' . $post->post_name . '/');
    }
    return $permalink;
}
add_filter('post_type_link', 'btr_service_post_type_link', 10, 2);


/**
 * Plugin-free meta box UI for Services (so you don’t need hidden “Custom Fields” panel)
 */
function btr_service_add_metaboxes()
{
    add_meta_box(
        'btr_service_fields',
        __('Service Page Fields', 'bills-tree-removal'),
        'btr_service_metabox_render',
        'service',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'btr_service_add_metaboxes');

function btr_service_metabox_render($post)
{

    wp_nonce_field('btr_service_save', 'btr_service_nonce');

    $fields = array(
        'btr_service_overview_h2'     => 'Service Overview H2 (e.g., Tree Removal Service in Rochester, NY)',
        'btr_service_overview'        => 'Overview (intro paragraphs) - used on single page (not excerpt)',
        'btr_service_offers_h2'       => 'What This Service Offers H2 (per service)',
        'btr_service_offers_p'        => 'What This Service Offers paragraph (per service)',
        'btr_service_offers_list'     => 'Our Tree Services Include (one per line)',
        'btr_service_why_h2'          => 'Why Choose section H2 (per service)',
        'btr_service_why_p'           => 'Why Choose section paragraph (per service)',
        'btr_service_why_h4'          => 'Why Choose Us subheading (optional)',
        'btr_service_why_list'        => 'Why Choose Us (one per line)',
        'btr_service_testimonials'    => 'Testimonials (one quote per line)',
        'btr_service_faq'             => 'FAQ (Q:/A: format)',
        'btr_service_sidebar_snippet' => 'Sidebar snippet (1 - 2 lines for “Other Services”)',
    );

    echo '<p style="margin:0 0 10px;color:#6B7280;">Excerpt is used for cards/grids. These fields power the single service page + sidebar.</p>';

    foreach ($fields as $key => $label) {
        $val = get_post_meta($post->ID, $key, true);
        $val = is_string($val) ? $val : '';

        echo '<p style="margin:16px 0 6px;font-weight:700;">' . esc_html($label) . '</p>';
        echo '<textarea style="width:100%;min-height:90px;" name="' . esc_attr($key) . '">' . esc_textarea($val) . '</textarea>';
    }
}

function btr_service_save_metabox($post_id)
{

    if (! isset($_POST['btr_service_nonce']) || ! wp_verify_nonce($_POST['btr_service_nonce'], 'btr_service_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (! current_user_can('edit_post', $post_id)) return;

    $keys = array(
        'btr_service_overview_h2',
        'btr_service_overview',
        'btr_service_offers_h2',
        'btr_service_offers_list',
        'btr_service_offers_p',
        'btr_service_why_h2',
        'btr_service_why_p',
        'btr_service_why_h4',
        'btr_service_why_list',
        'btr_service_testimonials',
        'btr_service_faq',
        'btr_service_sidebar_snippet',
    );

    foreach ($keys as $k) {
        if (isset($_POST[$k])) {
            $val = trim((string) $_POST[$k]);

            // Allow basic formatting for overview only, strict for others
            if ($k === 'btr_service_overview') {
                update_post_meta($post_id, $k, wp_kses_post($val));
            } else {
                update_post_meta($post_id, $k, sanitize_textarea_field($val));
            }
        }
    }
}
add_action('save_post_service', 'btr_service_save_metabox');


