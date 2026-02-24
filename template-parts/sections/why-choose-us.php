<?php
if (! defined('ABSPATH')) {
    exit;
}

$items = [
    ['icon' => 'quality',   'title' => 'Top-Quality Services'],
    ['icon' => 'planning',  'title' => 'Optimal Project Planning'],
    ['icon' => 'success',   'title' => 'Guaranteed Success'],
    ['icon' => 'deadline',  'title' => 'Deadline-Driven'],
    ['icon' => 'innovate',  'title' => 'Innovating The Future'],
];
?>

<section class="btr-section" aria-label="Why choose us">
    <div class="btr-container">

        <div class="btr-why__head">
            <p class="btr-kicker">What we’re offering</p>
            <h2>Why choose us</h2>
        </div>

        <div class="btr-why__grid">

            <!-- Left: icon list -->
            <div class="btr-why__list" aria-label="Highlights">
                <?php foreach ($items as $it) : ?>
                    <div class="btr-why__item">
                        <span class="btr-why__ico" aria-hidden="true">
                            <?php echo btr_icon($it['icon'], 'btr-icon'); ?>
                        </span>
                        <h3 class="btr-why__itemtitle"><?php echo esc_html($it['title']); ?></h3>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Right: image card with angled red shape behind + CTA badge -->
            <div class="btr-why__media" aria-label="Why choose us image">
                <div class="btr-why__card">

                    <picture class="btr-why__pic">
                        <!-- Mobile -->
                        <source
                            media="(max-width: 520px)"
                            srcset="<?php echo esc_url(get_template_directory_uri() . '/assets/img/home/why-choose-us/btr-why-choose-us-480x360.webp'); ?>"
                            type="image/webp">
                        <!-- Tablet -->
                        <source
                            media="(max-width: 1024px)"
                            srcset="<?php echo esc_url(get_template_directory_uri() . '/assets/img/home/why-choose-us/btr-why-choose-us-768x576.webp'); ?>"
                            type="image/webp">
                        <!-- Desktop -->
                        <img
                            src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/home/why-choose-us/btr-why-choose-us-960x720.webp'); ?>"
                            width="960"
                            height="720"
                            alt="Bills Tree Removal team at work"
                            loading="lazy"
                            decoding="async"
                            fetchpriority="low">
                    </picture>

                    <!-- CTA badge overlay (inside image card, bottom-right) -->
                    <div class="btr-why__badge">
                        <div class="btr-why__badge-title">Tree removal experts are here to help</div>
                        <a class="btr-why__badge-btn" href="<?php echo esc_url(home_url('/contact-us/')); ?>">
                            Book an appointment
                            <span class="btr-why__badge-btnico" aria-hidden="true">
                                <?php echo btr_icon('arrow-right', 'btr-icon'); ?>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>