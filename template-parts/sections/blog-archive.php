<?php

/**
 * Blog Archive Section
 * Location: /template-parts/sections/blog-archive.php
 * Used for: blog posts page, archives, category, tag, search
 */
if (!defined('ABSPATH')) exit;

/**
 * Dynamic empty-state copy
 */
function btr_blog_empty_state_copy(): array
{
    $title = 'No posts yet';
    $text  = 'We’re preparing helpful tree care tips and updates. Please check back soon — or reach out if you need help today.';

    if (is_search()) {
        $q = trim(get_search_query());
        $title = ($q !== '') ? sprintf('No results found for “%s”', esc_html($q)) : 'No results found';
        $text  = 'Try a different keyword, or browse categories to find what you need.';
        return [$title, $text];
    }

    if (is_category()) {
        $title = 'No posts in this category yet';
        $text  = 'We’ll be adding new articles here soon. In the meantime, you can search or explore other categories.';
        return [$title, $text];
    }

    if (is_tag()) {
        $title = 'No posts with this tag yet';
        $text  = 'We’ll be adding new articles here soon. In the meantime, you can search or explore other tags.';
        return [$title, $text];
    }

    if (is_archive()) {
        $title = 'No posts available';
        $text  = 'Please check back soon, or use the search to find something else.';
        return [$title, $text];
    }

    return [$title, $text];
}

// Sidebar CTA content
$cta_kicker   = 'NEED HELP FAST?';
$cta_title    = 'Call (585) 460-3501';
$cta_btn_text = 'Get a Free Estimate';
$cta_btn_url  = home_url('/contact-us/');

// Icons
$theme_uri     = get_template_directory_uri();
$icon_search   = $theme_uri . '/assets/icons/search.svg';
$icon_calendar = $theme_uri . '/assets/icons/calendar.svg';
?>

<section class="btr-blog btr-section" aria-label="Blog archive">
    <div class="btr-container">

        <div class="btr-blog__layout">

            <!-- LEFT: posts -->
            <main class="btr-blog__main" id="primary" aria-label="Articles">

                <?php if (have_posts()) : ?>
                    <div class="btr-blog__grid" aria-label="Post cards">
                        <?php
                        $i = 0;
                        while (have_posts()) : the_post();
                            $post_id = get_the_ID();

                            // Category badge (first category)
                            $cats = get_the_category($post_id);
                            $cat_name = '';
                            $cat_url  = '';

                            if (!empty($cats) && !is_wp_error($cats)) {
                                $first_cat = $cats[0];

                                if (!empty($first_cat->term_id)) {
                                    $cat_name = $first_cat->name;
                                    $cat_url  = get_category_link($first_cat->term_id);
                                }
                            }

                            // Use modified date (update date)
                            $date = get_the_modified_date('M j, Y', $post_id);

                            // Excerpt
                            $raw_excerpt = get_the_excerpt($post_id);
                            $excerpt = wp_trim_words(wp_strip_all_tags($raw_excerpt), 22, '…');

                            // Featured image
                            $thumb_id = get_post_thumbnail_id($post_id);

                            // Performance: first card image eager/high on the main blog page only (page 1)
                            $is_first_card = ($i === 0 && !is_paged() && is_home());
                            $img_loading   = $is_first_card ? 'eager' : 'lazy';
                            $img_fetchprio = $is_first_card ? 'high' : 'low';
                        ?>

                            <article class="btr-postcard" aria-label="<?php echo esc_attr(get_the_title($post_id)); ?>">

                                <!-- MEDIA (no nested links) -->
                                <div class="btr-postcard__media">

                                    <!-- Category badge (clickable) -->
                                    <?php if ($cat_name && $cat_url) : ?>
                                        <a class="btr-postcard__cat" href="<?php echo esc_url($cat_url); ?>">
                                            <?php echo esc_html($cat_name); ?>
                                        </a>
                                    <?php endif; ?>

                                    <!-- Image link -->
                                    <a class="btr-postcard__imglink" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(get_the_title($post_id)); ?>">
                                        <?php if ($thumb_id) : ?>
                                            <div class="btr-postcard__imgwrap">
                                                <?php
                                                // Use your registered blog card hard-crop size (example: btr_blog_card)
                                                // If not registered yet, change 'btr_blog_card' to 'large'
                                                echo wp_get_attachment_image(
                                                    $thumb_id,
                                                    'btr_blog_card',
                                                    false,
                                                    [
                                                        'class'         => 'btr-postcard__img',
                                                        'loading'       => $img_loading,
                                                        'fetchpriority' => $img_fetchprio,
                                                        'decoding'      => 'async',
                                                    ]
                                                );
                                                ?>
                                            </div>
                                        <?php else : ?>
                                            <div class="btr-postcard__imgwrap btr-postcard__imgwrap--placeholder"></div>
                                        <?php endif; ?>
                                    </a>

                                </div>

                                <div class="btr-postcard__body">

                                    <div class="btr-postcard__meta">
                                        <span class="btr-postcard__date">
                                            <img
                                                class="btr-postcard__metaico"
                                                src="<?php echo esc_url($icon_calendar); ?>"
                                                width="16"
                                                height="16"
                                                alt=""
                                                aria-hidden="true">
                                            <?php echo esc_html($date); ?>
                                        </span>
                                    </div>

                                    <h2 class="btr-postcard__title">
                                        <a class="btr-postcard__titlelink" href="<?php the_permalink(); ?>">
                                            <?php the_title(); ?>
                                        </a>
                                    </h2>

                                    <?php if ($excerpt) : ?>
                                        <p class="btr-postcard__excerpt"><?php echo esc_html($excerpt); ?></p>
                                    <?php endif; ?>

                                    <a class="btr-postcard__read" href="<?php the_permalink(); ?>">
                                        Read Article
                                        <span class="btr-postcard__arrow" aria-hidden="true">→</span>
                                    </a>

                                </div>
                            </article>

                        <?php
                            $i++;
                        endwhile;
                        ?>
                    </div>

                    <!-- Pagination -->
                    <div class="btr-blog__pagination" aria-label="Pagination">
                        <?php
                        echo paginate_links([
                            'prev_text' => 'Previous',
                            'next_text' => 'Next',
                            'type'      => 'list',
                        ]);
                        ?>
                    </div>

                <?php else : ?>

                    <?php [$empty_title, $empty_text] = btr_blog_empty_state_copy(); ?>

                    <div class="btr-blog-empty" role="status" aria-live="polite">
                        <div class="btr-blog-empty__card">

                            <h2 class="btr-blog-empty__title"><?php echo esc_html($empty_title); ?></h2>
                            <p class="btr-blog-empty__text"><?php echo esc_html($empty_text); ?></p>

                            <div class="btr-blog-empty__actions">
                                <a class="btr-btn btr-btn--primary" href="<?php echo esc_url(home_url('/contact-us/')); ?>">
                                    Contact Us
                                </a>
                                <a class="btr-btn btr-btn--outline" href="<?php echo esc_url(home_url('/services/')); ?>">
                                    View Services
                                </a>
                            </div>

                            <a class="btr-blog-empty__link" href="<?php echo esc_url(home_url('/')); ?>">
                                ← Back to Home
                            </a>
                        </div>
                    </div>

                <?php endif; ?>

            </main>

            <!-- RIGHT: sidebar -->
            <aside class="btr-blog__sidebar" aria-label="Sidebar">

                <!-- Search -->
                <div class="btr-sidecard">
                    <div class="btr-sidecard__title">Search</div>

                    <form class="btr-searchform" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
                        <label class="screen-reader-text" for="btr-searchform-input">Search</label>

                        <input
                            id="btr-searchform-input"
                            class="btr-searchform__input"
                            type="search"
                            name="s"
                            placeholder="Search articles…"
                            value="<?php echo esc_attr(get_search_query()); ?>">

                        <button class="btr-searchform__btn" type="submit" aria-label="Search">
                            <img
                                class="btr-searchform__ico"
                                src="<?php echo esc_url($icon_search); ?>"
                                width="18"
                                height="18"
                                alt=""
                                aria-hidden="true">
                        </button>
                    </form>
                </div>

                <!-- Categories -->
                <div class="btr-sidecard">
                    <div class="btr-sidecard__title">Categories</div>

                    <ul class="btr-catlist" aria-label="Categories list">
                        <?php
                        wp_list_categories([
                            'title_li'   => '',
                            'show_count' => false,
                            'hide_empty' => false,
                        ]);
                        ?>
                    </ul>
                </div>

                <!-- CTA -->
                <div class="btr-ctacard" aria-label="Quick contact">
                    <div class="btr-ctacard__kicker"><?php echo esc_html($cta_kicker); ?></div>
                    <div class="btr-ctacard__title"><?php echo esc_html($cta_title); ?></div>

                    <a class="btr-btn btr-btn--primary" href="<?php echo esc_url($cta_btn_url); ?>">
                        <?php echo esc_html($cta_btn_text); ?>
                    </a>
                </div>

            </aside>

        </div>
    </div>
</section>