<?php
/**
 * 
 * Default archive.
 *
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
$posttype = get_queried_object();
get_template_part('templates/home-template', null, ['term_id' => $posttype->term_id]);
?>