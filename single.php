<?php
get_header();

if (have_posts()) : while (have_posts()) : the_post();
        $post_id = get_the_ID();

        // Primary category (first)
        $cats = get_the_category($post_id);
        $cat_name = '';
        $cat_url  = '';
        if (!empty($cats) && !is_wp_error($cats)) {
            $cat_name = !empty($cats[0]->name) ? $cats[0]->name : '';
            $cat_url  = !empty($cats[0]->term_id) ? get_category_link($cats[0]->term_id) : '';
        }

        // Use modified date (update date)
        $date = get_the_modified_date('M j, Y', $post_id);
        $author_name = get_the_author();

        // Global CTA (defaults; easy to change later)
        $cta_title = apply_filters('btr_blog_cta_title', 'Worried about a tree?');
        $cta_text  = apply_filters('btr_blog_cta_text', 'Don’t wait until the next storm. Our certified arborists can provide a free safety assessment of your property.');
        $cta_btn   = apply_filters('btr_blog_cta_button', 'Schedule Assessment');
        $cta_url   = apply_filters('btr_blog_cta_url', home_url('/contact-us/'));
?>

        <main id="main-content">

            <!-- Post Hero -->
            <header class="btr-posthero">
                <div class="btr-posthero__media">
                    <?php if (has_post_thumbnail($post_id)) : ?>
                        <?php
                        echo get_the_post_thumbnail(
                            $post_id,
                            'btr_blog_hero',
                            array(
                                'class' => 'btr-posthero__img',
                                'loading' => 'eager',
                                'fetchpriority' => 'high',
                                'decoding' => 'async',
                                'alt' => esc_attr(get_the_title($post_id)),
                            )
                        );
                        ?>
                    <?php else : ?>
                        <div class="btr-posthero__placeholder" aria-hidden="true"></div>
                    <?php endif; ?>

                    <div class="btr-posthero__overlay" aria-hidden="true"></div>
                </div>

                <div class="btr-posthero__inner btr-container">
                    <div class="btr-posthero__meta">

                        <?php if ($cat_name) : ?>
                            <?php if ($cat_url) : ?>
                                <a class="btr-posthero__cat" href="<?php echo esc_url($cat_url); ?>"><?php echo esc_html($cat_name); ?></a>
                            <?php else : ?>
                                <span class="btr-posthero__cat"><?php echo esc_html($cat_name); ?></span>
                            <?php endif; ?>
                        <?php endif; ?>

                        <span class="btr-posthero__metaitem">
                            <span class="btr-posthero__ico" aria-hidden="true"><?php echo btr_icon('calendar', 'btr-icon'); ?></span>
                            <?php echo esc_html($date); ?>
                        </span>

                        <span class="btr-posthero__metaitem">
                            <span class="btr-posthero__ico" aria-hidden="true"><?php echo btr_icon('user', 'btr-icon'); ?></span>
                            <?php echo esc_html($author_name); ?>
                        </span>
                    </div>

                    <h1 class="btr-posthero__title"><?php the_title(); ?></h1>
                </div>
            </header>

            <!-- Content -->
            <section class="btr-section btr-post">
                <div class="btr-container">
                    <article class="btr-post__content">
                        <?php the_content(); ?>
                    </article>

                    <hr class="btr-post__hr">

                    <!-- CTA -->
                    <div class="btr-postcta">
                        <h3 class="btr-postcta__title"><?php echo esc_html($cta_title); ?></h3>
                        <p class="btr-postcta__text"><?php echo esc_html($cta_text); ?></p>
                        <a class="btr-btn btr-btn--primary" href="<?php echo esc_url($cta_url); ?>"><?php echo esc_html($cta_btn); ?></a>
                    </div>

                    <hr class="btr-post__hr">

                    <!-- Tags -->
                    <?php
                    $tags = get_the_tags($post_id);
                    if ($tags && !is_wp_error($tags)) :
                    ?>
                        <div class="btr-posttags">
                            <div class="btr-posttags__head">
                                <span class="btr-posttags__ico" aria-hidden="true">
                                    <?php echo btr_icon('tag', 'btr-icon'); ?>
                                </span>
                                <span class="btr-posttags__label">Tags:</span>
                            </div>

                            <div class="btr-posttags__list">
                                <?php foreach ($tags as $tag) : ?>
                                    <a class="btr-posttags__tag" href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>">
                                        <?php echo esc_html($tag->name); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>
            </section>

        </main>

<?php
    endwhile;
endif;

get_footer();
