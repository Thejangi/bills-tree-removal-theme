<?php
if (! defined('ABSPATH')) {
    exit;
}

$testimonials = [
    [
        'quote' => "I had a large tree removed from my yard by Bills Tree Removal, and I couldn't be happier with the results. They were professional, efficient, and did a great job cleaning up afterward. I highly recommend them.",
        'name'  => "Jane S.",
    ],
    [
        'quote' => "I hired Bills Tree Removal Experts to trim some overgrown branches on my property, and they did an amazing job. The trees look so much healthier and well-maintained now. I'll definitely be using them again in the future.",
        'name'  => "Tom H.",
    ],
    [
        'quote' => "I had a stubborn stump in my yard that I couldn't get rid of, but Bills Tree Removal came to the rescue. They ground it down quickly and efficiently, and even filled in the hole afterward. Great service.",
        'name'  => "Mark B.",
    ],
    [
        'quote' => "I was impressed with the level of expertise and professionalism that Bills Tree Removal brought to the job. They carefully removed several large trees from my property without damaging any of my landscaping or structures.",
        'name'  => "Sarah L.",
    ],
    [
        'quote' => "We had a tree that was dangerously close to our house, and we were nervous about having it removed. Bills Tree Removal put us at ease with their experience and attention to safety. They took care of the tree quickly and left the site looking great.",
        'name'  => "John and Mary K.",
    ],
    [
        'quote' => "I recently used Bills Tree Removal to prune some of the trees on my commercial property, and I was very pleased with the quality of the work. The trees look so much better now, and my customers have noticed the difference.",
        'name'  => "David P.",
    ],
    [
        'quote' => "I had a tree that was damaged in a storm, and I needed it removed quickly. Bills Tree Removal came to the rescue with their emergency tree removal service. They were fast, efficient, and professional, and I would definitely use them again.",
        'name' => "Paul G.",
    ],
    [
        'quote' => "I had a very large and complicated tree removal project, and I was impressed with the level of skill and expertise that Bills Tree Removal brought to the job. They carefully planned every step of the process and executed it flawlessly.",
        'name' => "Julie D.",
    ],
    [
        'quote' => "I had a stump that was causing problems with my lawn mower, so I called up Bills Tree Removal ,Rochester,NY. They came out quickly and ground the stump down to below ground level, leaving me with a smooth and level surface.",
        'name' => "Mike T.",
    ],
    [
        'quote' => "I needed some trees removed from my property for a new construction project, and I was very pleased with the service I received from Bills Tree Removal. They worked closely with me to ensure that the trees were removed safely and efficiently, and they even helped me with some post-removal cleanup.",
        'name' => "Joe M.",
    ],
];

function btr_star_svg()
{
    return '<svg class="btr-star" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
    <path d="M12 17.3 6.8 20l1.2-5.8L3 9.7l5.9-.7L12 3.6l3.1 5.4 5.9.7-5 4.5L17.2 20 12 17.3Z"/>
  </svg>';
}
?>

<section class="btr-section btr-section--py btr-testimonials" aria-label="Testimonials" data-testimonials>
    <div class="btr-container">

        <div class="btr-testimonials__head">
            <p class="btr-kicker">OUR TESTIMONIALS</p>
            <h2>What They're Saying</h2>
        </div>

        <div class="btr-testimonials__wrap">
            <button class="btr-testimonials__arrow" type="button" aria-label="Previous testimonials" data-ts-prev>
                <?php echo btr_icon('chevron-left', 'btr-icon'); ?>
            </button>

            <div class="btr-testimonials__viewport" data-ts-viewport>
                <div class="btr-testimonials__track" data-ts-track>
                    <?php foreach ($testimonials as $t): ?>
                        <article class="btr-testimonial" data-ts-item>
                            <div class="btr-testimonial__stars" aria-label="5 star rating">
                                <?php echo btr_icon('star', 'btr-icon'); ?>
                                <?php echo btr_icon('star', 'btr-icon'); ?>
                                <?php echo btr_icon('star', 'btr-icon'); ?>
                                <?php echo btr_icon('star', 'btr-icon'); ?>
                                <?php echo btr_icon('star', 'btr-icon'); ?>
                            </div>

                            <p class="btr-testimonial__quote">“<?php echo esc_html($t['quote']); ?>”</p>

                            <p class="btr-testimonial__name"><?php echo esc_html($t['name']); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>

            <button class="btr-testimonials__arrow" type="button" aria-label="Next testimonials" data-ts-next>
                <?php echo btr_icon('chevron-right', 'btr-icon'); ?>
            </button>
        </div>

        <div class="btr-testimonials__dots" data-ts-dots aria-label="Testimonials pagination"></div>

    </div>
</section>