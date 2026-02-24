<?php
if (! defined('ABSPATH')) {
    exit;
}

$faqs = [
    [
        'q' => 'Do I need a permit to remove a tree in Rochester?',
        'a' => 'Yes, you need a permit to remove a tree that is larger than 6 inches in diameter at breast height.',
    ],
    [
        'q' => 'How much does tree removal cost in Rochester?',
        'a' => 'The cost of tree removal varies depending on the size and location of the tree, but typically ranges from $500 to $2,500.',
    ],
    [
        'q' => 'Can I remove a tree myself?',
        'a' => "It's not recommended, as tree removal can be dangerous and requires specialized equipment and expertise.",
    ],
    [
        'q' => 'Will the tree removal company clean up the debris?',
        'a' => 'Yes, most tree removal companies will clean up the site and dispose of the debris.',
    ],
    [
        'q' => 'Can I replant a tree after removal?',
        'a' => 'Yes, you can replant a tree after removal, but make sure to choose an appropriate species and location to avoid future problems.',
    ],
];
?>

<section class="btr-section" aria-label="Frequently Asked Questions">
    <div class="btr-container">

        <div class="btr-faq2__head">
            <p class="btr-kicker">FAQ</p>
            <h2>Frequently Asked Questions</h2>
        </div>

        <div class="btr-faq2__wrap" data-faq2>
            <?php foreach ($faqs as $i => $item): ?>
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

    </div>
</section>