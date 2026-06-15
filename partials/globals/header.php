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
      <span class="name"><?= $logo['title'] ?? ''; ?></span>
      <span class="tag"><?= $logo['short_description'] ?? ''; ?></span>
    </a>
    <p class="meta r d1"><?= $label ?? ''; ?></p>
</div>