<?php
if (! defined('ABSPATH')) {
    exit;
}
?>

<section class="btr-section" aria-label="Get in touch" id="get-in-touch">
    <div class="btr-container">

        <div class="btr-contact__grid">

            <!-- Left info -->
            <div class="btr-contact__info">

                <!-- Left column heading (moved here) -->
                <p class="btr-kicker">GET IN TOUCH</p>
                <h2>Contact Bills Tree Removal</h2>
                <p class="btr-contact__sub">
                    We provide expert tree services in Rochester, including removal, trimming, and stump grinding.
                    Our affordable and customizable services prioritize attention to detail and customer satisfaction. Contact us today.
                </p>

                <div class="btr-contact__img">
                    <picture>
                        <!-- Mobile -->
                        <source
                            media="(max-width: 520px)"
                            srcset="<?php echo esc_url(get_template_directory_uri() . '/assets/img/home/contact/btr-contact-480x300.webp'); ?>"
                            type="image/webp">

                        <!-- Tablet -->
                        <source
                            media="(max-width: 1024px)"
                            srcset="<?php echo esc_url(get_template_directory_uri() . '/assets/img/home/contact/btr-contact-640x400.webp'); ?>"
                            type="image/webp">

                        <!-- Desktop -->
                        <img
                            src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/home/contact/btr-contact-800x500.webp'); ?>"
                            width="800"
                            height="500"
                            alt="Bills Tree Removal team ready to help in Rochester, NY"
                            loading="lazy"
                            decoding="async"
                            fetchpriority="low">
                    </picture>
                </div>

                <ul class="btr-contact__list">
                    <li>
                        <span class="btr-contact__ico"><?php echo btr_icon('phone', 'btr-icon'); ?></span>
                        <div>
                            <div class="btr-contact__label">Call Us</div>
                            <a class="btr-contact__value" href="tel:+15854603501">(585) 460-3501</a>
                        </div>
                    </li>

                    <li>
                        <span class="btr-contact__ico"><?php echo btr_icon('mail', 'btr-icon'); ?></span>
                        <div>
                            <div class="btr-contact__label">Mail Us</div>
                            <a class="btr-contact__value" href="mailto:sales@billstreeremoval.com">sales@billstreeremoval.com</a>
                        </div>
                    </li>

                    <li>
                        <span class="btr-contact__ico"><?php echo btr_icon('map-pin', 'btr-icon'); ?></span>
                        <div>
                            <div class="btr-contact__label">Address</div>
                            <div class="btr-contact__value">118 Frost Ave, Rochester, NY  14608</div>
                        </div>
                    </li>
                </ul>

            </div>

            <!-- Right form (no heading, GHL provides it) -->
            <div class="btr-contact__form" data-ghl-form>

                <!-- skeleton while loading -->
                <div class="btr-contact__skeleton" data-ghl-skeleton>
                    <div class="sk-line w80"></div>
                    <div class="sk-line w60"></div>
                    <div class="sk-line w90"></div>
                    <div class="sk-line w70"></div>
                    <div class="sk-line w85"></div>
                </div>

                <!-- GHL embed injected by JS when near viewport -->
                <div class="btr-contact__embed" data-ghl-mount></div>
                
            </div>

        </div>

    </div>
</section>