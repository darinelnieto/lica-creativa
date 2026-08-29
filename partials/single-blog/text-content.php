<?php
// $script_handle = 'text-content-js';
// wp_enqueue_script(
//     $script_handle,
//     get_template_directory_uri() . '/js/partials-min/text-content.min.js',
//     array('jquery'),
//     null,
//     true
// );
/**
 * 
 * Partial Name: text-content
 * 
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
$item = isset($args['item']) && is_array($args['item']) ? $args['item'] : array();
$texts_content = $item['text_content']['content'] ?? '';
?>
<section class="text-content-partial-1076c1 py-5">
    <div class="content g-padding">
        <?= $texts_content; ?>
    </div>
</section>
                    