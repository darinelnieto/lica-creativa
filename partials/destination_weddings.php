<?php
// $script_handle = 'destination_weddings-js';
// wp_enqueue_script(
//     $script_handle,
//     get_template_directory_uri() . '/js/partials-min/destination_weddings.min.js',
//     array('jquery'),
//     null,
//     true
// );
/**
 * 
 * Partial Name: destination_weddings
 * 
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
$dest = get_sub_field('destination_group');

if ( ! is_array( $dest ) ) {
    $dest = array();
}

$dest_list = isset( $dest['list'] ) && is_array( $dest['list'] ) ? $dest['list'] : array();

if(!empty($dest_list)):
$counter = 0;
$roman_numbers = array(
    1 => 'I',
    2 => 'II',
    3 => 'III',
    4 => 'IV',
    5 => 'V',
    6 => 'VI',
    7 => 'VII',
    8 => 'VIII',
    9 => 'IX',
    10 => 'X',
);
?>
<section class="destination-weddings-partial-78ebfd pad bg-cream">
    <div class="content g-padding">
        <div class="title-content">
            <?php if(!empty($dest['title'])): ?>
                <h2 class="r d2"><?= $dest['title']; ?></h2>
            <?php endif; if(!empty($dest['label'])): ?>
                <p class="eyebrow r d3 black"><?= $dest['label']; ?></p>
            <?php endif; ?>
        </div>
        <div class="grid-cards">
            <?php foreach($dest_list as $item):
                if ( ! is_array( $item ) ) {
                    continue;
                }

                $cta = isset( $item['link'] ) && is_array( $item['link'] ) ? $item['link'] : array();
                $counter++;
                $key = $roman_numbers[$counter] ?? (string)$counter;
            ?>
                <a href="<?= $cta['url'] ?? '' ?>" target="<?= $cta['target'] ?? '_self' ?>" class="g-item reveal in ">
                    <?= wp_get_attachment_image($item['image'] ?? '', 'large', false, array(
                        'class' => 'feature-image',
                        'loading' => 'lazy',
                        'decoding' => 'async'
                    )); ?>
                    <div class="texts">
                            <span class="label"><?= $key; ?> <?php if(!empty($item['label'])){ echo '- ' . $item['label']; }; ?></span>
                        <?php if(!empty($item['name'])): ?>
                            <p class="name h3"><?= $item['name']; ?></p>
                        <?php endif; ?>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>