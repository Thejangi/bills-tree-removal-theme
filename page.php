<?php

/**
 * The template for displaying all default Pages
 * (Privacy Policy, Terms, any normal WordPress Page)
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main id="main-content" class="site-main">

    <?php
    // Reuse the same hero used in other pages (breadcrumb + title)
    get_template_part('template-parts/sections/page-hero');
    ?>

    <section class="btr-page btr-section" aria-label="Page content">
        <div class="btr-container">
            <div class="btr-page__wrap btr-prose">
                <?php
                if (have_posts()) :
                    while (have_posts()) :
                        the_post();
                        the_content();

                        // page pagination
                        wp_link_pages([
                            'before' => '<div class="btr-page__links">',
                            'after'  => '</div>',
                        ]);
                    endwhile;
                endif;
                ?>
            </div>
        </div>
    </section>

</main>

<?php
get_footer();
