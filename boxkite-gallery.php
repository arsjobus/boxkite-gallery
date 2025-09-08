<?php
/*
Plugin Name: Boxkite Gallery
Description: Minimalist Image Gallery - Shortcode
Version:     1.1.0
License:     GPL2
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: boxkite-gallery
Domain Path: /languages
*/

defined( 'ABSPATH' ) or die( 'No script kiddies please!' );

function boxkite_output_gallery($atts) {
	static $instance_count = 0;
	
	$DELIMITER = ',';
	
	$html_code = "";
	
	$imageids = !empty($atts['imageids']) ? $atts['imageids'] : "";
	$width    = !empty($atts['width']) ? intval($atts['width']) : 0;
	$height   = !empty($atts['height']) ? intval($atts['height']) : 0;
	
	if (strpos($imageids, $DELIMITER))
		$imageids = explode($DELIMITER, $imageids);
	else
		$imageids = [$imageids];
	
	// Return empty string in the case that there are no image ids.
	if ($imageids <= 0) return "";
	else $instance_count++;
	
	// Validate image ids
	
	$html_code .= "<div class='grid'>" .
		"<div class='grid-sizer'>" .
		"<div class='gutter-sizer'>";
	
	foreach ($imageids as $imageid) {
		$image_src = wp_get_attachment_image_src(intval($imageid), "full")[0];
		
		$image_title = get_post_meta(intval($imageid), '_wp_attachment_image_alt', true);
		
		$dimensions = 'thumbnail';
		
		if ($width > 0 && $height > 0)
			$dimensions = [$width, $height];		
		
		$html_code .= "<div class='grid-item'>";

		$html_code .= "<a href='${image_src}' data-lightbox='gallery-${instance_count}' data-title='${image_title}'>";

		$html_code .= wp_get_attachment_image(intval($imageid), $dimensions, false, ['style' => 'width: 100%; height: auto;']);
		
		$html_code .= "</a></div>";
	}
	
	$html_code .= "</div></div></div>";
	
	return $html_code;
}
add_shortcode('bkgallery','boxkite_output_gallery');

function boxkite_gallery_scripts() {
	$plugin_dir_url = plugin_dir_url(__FILE__);
	
	wp_enqueue_style('lightbox', $plugin_dir_url . 'assets/css/lightbox.css', array(), null, false);
	wp_enqueue_script('lightbox', $plugin_dir_url . 'assets/js/lightbox.js', array(), '2.9.0', true);
}
add_action('wp_enqueue_scripts', 'boxkite_gallery_scripts');