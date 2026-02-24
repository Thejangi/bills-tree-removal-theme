<?php
if (!defined('ABSPATH')) exit;
get_header();

set_query_var('btr_hero', [
    'title' => 'Search',
    'breadcrumbs' => true,
]);
?>

<main id="main-content">
    <?php get_template_part('template-parts/sections/page-hero'); ?>
    <?php get_template_part('template-parts/sections/blog-archive'); ?>
</main>

<?php get_footer(); ?>