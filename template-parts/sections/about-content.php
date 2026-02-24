<?php
if (! defined('ABSPATH')) {
    exit;
}
?>

<section class="btr-about2" aria-label="About content">
    <div class="btr-container">

        <div class="btr-about2__grid">

            <!-- Left content -->
            <div class="btr-about2__content">
                <p class="btr-kicker">About Us</p>

                <h2>Welcome to Certified Arborist Rochester NY</h2>

                <p class="btr-about2__lead">Your Trusted Tree Service Provider in Rochester, NY!</p>

                <div class="btr-about2__text">
                    <p>
                        With a rich history of delivering quality work, prompt responses, and reasonable rates certified arborist Rochester NY has been proudly serving the community for years.
                    </p>

                    <p>
                        We understand that tree removal can be a complex and risky task, and mistakes can result in costly consequences. That’s why our team of certified arborists in Rochester NY are not only bonded and insured, but also highly experienced and skilled in safely and efficiently removing trees.
                    </p>

                    <p>
                        Contact Bills Tree Removal to discuss your tree care needs and experience our commitment to client collaboration and meticulous tree removal practices.
                    </p>
                </div>
            </div>

            <!-- Right image (same pattern as Why Choose Us) -->
            <div class="btr-about2__media" aria-label="About image">
                <div class="btr-about2__card">

                    <picture class="btr-about2__pic">
                        <!-- Mobile -->
                        <source
                            media="(max-width: 520px)"
                            srcset="<?php echo esc_url(get_template_directory_uri() . '/assets/img/about/about-us/btr-about-us-480x360.webp'); ?>"
                            type="image/webp">

                        <!-- Tablet -->
                        <source
                            media="(max-width: 1024px)"
                            srcset="<?php echo esc_url(get_template_directory_uri() . '/assets/img/about/about-us/btr-about-us-768x576.webp'); ?>"
                            type="image/webp">

                        <!-- Desktop fallback -->
                        <img
                            src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/about/about-us/btr-about-us-960x720.webp'); ?>"
                            srcset="<?php echo esc_url(get_template_directory_uri() . '/assets/img/about/about-us/btr-about-us-480x360.webp'); ?> 480w,
                <?php echo esc_url(get_template_directory_uri() . '/assets/img/about/about-us/btr-about-us-768x576.webp'); ?> 768w,
                <?php echo esc_url(get_template_directory_uri() . '/assets/img/about/about-us/btr-about-us-960x720.webp'); ?> 960w"
                            sizes="(max-width: 520px) 480px, (max-width: 1024px) 768px, 960px"
                            width="960"
                            height="720"
                            alt="Bills Tree Removal team ready to help in Rochester, NY"
                            loading="eager"
                            decoding="async"
                            fetchpriority="high">
                    </picture>

                    <!-- CTA badge (hang bottom + right) -->
                    <div class="btr-about2__badge">
                        <div class="btr-about2__badge-title">Tree removal experts are here to help</div>
                        <a class="btr-about2__badge-btn" href="<?php echo esc_url(home_url('/contact-us/')); ?>">
                            Get in touch
                            <span class="btr-about2__badge-ico" aria-hidden="true">
                                <?php echo btr_icon('arrow-right', 'btr-icon'); ?>
                            </span>
                        </a>
                    </div>

                </div>
            </div>

        </div>

    </div>
</section>