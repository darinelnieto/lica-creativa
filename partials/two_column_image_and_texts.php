<?php
// $script_handle = 'two_column_image_and_texts-js';
// wp_enqueue_script(
//     $script_handle,
//     get_template_directory_uri() . '/js/partials-min/two_column_image_and_texts.min.js',
//     array('jquery'),
//     null,
//     true
// );
/**
 * 
 * Partial Name: two_column_image_and_texts
 * 
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
$col_content = get_sub_field('two_column_image_and_texts_group');
if ( ! is_array( $col_content ) ) {
    $col_content = array();
}
$img = $col_content['main_image'];
$label = $col_content['label'];
$title = $col_content['title'];
$description = $col_content['description'];
?>
<section class="two-column-image-and-texts-partial-35d44a <?php if($col_content['row_reverse'] === true): ?>row-reverse-content<?php endif; ?>s" style="background:<?= $col_content['bg_color'] ?? '#F4F1EC' ?>; color:<?= $col_content['text_color'] ?? '#15130F' ?>">
    <?= wp_get_attachment_image($img ?? '', 'large', false, array(
        'class' => 'main-image',
        'loading' => 'lazy',
        'decoding' => 'ascyn'
    )); ?>
    <div class="text-content g-padding d1 in">
        <?php if(!empty($label)): ?>
            <span class="eyebrow r d3"><?= $label; ?></span>
        <?php endif; if(!empty($title)): ?>
            <h2 class="title"><?= $title; ?></h2>
        <?php endif; if(!empty($description)): ?>
            <p class=""><?= $description; ?></p>
        <?php endif; ?>
    </div>
</section>