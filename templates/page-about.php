<?php

/**
 * Template Name: About Us
 */
get_header();
?>

<main id="main-content">

    <?php get_template_part('template-parts/sections/page-hero'); ?>

    <?php get_template_part('template-parts/sections/about-content'); ?>

    <?php get_template_part('template-parts/sections/testimonials'); ?>

    <?php get_template_part('template-parts/sections/faq'); ?>

    <?php get_template_part('template-parts/sections/get-in-touch'); ?>

</main>

<?php
get_footer();
