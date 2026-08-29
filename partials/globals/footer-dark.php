<?php
// $script_handle = 'footer-dark-js';
// wp_enqueue_script(
//     $script_handle,
//     get_template_directory_uri() . '/js/partials-min/footer-dark.min.js',
//     array('jquery'),
//     null,
//     true
// );
/**
 * 
 * Partial Name: footer-dark
 * 
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
$logo = get_field('logo', 'option');
$text_brand = get_field('text_brand', 'option');
$s_networks = get_field('social_networks', 'option');
$cr = get_field('copyright', 'option');
$nav_menu = get_field('nav_menu', 'option');
?>
<section class="footer-dark-partial-c3c757">
    <div class="content g-padding">
        <div class="top">
            <div class="brand">
                <?= wp_get_attachment_image($logo ?? '', 'large', false, array(
                    'class' => 'logo-footer',
                    'loading' => 'lazy',
                    'decoding' => 'async'
                )); ?>
                <?php if(!empty($text_brand)): ?>
                    <p class="text-brand"><?= $text_brand; ?></p>
                <?php endif; ?>
            </div>
            <?php if(!empty($nav_menu)): foreach($nav_menu as $item): ?>
                <div class="menu-content">
                    <?php if(!empty($item['label'])): ?>
                        <h2 class="lable cream g-text">
                            <?= $item['label']; ?>
                        </h2>
                    <?php endif; if(!empty($item['menu_name'])): ?>
                        <div class="nav">
                            <?php wp_nav_menu([
                                'menu' => $item['menu_name']
                            ]); ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; endif; ?>
        </div>
        <div class="bottom">
            <?php if(!empty($cr)): ?>
                <p class="copyright r d5"><?= $cr; ?></p>
            <?php endif; if(!empty($s_networks)): ?>
                <div class="socials r d5">
                    <?php foreach($s_networks as $item): $cta = $item['link']; ?>
                        <a href="<?= $cta['url'] ?? '#'; ?>" target="<?= $cta['target'] ?? '_self' ?>"><?= $cta['title'] ?? 'Instagram' ?></a>
                    <?php endforeach ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
                    