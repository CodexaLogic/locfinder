<?php
/**
 * Registers shortcodes for the plugin.
 *
 * @package Locfinder
 */

namespace Locfinder\Frontend;

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Handles the registration and rendering of the location finder shortcode.
 */
class Shortcode {

	/**
	 * Registers all plugin shortcodes with WordPress.
	 *
	 * @return void
	 */
	public function register(): void {
		add_shortcode('locfinder', [$this, 'render']);
	}

	/**
	 * Renders the location finder shortcode.
	 *
	 * Enqueues the locator assets first, so the locator works wherever it is
	 * rendered (post content, templates, widgets, patterns, page builders),
	 * then buffers the map view template and returns it as a string.
	 *
	 * @param  array|string $atts Shortcode attributes, or '' when none are given. Read by views/map.php.
	 * @return string             Rendered HTML output.
	 */
	public function render(array|string $atts): string { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.Found -- views/map.php reads $atts.
		Frontend::enqueueLocatorAssets();

		ob_start();
		include LOCFINDER_DIR . 'includes/Frontend/views/map.php';
		return (string) ob_get_clean();
	}
}
