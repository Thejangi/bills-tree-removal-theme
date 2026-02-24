<?php
if (! defined('ABSPATH')) {
    exit;
}

$img_base = get_template_directory_uri() . '/assets/img/home/hero-section/';

$slides = array(
    array(
        'title'    => 'TREE SERVICE ROCHESTER NY BILLS TREE REMOVAL',
        'subtitle' => 'Safe, reliable tree care for Rochester homes and businesses',
        'img_1920' => $img_base . 'slide-1-1920.webp',
        'img_1280' => $img_base . 'slide-1-1280.webp',
        'img_768'  => $img_base . 'slide-1-768.webp',
    ),
    array(
        'title'    => 'JOIN US ON A MESMERIZING JOURNEY OF TREE REMOVAL EXCELLENCE',
        'subtitle' => 'Safe, reliable tree care for Rochester homes and businesses',
        'img_1920' => $img_base . 'slide-2-1920.webp',
        'img_1280' => $img_base . 'slide-2-1280.webp',
        'img_768'  => $img_base . 'slide-2-768.webp',
    ),
    array(
        'title'    => 'REVOLUTIONIZE YOUR TREE REMOVAL WITH OUR CUTTING- EDGE SERVICES.',
        'subtitle' => 'Safe, reliable tree care for Rochester homes and businesses',
        'img_1920' => $img_base . 'slide-3-1920.webp',
        'img_1280' => $img_base . 'slide-3-1280.webp',
        'img_768'  => $img_base . 'slide-3-768.webp',
    ),
);
?>

<section class="btr-hero2" aria-label="Hero">
    <div class="btr-hero2__slider" data-hero2-slider>

        <?php foreach ($slides as $i => $s) : ?>
            <div
                class="btr-hero2__slide<?php echo $i === 0 ? ' is-active' : ''; ?>"
                role="group"
                aria-roledescription="slide"
                aria-label="<?php echo esc_attr(($i + 1) . ' of ' . count($slides)); ?>">
                <!-- Responsive background image using <picture> -->
                <picture class="btr-hero2__bg" aria-hidden="true">
                    <source media="(min-width: 1280px)" srcset="<?php echo esc_url($s['img_1920']); ?>">
                    <source media="(min-width: 768px)" srcset="<?php echo esc_url($s['img_1280']); ?>">
                    <img
                        src="<?php echo esc_url($s['img_768']); ?>"
                        alt=""
                        loading="<?php echo $i === 0 ? 'eager' : 'lazy'; ?>"
                        decoding="async"
                        fetchpriority="<?php echo $i === 0 ? 'high' : 'auto'; ?>"
                        width="1920"
                        height="900" />
                </picture>

                <div class="btr-hero2__overlay"></div>

                <div class="btr-container btr-hero2__content">
                    <?php
                    $use_h1 = ((is_front_page() || is_home()) && isset($i) && (int)$i === 0);
                    $tag = $use_h1 ? 'h1' : 'h2';
                    ?>
                    <<?php echo $tag; ?> class="btr-hero2__title"><?php echo esc_html($s['title']); ?></<?php echo $tag; ?>>
                    <p class="btr-hero2__subtitle"><?php echo esc_html($s['subtitle']); ?></p>

                    <div class="btr-hero2__actions">
                        <a class="btr-hero2__btn btr-hero2__btn--primary" href="<?php echo esc_url(home_url('/contact/')); ?>">
                            Get a Free Estimate
                        </a>
                        <a class="btr-hero2__btn btr-hero2__btn--outline" href="tel:+15854603501">
                            <?php echo btr_icon('phone', 'btr-icon'); ?>
                            <span>Call Now</span>
                        </a>
                    </div>

                    <div class="btr-hero2__trust">
                        <div class="btr-hero2__trustitem">
                            <span class="btr-hero2__trustico"><?php echo btr_icon('shield', 'btr-icon'); ?></span>
                            <span>Licensed &amp; Insured</span>
                        </div>
                        <div class="btr-hero2__trustitem">
                            <span class="btr-hero2__trustico"><?php echo btr_icon('check-circle', 'btr-icon'); ?></span>
                            <span>Free Estimates</span>
                        </div>
                        <div class="btr-hero2__trustitem">
                            <span class="btr-hero2__trustico"><?php echo btr_icon('bolt', 'btr-icon'); ?></span>
                            <span>24/7 Emergency Service</span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- UI: dots + arrows -->
        <div class="btr-container btr-hero2__ui">
            <div class="btr-hero2__dots" data-hero2-dots>
                <?php foreach ($slides as $i => $_) : ?>
                    <button class="btr-hero2__dot<?php echo $i === 0 ? ' is-active' : ''; ?>" type="button" data-slide="<?php echo (int)$i; ?>" aria-label="Go to slide <?php echo (int)($i + 1); ?>"></button>
                <?php endforeach; ?>
            </div>

            <div class="btr-hero2__arrows">
                <button class="btr-hero2__arrow" type="button" data-hero2-prev aria-label="Previous slide">
                    <?php echo btr_icon('chevron-left', 'btr-icon'); ?>
                </button>
                <button class="btr-hero2__arrow" type="button" data-hero2-next aria-label="Next slide">
                    <?php echo btr_icon('chevron-right', 'btr-icon'); ?>
                </button>
            </div>
        </div>

    </div>
</section>