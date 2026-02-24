<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Page Hero
 * - Correct titles + breadcrumbs for:
 *   - Blog index (/blog/ posts page): Home > Blog, H1 = Blog page title
 *   - Single post: Home > Blog > Post title, H1 = Post title
 *   - Category/Tag archives: Home > Blog > Term, H1 = Term
 *   - Search: Home > Search, H1 = Search
 *   - Pages: Home > Page title, H1 = Page title
 *   - Services CPT (optional): Home > Services > Title, H1 = Title
 */

$opts = get_query_var('btr_hero');
$opts = is_array($opts) ? $opts : [];

$show_breadcrumbs = array_key_exists('breadcrumbs', $opts) ? (bool) $opts['breadcrumbs'] : true;

// Blog base (Posts page)
$posts_page_id    = (int) get_option('page_for_posts');
$blog_label       = $posts_page_id ? get_the_title($posts_page_id) : 'Blog';
$blog_url         = $posts_page_id ? get_permalink($posts_page_id) : home_url('/');

// Services base (CPT archive)
$services_label   = 'Services';
$services_url     = function_exists('get_post_type_archive_link') ? get_post_type_archive_link('service') : home_url('/services/');

// ---- Title (H1) ----
if (!empty($opts['title'])) {
    $title = (string) $opts['title'];
} elseif (is_home() && !is_front_page()) {
    // Blog posts index (/blog/)
    $title = $blog_label;
} elseif (is_singular('post')) {
    $title = get_the_title();
} elseif (is_category() || is_tag()) {
    $title = single_term_title('', false);
} elseif (is_search()) {
    $title = 'Search';
} elseif (is_post_type_archive()) {
    $title = wp_strip_all_tags(get_the_archive_title());
} elseif (is_archive()) {
    $title = wp_strip_all_tags(get_the_archive_title());
} else {
    // Pages + anything else singular
    $title = get_the_title();
}

// ---- Breadcrumbs ----
$crumbs = [];
$crumbs[] = [
    'label' => 'Home',
    'url'   => home_url('/'),
];

// Blog contexts: add Blog crumb base
if ((is_home() && !is_front_page()) || is_singular('post') || is_category() || is_tag()) {

    // If we are on the Blog index, Blog is current (no link)
    if (is_home() && !is_front_page()) {
        $crumbs[] = [
            'label'   => $blog_label,
            'current' => true,
        ];
    } else {
        $crumbs[] = [
            'label' => $blog_label,
            'url'   => $blog_url,
        ];

        // Current term/post title
        $crumbs[] = [
            'label'   => $title,
            'current' => true,
        ];
    }

    // Services contexts (optional, but keeps your CPT clean)
} elseif (is_singular('service')) {

    $crumbs[] = [
        'label' => $services_label,
        'url'   => $services_url ? $services_url : home_url('/services/'),
    ];

    $crumbs[] = [
        'label'   => $title,
        'current' => true,
    ];
} elseif (is_post_type_archive('service')) {

    $crumbs[] = [
        'label'   => $services_label,
        'current' => true,
    ];

    // Search (no Blog crumb needed unless you want it)
} elseif (is_search()) {

    $crumbs[] = [
        'label'   => 'Search',
        'current' => true,
    ];

    // Generic archives (date/author)
} elseif (is_archive()) {

    $crumbs[] = [
        'label'   => $title,
        'current' => true,
    ];

    // Normal pages
} else {

    $crumbs[] = [
        'label'   => $title,
        'current' => true,
    ];
}
?>

<section class="btr-pagehero" aria-label="Page hero">
    <div class="btr-container">
        <div class="btr-pagehero__inner">

            <?php if ($show_breadcrumbs && !empty($crumbs)) : ?>
                <nav class="btr-pagehero__crumbs" aria-label="Breadcrumb">
                    <?php foreach ($crumbs as $i => $c) : ?>
                        <?php
                        $is_last = ($i === count($crumbs) - 1);
                        $is_current = !empty($c['current']) || $is_last;
                        ?>

                        <?php if (!empty($c['url']) && !$is_current) : ?>
                            <a class="btr-pagehero__crumb" href="<?php echo esc_url($c['url']); ?>">
                                <?php echo esc_html($c['label']); ?>
                            </a>
                        <?php else : ?>
                            <span class="btr-pagehero__current" aria-current="page">
                                <?php echo esc_html($c['label']); ?>
                            </span>
                        <?php endif; ?>

                        <?php if (!$is_last) : ?>
                            <span class="btr-pagehero__sep" aria-hidden="true">
                                <?php echo btr_icon('chevron-right', 'btr-icon'); ?>
                            </span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </nav>
            <?php endif; ?>

            <h1 class="btr-pagehero__title"><?php echo esc_html($title); ?></h1>

        </div>
    </div>
</section>