<?php
// $script_handle = 'text_column_with_cta-js';
// wp_enqueue_script(
//     $script_handle,
//     get_template_directory_uri() . '/js/partials-min/text_column_with_cta.min.js',
//     array('jquery'),
//     null,
//     true
// );
/**
 * 
 * Partial Name: text_column_with_cta
 * 
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
$t_content = get_sub_field('text_content_group');

if ( ! is_array( $t_content ) ) {
    $t_content = array();
}

$cta = isset( $t_content['call_to_action'] ) && is_array( $t_content['call_to_action'] ) ? $t_content['call_to_action'] : array();

if(!empty($t_content['label']) || !empty($t_content['description'])):
?>
<section class="text-column-with-cta-partial-4a30c8" style="color:<?= $t_content['text_color'] ?? '#15130F'; ?> !important; background: <?= $t_content['bg_color'] ?? '#F4F1EC'; ?>">
    <div class="content g-padding text-center mx-auto" style="max-width: <?= $t_content['width'] ?? 400; ?>px;">
        <?php if(!empty($t_content['label'])): ?>
            <span class="eyebrow"><?= $t_content['label']; ?></span>
        <?php endif; if(!empty($t_content['description'])): ?>
            <div class="description">
                <?= $t_content['description']; ?>
            </div>
        <?php endif; if(!empty($cta['link']) && is_array($cta['link'])): $a = $cta['link']; ?>
            <a href="<?= $a['url']; ?>" target="<?= $a['target'] ?? '_self'; ?>" class="call-to-action cta-black mx-auto">
                <?= $cta['text'] ?? 'Reservar reunión →'; ?>
            </a>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>