<?php
/**
 * 
 * Footer template.
 *
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>

<footer id="footer-wrapper">
    <?php if(is_page_template( 'templates/under-construction-template.php' ) ){
        get_template_part('partials/globals/footer');
    }else{
        get_template_part('partials/globals/footer-dark');
    }; ?>
</footer>

</div>

<?php wp_footer(); ?>
</body>
</html>