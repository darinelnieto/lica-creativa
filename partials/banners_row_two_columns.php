<?php
// $script_handle = 'banners_row_two_columns-js';
// wp_enqueue_script(
//     $script_handle,
//     get_template_directory_uri() . '/js/partials-min/banners_row_two_columns.min.js',
//     array('jquery'),
//     null,
//     true
// );
/**
 * 
 * Partial Name: banners_row_two_columns
 * 
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
$banner_cat = get_sub_field('banners_categories');

if ( ! is_array( $banner_cat ) ) {
    $banner_cat = array();
}

if(!empty($banner_cat)):
?>
<section class="banners-row-two-columns-partial-96e3c8">
    <?php foreach($banner_cat as $item):
        if ( ! is_array( $item ) ) {
            continue;
        }
        $term_id = (int) ($item['select_category'] ?? 0);
        $img = $term_id ? get_field('category_image', 'term_' . $term_id) : null;
        $subtitle = $term_id ? get_field('subtitle', 'term_' . $term_id) : null;
        $term_title = $term_id ? get_term_field('name', $term_id) : '';
        $term_link = $term_id ? get_term_link($term_id) : '';
        $term_permalink = (!is_wp_error($term_link) && !empty($term_link)) ? $term_link : '';
    ?>
        <div class="banner_category">
            <a href="<?= esc_url($term_permalink); ?>" target="_self" class="category-link">
                <?= wp_get_attachment_image($img ?? '', 'large', false, array(
                    'class' => 'category-image',
                    'loading' => 'lazy',
                    'decoding' => 'async'
                )); ?>
                <div class="category_texts">
                    <h2 class="h3 r d3"><?= $term_title; ?></h2>
                    <p class="g-text r d4"><?= $subtitle; ?></p>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</section>
<?php endif; ?>