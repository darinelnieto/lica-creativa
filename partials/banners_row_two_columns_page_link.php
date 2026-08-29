<?php
// $script_handle = 'banners_row_two_columns_page_link-js';
// wp_enqueue_script(
//     $script_handle,
//     get_template_directory_uri() . '/js/partials-min/banners_row_two_columns_page_link.min.js',
//     array('jquery'),
//     null,
//     true
// );
/**
 * 
 * Partial Name: banners_row_two_columns_page_link
 * 
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
$banner_img = get_sub_field('row_banners');

if ( ! is_array( $banner_img ) ) {
    $banner_img = array();
}

if(!empty($banner_img)):
?>
<section class="banners-row-two-columns-page-link-partial-426bfe">
    <?php foreach($banner_img as $item):
        if ( ! is_array( $item ) ) {
            continue;
        }
        $img = $item['image'];
        $title = $item['title'];
        $subtitle = $item['subtitle'];
        $term_permalink = $item['link'];
    ?>
        <div class="banner_category">
            <a href="<?= $term_permalink; ?>" target="_self" class="category-link">
                <?= wp_get_attachment_image($img ?? '', 'large', false, array(
                    'class' => 'category-image',
                    'loading' => 'lazy',
                    'decoding' => 'async'
                )); ?>
                <div class="category_texts">
                    <h2 class="h3 r d3"><?= $title; ?></h2>
                    <p class="g-text r d4"><?= $subtitle; ?></p>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</section>
<?php endif; ?>       