<?php
$script_handle = 'slide-post-blog-js';
wp_enqueue_script(
    $script_handle,
    get_template_directory_uri() . '/js/partials-min/slide-post-blog.min.js',
    array('jquery'),
    null,
    true
);
/**
 * 
 * Partial Name: slide-post-blog
 * 
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
$slide = get_sub_field('slide_group');
if(!empty($slide['slide'])):
?>
<section class="slide-post-blog-partial-154eb7 pad bg-cream">
    <div class="content">
        <div class="title-content g-padding">
            <?php if(!empty($slide['title'])): ?>
                <h2 class="title r d3"><?= $slide['title']; ?></h2>
            <?php endif; if(!empty($slide['label'])): ?>
                <p class="eyebrow r d3 black"><?= $slide['label']; ?></p>
            <?php endif; ?>
        </div>
        <div class="wedding-list">
            <?php foreach($slide['slide'] as $item): ?>
                <div class="wedding">
                    <?php if(!empty($item['taxonomi_name'])): ?>
                        <h3 class="subtitle r d3 mb-4 g-padding"><?= $item['taxonomi_name']; ?></h3>
                    <?php endif; if(!empty($item['event_list'])): 
                        foreach($item['event_list'] as $event): $gallery = get_field('g_gallery', (int) $event); ?>
                        <a href="<?= get_permalink($event); ?>" class="event-item row">
                            <div class="col-12 col-md-2">
                                <h4 class="event-name r d4 g-padding"><?= get_the_title($event); ?></h4>
                            </div>
                            <?php if(!empty($gallery)): ?>
                                <div class="col-12 col-md-10 r d4">
                                    <div class="gallery-slide owl-carousel">
                                        <?php foreach($gallery as $img): ?>
                                            <?php
                                            $original_width = (int) ($img['width'] ?? 0);
                                            $item_width = $original_width > 0 ? (int) round($original_width * 0.4) : 0;
                                            ?>
                                            <div class="item"<?= $item_width > 0 ? ' style="width: ' . esc_attr($item_width) . 'px"' : ''; ?>>
                                                <?= wp_get_attachment_image($img['ID'] ?? '', 'large', false, array(
                                                    'class' => 'item-image',
                                                    'loading' => 'lazy',
                                                    'decoding' => 'async'
                                                )) ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>