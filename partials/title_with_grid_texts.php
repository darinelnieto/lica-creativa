<?php
// $script_handle = 'title_with_grid_texts-js';
// wp_enqueue_script(
//     $script_handle,
//     get_template_directory_uri() . '/js/partials-min/title_with_grid_texts.min.js',
//     array('jquery'),
//     null,
//     true
// );
/**
 * 
 * Partial Name: title_with_grid_texts
 * 
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
$txt_content = get_sub_field('title_with_grid_texts_group');
if ( ! is_array( $txt_content ) ) {
    $txt_content = array();
}
if(!empty($txt_content['list'])):
?>
<section class="title-with-grid-texts-partial-2221bf" style="color:<?= $txt_content['text_color'] ?? '#15130F'; ?> !important; background: <?= $txt_content['bg_color'] ?? '#F4F1EC'; ?>">
    <div class="content g-padding">
        <div class="title-content">
            <?php if(!empty($txt_content['title'])): ?>
                <h2 class="r d2"><?= $txt_content['title']; ?></h2>
            <?php endif; if(!empty($txt_content['label'])): ?>
                <p class="eyebrow r d3 black"><?= $txt_content['label']; ?></p>
            <?php endif; ?>
        </div>
        <div class="grid-content">
            <?php foreach($txt_content['list'] as $item): ?>
                <div class="col reveal in">
                    <span class="eyebrow r d3"><?= $item['label'] ?? ''; ?></span>
                    <h3 class="r d3"><?= $item['subtitle'] ?? ''; ?></h3>
                    <p class="r d3"><?= $item['description'] ?? ''; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>