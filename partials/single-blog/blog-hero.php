<?php
// $script_handle = 'blog-hero-js';
// wp_enqueue_script(
//     $script_handle,
//     get_template_directory_uri() . '/js/partials-min/blog-hero.min.js',
//     array('jquery'),
//     null,
//     true
// );
/**
 * 
 * Partial Name: blog-hero
 * 
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
$hero = get_field('hero_group');
$is_video = $hero['use_video'];
$post_id = get_the_ID() ?: get_queried_object_id();
?>
<section class="blog-hero-partial-4e90ec">
    <?php if($is_video): ?>
        <video class="video" id="video" autoplay muted loop playsinline preload="auto">
            <source src="<?= $hero['video'] ?? ''; ?>" type="video/mp4">
            Tu navegador no soporta video HTML5.
        </video>
    <?php else:  ?>
        <?php
        $thumbnail_attrs = array(
            'class' => 'hero-image',
            'fetchpriority' => 'high',
            'loading' => 'eager',
            'decoding' => 'async',
        );

        if (!empty($hero['image_attrs']) && is_array($hero['image_attrs'])) {
            $thumbnail_attrs = array_merge($thumbnail_attrs, $hero['image_attrs']);
        }
        ?>
        <?= get_the_post_thumbnail($post_id, 'large', $thumbnail_attrs); ?>
    <?php endif; ?>
    <div class="hero-texts g-padding">
        <h1 class="title"><?= $hero['title'] ?? the_title(); ?></h1>
        <?php if(!empty($hero['label'])): ?>
            <span class="eyebrow"><?= $hero['label']; ?></span>
        <?php endif; ?>
    </div>
</section>
                    