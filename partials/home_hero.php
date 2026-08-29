<?php
$script_handle = 'home_hero-js';
wp_enqueue_script(
    $script_handle,
    get_template_directory_uri() . '/js/partials-min/home_hero.min.js',
    array('jquery'),
    null,
    true
);
/**
 * 
 * Partial Name: home_hero
 * 
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
$hero = get_sub_field('hero_content');

if ( ! is_array( $hero ) ) {
    $hero = array();
}
?>
<section class="home-hero-partial-e61ff7">
    <div class="hero-media bg">
        <?php if(!empty($hero['enable_video'])): $video = $hero['video'] ?? ''; ?>
            <video class="desktop" id="video" autoplay muted loop playsinline preload="auto">
                <source src="<?= $video ?? ''; ?>" type="video/mp4">
                Tu navegador no soporta video HTML5.
            </video>
        <?php else: $bg = $hero['image']; 
            echo wp_get_attachment_image($bg ?? '', 'large', false, array(
                    'fetchpriority' => 'high',
                    'loading' => 'eager',
                    'onload'  => "this.classList.add('loaded')",
                    'onerror' => "this.style.display='none'",
                ));
        endif; ?>
    </div>
    <div class="hero-texts">
        <?php if(!empty($hero['title'])): ?>
            <h1 class="r d1 h1"><?= $hero['title']; ?></h1>
        <?php endif; ?>
        <div class="end-text">
            <?php if(!empty($hero['description'])): ?>
                <p class="sub r d3"><?= $hero['description'] ?></p>
            <?php endif; if(!empty($hero['scrolling_tag'])): ?>
                <span class="scroll-tag r d3"><?= $hero['scrolling_tag']; ?></span>
            <?php endif; ?>
        </div>
    </div>
</section>   