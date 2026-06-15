<?php
/**
 * 
 * Template Name: under-construction
 * 
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
get_header();
$bg = get_field('background_image');
?>
<main id="under-construction-template-a90765">
    <div class="bg">
        <?= wp_get_attachment_image($bg ?? '', 'large', false, array(
            'onload'  => "this.classList.add('loaded')",
            'onerror' => "this.style.display='none'",
        )); ?>
    </div>
    <?php get_template_part('partials/under-construction/construction'); ?>
</main>
<?php get_footer(); ?>
                    