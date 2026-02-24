<?php
if (! defined('ABSPATH')) {
    exit;
}
?>

<header class="btr-header" id="site-header">
    <div class="btr-container">
        <div class="btr-header__row">

            <!-- Logo -->
            <a class="btr-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Bills Tree Removal - Home">
                <img class="btr-logo__img" src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/brand/logo.svg'); ?>" alt="Bills Tree Removal">
            </a>

            <!-- Desktop nav -->
            <nav class="btr-nav-wrap" aria-label="Primary">
                <?php
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'btr-nav',
                    'fallback_cb'    => '__return_false',
                    'depth'          => 2,
                ]);
                ?>
            </nav>

            <!-- Desktop right -->
            <div class="btr-right">
                <button class="btr-search" type="button" aria-label="Open search" data-btr-hsearch-open>
                    <?php echo btr_icon('search', 'btr-icon'); ?>
                </button>

                <div class="btr-emergency">
                    <span class="btr-emergency__label">24/7 Emergency Service</span>
                    <a class="btr-emergency__phone" href="tel:+15854603501">(585) 460-3501</a>
                </div>

                <a class="btr-cta" href="tel:+15854603501">Call Now</a>
            </div>

            <!-- Mobile actions -->
            <div class="btr-mobile-actions">
                <a class="btr-mobile-call" href="tel:+15854603501" aria-label="Call Bills Tree Removal">
                    <?php echo btr_icon('phone', 'btr-icon'); ?>
                </a>

                <button class="btr-mobile-toggle" id="btr-menu-toggle" type="button" aria-expanded="false" aria-label="Open menu">
                    <span class="btr-ico btr-ico--menu"><?php echo btr_icon('menu', 'btr-icon'); ?></span>
                    <span class="btr-ico btr-ico--close"><?php echo btr_icon('close', 'btr-icon'); ?></span>
                </button>
            </div>

        </div>
    </div>

    <!-- Mobile menu panel -->
    <div class="btr-mobile-panel" id="btr-mobile-panel" aria-hidden="true">
        <div class="btr-mobile-panel__inner btr-container">
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'btr-mobile-nav',
                'fallback_cb'    => '__return_false',
                'depth'          => 2,
            ]);
            ?>

            <div class="btr-mobile-cta">
                <a class="btr-mobile-quote" href="<?php echo esc_url(home_url('/contact/')); ?>">Get Free Quote</a>
                <a class="btr-mobile-calltext" href="tel:+15854603501">
                    <?php echo btr_icon('phone', 'btr-icon'); ?>
                    <span>Call (585) 460-3501</span>
                </a>
            </div>
        </div>
    </div>
</header>