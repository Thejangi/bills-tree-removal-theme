<?php
if (! defined('ABSPATH')) {
    exit;
}

$paged = max(1, (int) get_query_var('paged'));

$q = new WP_Query([
    'post_type'      => 'service',
    'post_status'    => 'publish',
    'posts_per_page' => 9,          // future ready
    'paged'          => $paged,
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
]);
?>

<section class="btr-services-archive" aria-label="All services">
    <div class="btr-container">

        <div class="btr-services__grid">
            <?php if ($q->have_posts()) : ?>
                <?php while ($q->have_posts()) : $q->the_post(); ?>
                    <a class="btr-servicecard" href="<?php the_permalink(); ?>">
                        <div class="btr-servicecard__inner">

                            <?php
                            // Optional: show the same icon style if your CSS supports it
                            $slug = get_post_field('post_name', get_the_ID());
                            $icon_map = [
                                'tree-trimming-rochester-ny'  => 'axe',
                                'tree-removal-rochester-ny'   => 'tree',
                                'stump-grinding-service-rochester-ny' => 'stump',
                            ];
                            $icon = $icon_map[$slug] ?? '';
                            if ($icon) :
                            ?>
                                <div class="btr-servicecard__icon" aria-hidden="true">
                                    <?php echo btr_icon($icon, 'btr-icon'); ?>
                                </div>
                            <?php endif; ?>

                            <h3 class="btr-servicecard__title"><?php the_title(); ?></h3>

                            <p class="btr-servicecard__excerpt">
                                <?php
                                $ex = get_the_excerpt();
                                echo esc_html($ex ? $ex : wp_trim_words(strip_shortcodes(get_the_content()), 22));
                                ?>
                            </p>

                            <span class="btr-servicecard__link">
                                <span>Learn More</span>
                                <span class="btr-servicecard__linkico" aria-hidden="true">
                                    <?php echo btr_icon('arrow-right', 'btr-icon'); ?>
                                </span>
                            </span>

                        </div>
                    </a>
                <?php endwhile;
                wp_reset_postdata(); ?>
            <?php else : ?>
                <p>No services found.</p>
            <?php endif; ?>
        </div>

        <?php
        $links = paginate_links([
            'total'   => (int) $q->max_num_pages,
            'current' => $paged,
            'type'    => 'list',
            'prev_text' => 'Prev',
            'next_text' => 'Next',
        ]);
        if ($links) :
        ?>
            <nav class="btr-pagination" aria-label="Services pagination">
                <?php echo $links; ?>
            </nav>
        <?php endif; ?>

    </div>
</section>