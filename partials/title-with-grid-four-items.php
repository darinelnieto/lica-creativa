<?php
// $script_handle = 'title-with-grid-four-items-js';
// wp_enqueue_script(
//     $script_handle,
//     get_template_directory_uri() . '/js/partials-min/title-with-grid-four-items.min.js',
//     array('jquery'),
//     null,
//     true
// );
/**
 * 
 * Partial Name: title-with-grid-four-items
 * 
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
$grid_c = get_sub_field('title_with_grid_four_items_group');
if(!empty($grid_c['list'])):
?>
<section class="title-with-grid-four-items-partial-456d02 pad" style="color:<?= $grid_c['text_color'] ?? '#15130F'; ?> !important; background: <?= $grid_c['bg_color'] ?? '#F4F1EC'; ?>">
    <div class="content g-padding mx-auto">
        <div class="title-content">
            <?php if(!empty($grid_c['title'])): ?>
                <h2 class="r d2"><?= $grid_c['title']; ?></h2>
            <?php endif; if(!empty($grid_c['label'])): ?>
                <p class="eyebrow r d3 black"><?= $grid_c['label']; ?></p>
            <?php endif; ?>
        </div>
        <div class="grid-content">
            <?php foreach($grid_c['list'] as $item): ?>
                <div class="col reveal in">
                    <?php if(!empty($item['label'])): ?>
                        <span class="eyebrow r d3"><?= $item['label'] ?? ''; ?></span>
                    <?php endif; ?>
                    <h3 class="r d3"><?= $item['subtitle'] ?? ''; ?></h3>
                    <p class="r d3"><?= $item['description'] ?? ''; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>