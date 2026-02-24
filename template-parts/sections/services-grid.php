<?php
if (! defined('ABSPATH')) {
    exit;
}

$services = new WP_Query([
    'post_type'      => 'service',
    'posts_per_page' => 3,
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
]);

$services_url = home_url('services'); // /services/

// Upload icons with these names to /assets/icons/
$icon_map = [
    'tree-trimming-rochester-ny'  => 'axe',
    'tree-removal-rochester-ny'   => 'tree',
    'stump-grinding-service-rochester-ny' => 'stump',
];
?>

<section class="btr-section" aria-label="Services">
    <div class="btr-container">

        <div class="btr-services__head btr-services__head--center">
            <p class="btr-kicker">Services</p>
            <h2>Professional Tree Services We Offer</h2>
        </div>

        <div class="btr-services__grid">
            <?php if ($services->have_posts()) : ?>
                <?php while ($services->have_posts()) : $services->the_post(); ?>
                    <?php
                    $slug = get_post_field('post_name', get_the_ID());
                    $icon = $icon_map[$slug] ?? '';
                    ?>

                    <a class="btr-servicecard" href="<?php the_permalink(); ?>">
                        <div class="btr-servicecard__inner">

                            <?php if ($icon) : ?>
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

        <div class="btr-services__bottom">
            <a class="btr-btn" href="<?php echo esc_url($services_url); ?>">
                View All Services
            </a>
        </div>

    </div>
</section>