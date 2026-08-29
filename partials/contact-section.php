<?php
// $script_handle = 'contact-section-js';
// wp_enqueue_script(
//     $script_handle,
//     get_template_directory_uri() . '/js/partials-min/contact-section.min.js',
//     array('jquery'),
//     null,
//     true
// );
/**
 * 
 * Partial Name: contact-section
 * 
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
$contact = get_sub_field('contact');
$left = $contact['left'];
$right = $contact['right'];
?>
<section class="contact-section-partial-aeafa2">
    <div class="wrap g-padding">
        <div class="contact-info">
            <div class="title-content">
                <?php if(!empty($left['title'])): ?>
                    <h2 class="title r d2"><?= $left['title']; ?></h2>
                <?php endif; if(!empty($left['label'])): ?>
                    <span class="eyebrow r d3"><?= $left['label']; ?></span>
                <?php endif; ?>
            </div>
            <?php if(!empty($left['list'])): ?>
                <ul class="contact-list">
                    <?php foreach($left['list'] as $item): ?>
                        <li class="contact-item">
                            <?php if(!empty($item['link'])): ?>
                                <a href="<?= $item['link']['url']; ?>" target="<?= $item['link']['target'] ?? '_selft'; ?>" class="contact-link">
                            <?php endif; ?>
                                <div class="line">
                                    <?php if(!empty($item['label'])): ?>
                                        <span><?= $item['label']; ?></span>
                                    <?php endif; echo $item['item'] ?? ''; ?>
                                </div>
                            <?php if(!empty($item['link'])): ?>
                                </a>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
        <div class="form">

        </div>
    </div>
</section>