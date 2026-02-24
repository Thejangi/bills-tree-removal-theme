<?php
if (!defined('ABSPATH')) exit;
?>

<div class="btr-hsearch" data-btr-hsearch aria-hidden="true">
    <div class="btr-hsearch__overlay" data-btr-hsearch-close></div>

    <div class="btr-hsearch__panel" role="dialog" aria-modal="true" aria-label="Site search">
        <button class="btr-hsearch__close" type="button" data-btr-hsearch-close aria-label="Close search">
            <?php echo btr_icon('close', 'btr-icon'); ?>
        </button>

        <form class="btr-hsearch__form" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="btr-hsearch__label" for="btr-hsearch-input">Search</label>

            <div class="btr-hsearch__field">
                <span class="btr-hsearch__ico" aria-hidden="true">
                    <?php echo btr_icon('search', 'btr-icon'); ?>
                </span>

                <input
                    id="btr-hsearch-input"
                    class="btr-hsearch__input"
                    type="search"
                    name="s"
                    placeholder="Search articles…"
                    autocomplete="off" />

                <button class="btr-hsearch__submit" type="submit" aria-label="Submit search">
                    Search
                </button>
            </div>
        </form>
    </div>
</div>