<?php
get_header();

if (have_posts()) : the_post();

    $m = function ($key) {
        $v = get_post_meta(get_the_ID(), $key, true);
        return is_string($v) ? trim($v) : '';
    };

    $overview_h2   = $m('btr_service_overview_h2');
    $overview      = $m('btr_service_overview');
    $includes_h2   = $m('btr_service_offers_h2');
    $includes_list = $m('btr_service_offers_list');
    $includes_p    = $m('btr_service_offers_p');
    $why_h2        = $m('btr_service_why_h2');
    $why_p         = $m('btr_service_why_p');
    $why_h4        = $m('btr_service_why_h4');
    $why_raw       = $m('btr_service_why_list');
    $testi_raw     = $m('btr_service_testimonials');
    $faq_raw       = $m('btr_service_faq');

    $lines = function ($raw) {
        $raw = trim((string)$raw);
        if (!$raw) return [];
        $arr = preg_split('/\r\n|\r|\n/', $raw);
        $arr = array_map('trim', $arr);
        return array_values(array_filter($arr));
    };

    $includes = $lines($includes_list);
    $why      = $lines($why_raw);
    $testis   = $lines($testi_raw);

    $parse_faq = function ($raw) {
        $raw = trim((string)$raw);
        if (!$raw) return [];
        $rows = preg_split('/\r\n|\r|\n/', $raw);
        $faqs = [];
        $q = '';
        $a = '';
        foreach ($rows as $r) {
            $r = trim($r);
            if ($r === '') continue;
            if (stripos($r, 'Q:') === 0) {
                if ($q && $a) {
                    $faqs[] = ['q' => $q, 'a' => $a];
                }
                $q = trim(substr($r, 2));
                $a = '';
            } elseif (stripos($r, 'A:') === 0) {
                $a = trim(substr($r, 2));
            } else {
                if ($a !== '') $a .= ' ' . $r;
            }
        }
        if ($q && $a) {
            $faqs[] = ['q' => $q, 'a' => $a];
        }
        return $faqs;
    };

    $faqs = $parse_faq($faq_raw);

    $others = new WP_Query([
        'post_type'      => 'service',
        'post_status'    => 'publish',
        'posts_per_page' => 2,
        'post__not_in'   => [get_the_ID()],
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
        'no_found_rows'  => true,
    ]);
?>

    <main id="main-content">

        <!-- Hero (no image) -->
        <section class="btr-pagehero" aria-label="Service hero">
            <div class="btr-container">
                <div class="btr-pagehero__inner">

                    <nav class="btr-pagehero__crumbs" aria-label="Breadcrumb">
                        <a class="btr-pagehero__crumb" href="<?php echo esc_url(home_url('/')); ?>">Home</a>

                        <span class="btr-pagehero__sep" aria-hidden="true">
                            <?php echo btr_icon('chevron-right', 'btr-icon'); ?>
                        </span>

                        <a class="btr-pagehero__crumb" href="<?php echo esc_url(home_url('/services/')); ?>">Services</a>

                        <span class="btr-pagehero__sep" aria-hidden="true">
                            <?php echo btr_icon('chevron-right', 'btr-icon'); ?>
                        </span>

                        <span class="btr-pagehero__current" aria-current="page"><?php the_title(); ?></span>
                    </nav>

                    <h1 class="btr-pagehero__title"><?php the_title(); ?></h1>
                </div>
            </div>
        </section>

        <section class="btr-servicepage" aria-label="Service content">
            <div class="btr-container">
                <div class="btr-servicepage__grid">

                    <!-- LEFT -->
                    <article class="btr-servicepage__main">

                        <header class="btr-sblock">
                            <p class="btr-kicker">Service Overview</p>
                            <h2><?php echo esc_html($overview_h2 ? $overview_h2 : get_the_title()); ?></h2>

                            <div class="btr-sblock__text">
                                <?php
                                if ($overview) echo wp_kses_post(wpautop($overview));
                                else the_content();
                                ?>
                            </div>

                            <a class="btr-btn" href="<?php echo esc_url(home_url('/contact-us/')); ?>">Get a Free Quote</a>
                        </header>

                        <?php if (!empty($includes)) : ?>
                            <section class="btr-sblock" aria-label="Our tree services include">
                                <p class="btr-kicker">What We Offer</p>
                                <!-- <h2>Our Tree Services Include</h2> -->
                                <h2><?php echo esc_html($includes_h2 ? $includes_h2 : 'Our Tree Services Include'); ?></h2>

                                <p class="btr-sblock__lead"><?php echo esc_html($includes_p); ?></p>

                                <ul class="btr-slist">
                                    <?php foreach ($includes as $li) : ?>
                                        <li><span class="btr-slist__ico"><?php echo btr_icon('check-circle', 'btr-icon'); ?></span><span><?php echo esc_html($li); ?></span></li>
                                    <?php endforeach; ?>
                                </ul>
                            </section>
                        <?php endif; ?>

                        <?php if (!empty($why)) : ?>
                            <section class="btr-sblock" aria-label="Why choose us">
                                <p class="btr-kicker">Why Choose Us</p>

                                <h2><?php echo esc_html($why_h2 ? $why_h2 : 'Why Choose Bills Tree Removal'); ?></h2>

                                <?php if ($why_p) : ?>
                                    <p class="btr-sblock__lead"><?php echo esc_html($why_p); ?></p>
                                <?php endif; ?>

                                <?php if ($why_h4) : ?>
                                    <h4 class="btr-sblock__subhead"><?php echo esc_html($why_h4); ?></h4>
                                <?php endif; ?>

                                <ul class="btr-slist">
                                    <?php foreach ($why as $li) : ?>
                                        <li><span class="btr-slist__ico"><?php echo btr_icon('check-circle', 'btr-icon'); ?></span><span><?php echo esc_html($li); ?></span></li>
                                    <?php endforeach; ?>
                                </ul>
                            </section>
                        <?php endif; ?>

                        <?php if (!empty($faqs)) : ?>
                            <section class="btr-sblock" aria-label="FAQ">
                                <p class="btr-kicker">FAQ</p>
                                <h2>Frequently Asked Questions</h2>

                                <div class="btr-faq2__wrap" data-faq2>
                                    <?php foreach ($faqs as $i => $item) : ?>
                                        <details class="btr-faq2__item" <?php echo $i === 0 ? 'open' : ''; ?>>
                                            <summary class="btr-faq2__q">
                                                <span class="btr-faq2__qtext"><?php echo esc_html($item['q']); ?></span>
                                                <span class="btr-faq2__chev" aria-hidden="true">
                                                    <span class="btr-faq2__chev-down"><?php echo btr_icon('chevron-down', 'btr-icon'); ?></span>
                                                    <span class="btr-faq2__chev-up"><?php echo btr_icon('chevron-up', 'btr-icon'); ?></span>
                                                </span>
                                            </summary>
                                            <div class="btr-faq2__a">
                                                <p><?php echo esc_html($item['a']); ?></p>
                                            </div>
                                        </details>
                                    <?php endforeach; ?>
                                </div>
                            </section>
                        <?php endif; ?>

                    </article>

                    <!-- RIGHT -->
                    <aside class="btr-servicepage__side" aria-label="Sidebar">

                        <div class="btr-sidecard btr-sidecard--form" data-ghl-form>
                            <div class="btr-sidecard__body">
                                <div class="btr-contact__skeleton" data-ghl-skeleton>
                                    <div class="sk-line w80"></div>
                                    <div class="sk-line w60"></div>
                                    <div class="sk-line w90"></div>
                                    <div class="sk-line w70"></div>
                                    <div class="sk-line w85"></div>
                                </div>
                                <div class="btr-contact__embed" data-ghl-mount></div>
                            </div>
                        </div>

                        <div class="btr-sidecard">
                            <p class="btr-kicker">Other Services</p>
                            <h3 class="btr-sidecard__title">See Other Services We Offer</h3>

                            <div class="btr-side-services">
                                <?php if ($others->have_posts()) : ?>
                                    <?php while ($others->have_posts()) : $others->the_post(); ?>
                                        <?php
                                        $snip = get_post_meta(get_the_ID(), 'btr_service_sidebar_snippet', true);
                                        $snip = is_string($snip) ? trim($snip) : '';
                                        if (!$snip) $snip = get_the_excerpt();
                                        ?>
                                        <a class="btr-side-service" href="<?php the_permalink(); ?>">
                                            <div class="btr-side-service__name"><?php the_title(); ?></div>
                                            <div class="btr-side-service__desc"><?php echo esc_html($snip); ?></div>
                                            <div class="btr-side-service__more">
                                                <span>Learn more</span>
                                                <span class="btr-side-service__ico" aria-hidden="true"><?php echo btr_icon('arrow-right', 'btr-icon'); ?></span>
                                            </div>
                                        </a>
                                    <?php endwhile;
                                    wp_reset_postdata(); ?>
                                <?php else : ?>
                                    <p>No other services found.</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="btr-sidecard btr-sidecard--quick">
                            <p class="btr-sidecard__kicker">Need Help Fast?</p>
                            <h3 class="btr-sidecard__title"><a href="tel:+15854603501">(585) 460-3501</a></h3>
                        </div>

                    </aside>

                </div>
            </div>
        </section>

    </main>

<?php
endif;
get_footer();
