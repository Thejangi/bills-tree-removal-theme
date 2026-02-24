<?php

/**
 * Footer (Magic Patterns style)
 */

if (! defined('ABSPATH')) {
    exit;
}

$privacy_page = get_page_by_path('privacy-policy');
$terms_page   = get_page_by_path('terms-and-conditions');

$privacy_url = $privacy_page ? get_permalink($privacy_page) : home_url('/privacy-and-policy/');
$terms_url   = $terms_page ? get_permalink($terms_page) : home_url('/terms-and-conditions/');

?>

<footer class="btr-footer">
    <div class="btr-container">
        <div class="btr-footer__grid">

            <!-- Brand -->
            <div class="btr-footer__brand">
                <a class="btr-footer__logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Bills Tree Removal - Home">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/brand/logo.svg'); ?>" alt="Bills Tree Removal">
                </a>
                <p class="btr-footer__desc">
                    Local, reliable tree services in Rochester, NY. Tree removal, trimming, and stump grinding with fast response and clean job sites.
                </p>

                <div class="btr-footer__social" aria-label="Social profiles">
                    <a class="btr-social" href="https://www.facebook.com/billstreeremoval1/" target="_blank" rel="noopener" aria-label="Facebook">
                        <?php echo btr_icon('facebook', 'btr-icon'); ?>
                    </a>
                    <a class="btr-social" href="https://twitter.com/BillsTreeNY" target="_blank" rel="noopener" aria-label="X">
                        <?php echo btr_icon('x', 'btr-icon'); ?>
                    </a>
                    <a class="btr-social" href="https://www.instagram.com/billstreeservice1/" target="_blank" rel="noopener" aria-label="Instagram">
                        <?php echo btr_icon('instagram', 'btr-icon'); ?>
                    </a>
                    <a class="btr-social" href="https://de.pinterest.com/bills_tree/" target="_blank" rel="noopener" aria-label="Pinterest">
                        <?php echo btr_icon('pinterest', 'btr-icon'); ?>
                    </a>
                    <a class="btr-social" href="https://www.tiktok.com/@billstreeremoval" target="_blank" rel="noopener" aria-label="TikTok">
                        <?php echo btr_icon('tiktok', 'btr-icon'); ?>
                    </a>
                </div>
            </div>

            <!-- Quick links -->
            <div class="btr-footer__col">
                <h3 class="btr-footer__title">Quick Links</h3>
                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'footer',
                        'container'      => false,
                        'menu_class'     => 'btr-footer__links',
                        'fallback_cb'    => '__return_false',
                        'depth'          => 1,
                    )
                );
                ?>
            </div>

            <!-- Services -->
            <div class="btr-footer__col">
                <h3 class="btr-footer__title">Our Services</h3>
                <ul class="btr-footer__links">
                    <li><a href="<?php echo esc_url(home_url('/tree-trimming-rochester-ny/')); ?>">Tree Trimming</a></li>
                    <li><a href="<?php echo esc_url(home_url('/tree-removal-rochester-ny/')); ?>">Tree Removal</a></li>
                    <li><a href="<?php echo esc_url(home_url('/stump-grinding-service-rochester-ny/')); ?>">Stump Grinding</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="btr-footer__col">
                <h3 class="btr-footer__title">Contact Us</h3>
                <ul class="btr-footer__contact">
                    <li>
                        <span class="btr-footer__ico"><?php echo btr_icon('phone', 'btr-icon'); ?></span>
                        <a href="tel:+15854603501">(585) 460-3501</a>
                    </li>
                    <li>
                        <span class="btr-footer__ico"><?php echo btr_icon('mail', 'btr-icon'); ?></span>
                        <a href="mailto:sales@billstreeremoval.com">sales@billstreeremoval.com</a>
                    </li>
                    <li>
                        <span class="btr-footer__ico"><?php echo btr_icon('map-pin', 'btr-icon'); ?></span>
                        <span>118 Frost Ave, Rochester, NY  14608</span>
                    </li>
                </ul>
            </div>

            <!-- Map -->
            <div class="btr-footer__map">
                <?php get_template_part('template-parts/footer/footer', 'map'); ?>
            </div>

        </div>

        <div class="btr-footer__bottom">
            <p>© <?php echo esc_html(date('Y')); ?> Bills Tree Removal. All rights reserved.</p>

            <div class="btr-footer__bottom-links" aria-label="Legal links">
                <a href="<?php echo esc_url($privacy_url); ?>">Privacy Policy</a>
                <a href="<?php echo esc_url($terms_url); ?>">Terms &amp; Conditions</a>
            </div>
        </div>

        <a class="btr-backtotop" href="#top" aria-label="Back to top">
            <?php echo btr_icon('arrow-up', 'btr-icon'); ?>
        </a>
    </div>
</footer>