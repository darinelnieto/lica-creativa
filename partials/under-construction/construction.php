<?php
// $script_handle = 'construction-js';
// wp_enqueue_script(
//     $script_handle,
//     get_template_directory_uri() . '/js/partials-min/construction.min.js',
//     array('jquery'),
//     null,
//     true
// );
/**
 * 
 * Partial Name: construction
 * 
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
$label = get_field('eyebrow_label');
$title = get_field('title');
$subtitle = get_field('subtitle');
$cta = get_field('call_to_action');
$cta_txt = get_field('cta_text');
?>
<section class="construction-partial-f2a1dc">
    <?php if(!empty($label)): ?>
        <span class="eyebrow r d1"><?= $label; ?></span>
    <?php endif; if(!empty($title)): ?>
        <h1 class="r d2"><?= $title; ?></h1>
    <?php endif; if(!empty($subtitle)): ?>
        <p class="sub r d3"><?= $subtitle; ?></p>
    <?php endif; if(!empty($cta)): ?>
        <a href="<?= $cta['url']; ?>" target="<?= $cta['target'] ?? ''; ?>" class="cta r d4"><?= $cta_txt ?? 'Contáctanos'; ?> <span class="arrow">→</span></a>
    <?php endif; ?>
</section>
                    