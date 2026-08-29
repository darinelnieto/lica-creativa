<?php
// $script_handle = 'generic_banner-js';
// wp_enqueue_script(
//     $script_handle,
//     get_template_directory_uri() . '/js/partials-min/generic_banner.min.js',
//     array('jquery'),
//     null,
//     true
// );
/**
 * 
 * Partial Name: generic_banner
 * 
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
$g_banner = get_sub_field('g_banner');
if ( ! is_array( $g_banner ) ) {
    $g_banner = array();
}
?>
<section class="generic-banner-partial-0a7991">
    <?= wp_get_attachment_image($g_banner['main_image'] ?? '', 'large', false, array(
        'class' => 'hero-image',
        'fetchpriority' => 'high',
        'loading' => 'eager',
    )); ?>
    <div class="hero-texts g-padding">
        <h<?= $g_banner['headding_type'] ?? '1'; ?> class="title"><?= $g_banner['title'] ?? the_title(); ?></h<?= $g_banner['headding_type'] ?? '1'; ?>>
        <?php if(!empty($g_banner['label'])): ?>
            <span class="eyebrow"><?= $g_banner['label']; ?></span>
        <?php endif; ?>
    </div>
</section>
                    