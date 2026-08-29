<?php
// $script_handle = 'banner-image-js';
// wp_enqueue_script(
//     $script_handle,
//     get_template_directory_uri() . '/js/partials-min/banner-image.min.js',
//     array('jquery'),
//     null,
//     true
// );
/**
 * 
 * Partial Name: banner-image
 * 
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
$banner = get_sub_field('banner_image');

if ( ! is_array( $banner ) ) {
    $banner = array();
}

$link_type = ! empty( $banner['enable_page_link'] );

if ( $link_type ) {
    $cta = $banner['page_link'] ?? '';
} else {
    $cta = $banner['link']['url'] ?? '';
}
?>
<section class="banner-image-partial-3604cd">
    <?php if(!empty($cta)): ?>
        <a href="<?= $cta; ?>" target="_self" class="page-link">
    <?php endif; ?>
    <div class="content bg">
        <?= wp_get_attachment_image($banner['image'] ?? '', 'large', false, array(
            'class' => 'bg-image',
            'loading' => 'lazy',
            'decoding' => 'async'
        )); ?>
        <div class="banner-texts g-padding">
            <div class="texts">
                <?php if(!empty($banner['title'])): ?>
                    <h2 class="r d2 h2"><?= $banner['title']; ?></h2>
                <?php endif; if(!empty($banner['subtitle'])): ?>
                    <p class="r d3 g-text"><?= $banner['subtitle']; ?></p>
                <?php endif; ?>
            </div>
            <?php if(!empty($banner['text_link'])): ?>
                <span class="text-link sub"><?= $banner['text_link']; ?></span>
            <?php endif; ?>
        </div>
    </div>
    <?php if(!empty($cta)): ?>
        </a>
    <?php endif; ?>
</section>
                    