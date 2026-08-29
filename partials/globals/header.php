<?php
$script_handle = 'header-js';
wp_enqueue_script(
    $script_handle,
    get_template_directory_uri() . '/js/partials-min/header.min.js',
    array('jquery'),
    null,
    true
);
/**
 * 
 * Partial Name: header
 * 
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
$logo = get_field('logo', 'option');
$label = get_field('label', 'option');
?>
<div class="header-partial-b3c1ef">
    <a href="<?= home_url(); ?>" class="brand r">
      <?= wp_get_attachment_image($logo, 'large', false, array(
		'class' => 'name',
		'fetchpriority' => 'high',
        'loading' => 'eager',
		'style' => 'width: 71px; height:auto;'
	  )); ?>
    </a>
    <?php wp_nav_menu(array(
        'menu' => 'Header menu',
        'fallback_cb'    => false,
        'container'      => 'nav',
        'container_class' => 'navlinks'
    )); ?>
    <button class="menu-btn">
        <span class="bar top"></span>
        <span class="bar center"></span>
        <span class="bar bottom"></span>
    </button>
</div>