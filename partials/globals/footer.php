<?php
// $script_handle = 'footer-js';
// wp_enqueue_script(
//     $script_handle,
//     get_template_directory_uri() . '/js/partials-min/footer.min.js',
//     array('jquery'),
//     null,
//     true
// );
/**
 * 
 * Partial Name: footer
 * 
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
$label = get_field('label', 'option');
$contact = get_field('contact', 'option');
$s_networks = get_field('social_networks', 'option');
?>
<section class="footer-partial-088a7a">
    <?php if(!empty($contact)): ?>
        <div class="contact r d5">
            <div class="label"><?= $label; ?></div>
            <?php foreach($contact as $item): if($item['enable_link'] === true): ?>
                <a href="<?= $item['link']['url'] ?? '#'; ?>" target="<?= $item['link']['target'] ?? '_self'; ?>"><?= $item['link']['title'] ?? 'hola@licacreativa.com'; ?></a>
            <?php else: ?>
                <span><?= $item['text']; ?></span>
            <?php endif; endforeach; ?>
        </div>
    <?php endif; if(!empty($s_networks)): ?>
        <div class="socials r d5">
            <?php foreach($s_networks as $item): $cta = $item['link']; ?>
                <a href="<?= $cta['url'] ?? '#'; ?>" target="<?= $cta['target'] ?? '_self' ?>"><?= $cta['title'] ?? 'Instagram' ?></a>
            <?php endforeach ?>
        </div>
    <?php endif; ?>
</section>
                    