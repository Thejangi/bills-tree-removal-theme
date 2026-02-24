<?php
get_header();
?>

<main id="main-content">
    <?php
    // Home sections
    get_template_part('template-parts/sections/hero', 'slider');
    // who-we-are
    get_template_part('template-parts/sections/who', 'we-are');
    //services
    get_template_part('template-parts/sections/services', 'grid');
    //why-choose-us
    get_template_part('template-parts/sections/why', 'choose-us');
    //testimonials
    get_template_part('template-parts/sections/testimonials');
    // faq
    get_template_part('template-parts/sections/faq');
    //ghl-form
    get_template_part('template-parts/sections/get', 'in-touch');
    ?>
</main>

<?php
get_footer();
