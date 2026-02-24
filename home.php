<?php
if (!defined('ABSPATH')) exit;
get_header();

$posts_page_id = (int) get_option('page_for_posts');
$hero_title    = $posts_page_id ? get_the_title($posts_page_id) : 'Blog';

set_query_var('btr_hero', [
    'title' => $hero_title,
    'breadcrumbs' => true,
]);
?>

<main id="main-content">
    <?php get_template_part('template-parts/sections/page-hero'); ?>
    <?php get_template_part('template-parts/sections/blog-archive'); ?>
</main>

<?php get_footer(); ?>