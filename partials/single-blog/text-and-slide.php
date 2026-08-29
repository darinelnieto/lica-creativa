<?php
// $script_handle = 'text-and-slide-js';
// wp_enqueue_script(
//     $script_handle,
//     get_template_directory_uri() . '/js/partials-min/text-and-slide.min.js',
//     array('jquery'),
//     null,
//     true
// );
/**
 * 
 * Partial Name: text-and-slide
 * 
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
$item = isset($args['item']) && is_array($args['item']) ? $args['item'] : array();
$tg_content = $item['text_and_slide'] ?? '';
?>
<section class="text-and-slide-partial-0e89ce <?php if($tg_content['row_reverse'] === true): ?>reverse<?php endif; ?>">
    <?php if(!empty($tg_content['text_content'])): ?>
        <div class="text-content g-padding">
            <?= $tg_content['text_content']; ?>
        </div>
    <?php endif; if(!empty($tg_content['main_image'])): ?>
        <div class="main-image">
            <?= wp_get_attachment_image($tg_content['main_image'], 'large', false, array(
                'class' => 'item-image',
                'loading' => 'lazy',
                'decoding' => 'async'
            )) ?>
        </div>
    <?php endif; ?>
</section>
                    