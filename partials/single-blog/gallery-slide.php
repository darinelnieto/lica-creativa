<?php
$script_handle = 'gallery-slide-js';
wp_enqueue_script(
    $script_handle,
    get_template_directory_uri() . '/js/partials-min/gallery-slide.min.js',
    array('jquery'),
    null,
    true
);
/**
 * 
 * Partial Name: gallery-slide
 * 
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
$item = isset($args['item']) && is_array($args['item']) ? $args['item'] : array();
$gallery = $item['gallery_slide']['gallery_slide'] ?? array();
if(!empty($gallery)):
?>
<section class="gallery-slide-partial-bcfbc1 cream">
    <div class="gallery-slide owl-carousel">
        <?php 
            foreach($gallery as $img): 
            $original_width = (int) ($img['width'] ?? 0);
            $item_width = $original_width > 0 ? (int) round($original_width * 0.5) : 0;
        ?>
            <div class="item" <?= $item_width > 0 ? ' style="width: ' . esc_attr($item_width) . 'px"' : ''; ?>>
                <?= wp_get_attachment_image($img['ID'], 'large', false, array(
                    'class' => 'item-image',
                    'loading' => 'lazy',
                    'decoding' => 'async'
                )); ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>  