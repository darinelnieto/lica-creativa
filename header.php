<?php
/**
 * 
 * Header.
 *
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>
<!DOCTYPE html>
<html class="no-js" <?php language_attributes(); ?>>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
  <title><?php wp_title('|', true, 'right'); ?> <?php bloginfo('name'); ?></title>
  <meta name="description" content="">
  <meta name="author" content="">
  <meta name="viewport" content="width=device-width">
  <link rel="pingback" href="<?php bloginfo('pingback_url'); ?>" />
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<div <?php if ( is_page_template( 'templates/under-construction-template.php' ) ) : ?> id="page"<?php endif; ?>> <!-- +Page container -->

  <header id="header-wrapper" class="<?php if ( !is_page_template( 'templates/under-construction-template.php' ) ): ?>home<?php endif; ?>">
    <?php get_template_part('/partials/globals/header'); ?>
  </header>