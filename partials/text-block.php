<?php
// $script_handle = 'text-block-js';
// wp_enqueue_script(
//     $script_handle,
//     get_template_directory_uri() . '/js/partials-min/text-block.min.js',
//     array('jquery'),
//     null,
//     true
// );
/**
 * 
 * Partial Name: text-block
 * 
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
$text_block = get_sub_field('text_block_group');

if ( ! is_array( $text_block ) ) {
    $text_block = array();
}

if(!empty($text_block['label']) || !empty($text_block['description'])):
?>
<section class="text-block-partial-56f3e4" style="color:<?= $text_block['text_color'] ?? '#15130F'; ?> !important; background: <?= $text_block['bg_color'] ?? '#F4F1EC'; ?>">
    <div class="content" style="max-width: <?= $text_block['width'] ?? 400; ?>px;">
        <?php if(!empty($text_block['label'])): ?>
            <span class="eyebrow"><?= $text_block['label']; ?></span>
        <?php endif; if(!empty($text_block['description'])): ?>
            <div class="description">
                <?= $text_block['description']; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>