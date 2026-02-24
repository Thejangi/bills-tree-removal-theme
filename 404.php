<?php

/**
 * The template for displaying 404 pages (Not Found)
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();

// Useful URLs
$home_url  = home_url('/');
$blog_url  = get_option('page_for_posts') ? get_permalink(get_option('page_for_posts')) : home_url('/blog/');
$serv_url  = home_url('/services/');
$cont_url  = home_url('/contact-us/');
?>

<main id="main-content" class="site-main">

    <section class="btr-404 btr-section btr-section--py" aria-label="404 Not Found">
        <div class="btr-container">
            <div class="btr-404__card">
                <div class="btr-404__code">404</div>

                <h1 class="btr-404__title">Page not found</h1>
                <p class="btr-404__text">
                    The page you’re looking for doesn’t exist or may have been moved.
                    Try searching, or use one of the links below.
                </p>

                <form class="btr-404__search" role="search" method="get" action="<?php echo esc_url($home_url); ?>">
                    <label class="screen-reader-text" for="btr-404-search">Search</label>
                    <input
                        id="btr-404-search"
                        class="btr-404__input"
                        type="search"
                        name="s"
                        placeholder="Search the site…"
                        value="<?php echo isset($_GET['s']) ? esc_attr($_GET['s']) : ''; ?>">
                    <button class="btr-404__btn" type="submit" aria-label="Search">
                        <?php echo function_exists('btr_icon') ? btr_icon('search', 'btr-icon') : 'Search'; ?>
                    </button>
                </form>

                <div class="btr-404__actions">
                    <a class="btr-btn btr-btn--primary" href="<?php echo esc_url($home_url); ?>">
                        <?php if (function_exists('btr_icon')) echo btr_icon('arrow-left', 'btr-icon'); ?>
                        Back to Home
                    </a>

                    <a class="btr-btn btr-btn--ghost" href="<?php echo esc_url($serv_url); ?>">
                        View Services
                    </a>

                    <a class="btr-btn btr-btn--ghost" href="<?php echo esc_url($cont_url); ?>">
                        Contact Us
                    </a>
                </div>

                <div class="btr-404__links" aria-label="Helpful links">
                    <a href="<?php echo esc_url($blog_url); ?>">Blog</a>

                    <span class="btr-404__sep" aria-hidden="true">
                        <?php echo function_exists('btr_icon') ? btr_icon('circle', 'btr-icon') : ''; ?>
                    </span>

                    <a href="<?php echo esc_url($serv_url); ?>">Services</a>

                    <span class="btr-404__sep" aria-hidden="true">
                        <?php echo function_exists('btr_icon') ? btr_icon('circle', 'btr-icon') : ''; ?>
                    </span>

                    <a href="<?php echo esc_url($cont_url); ?>">Get in Touch</a>
                </div>
            </div>
        </div>
    </section>

</main>

<?php
get_footer();
