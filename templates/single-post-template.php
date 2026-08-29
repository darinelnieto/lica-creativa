   
<?php
/**
 * 
 * Template Name: single-post
 * 
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
get_header();
$type_c = get_field('content_repeater');
?>
<main id="single-post-template-62d478">
    <?php get_template_part('partials/single-blog/blog-hero'); ?>
    <?php 
        if(!empty($type_c)){
            foreach($type_c as $item){
                if($item['type_content'] === 'text_content'){
                    get_template_part('partials/single-blog/text-content', null, array(
                        'item' => $item,
                    ));
                }elseif($item['type_content'] === 'gallery_slide'){
                    get_template_part('partials/single-blog/gallery-slide', null, array(
                        'item' => $item,
                    ));
                }else{
                    get_template_part('partials/single-blog/text-and-slide', null, array(
                        'item' => $item,
                    ));
                }
            }
        }
    ?>
</main>
<?php get_footer(); ?>