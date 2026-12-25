<?php
/**
 * Shortcode documentation for the Location Finder.
 *
 * Output is escaped inline at each echo rather than pre-escaped into
 * variables, so the escaping is verifiable at the point of output.
 * shortcodes.js adds the filter and the copy buttons; without it the
 * page still lists every attribute.
 *
 * @package Locfinder
 */

use Locfinder\Admin\Admin;

if (!defined('ABSPATH')) {
	exit;
}

$locfinderOn          = __('On', 'locfinder');
$locfinderOff         = __('Off', 'locfinder');
$locfinderSiteSetting = __('Site setting', 'locfinder');

// Each group: title, a sample shortcode, then rows of
// [attribute, default, description, example, needs Pro].
$locfinderGroups = [
	[
		'title'   => __('Search form', 'locfinder'),
		'example' => '[locfinder keyword_search="0" category_search="0" default_radius="25"]',
		'rows'    => [
			['keyword_search', $locfinderOn, __('Show or hide the keyword field.', 'locfinder'), 'keyword_search="0"', false],
			['address_search', $locfinderOn, __('Show or hide the address field. Requires Google Maps.', 'locfinder'), 'address_search="0"', false],
			['radius_search', $locfinderOn, __('Show or hide the distance dropdown. Requires Google Maps.', 'locfinder'), 'radius_search="0"', false],
			['category_search', $locfinderOn, __('Show or hide the category dropdown.', 'locfinder'), 'category_search="0"', false],
			['default_radius', $locfinderSiteSetting, __('Set the distance selected when the page loads. 0 means any distance, and other values use the closest distance in the dropdown.', 'locfinder'), 'default_radius="25"', false],
			['taxonomy', $locfinderSiteSetting, __('Filter by another taxonomy registered for locations. To use it in the block editor too, register it with show_in_rest.', 'locfinder'), 'taxonomy="service_area"', true],
		],
	],
	[
		'title'   => __('Search labels and text', 'locfinder'),
		'example' => '[locfinder search_button_label="Find a store" address_placeholder="Enter your ZIP code"]',
		'rows'    => [
			['keyword_placeholder', $locfinderSiteSetting, __('Set the placeholder in the keyword field.', 'locfinder'), 'keyword_placeholder="Search services…"', false],
			['address_placeholder', $locfinderSiteSetting, __('Set the placeholder in the address field.', 'locfinder'), 'address_placeholder="Enter your ZIP code"', false],
			['search_button_label', $locfinderSiteSetting, __('Set the text on the search button.', 'locfinder'), 'search_button_label="Find a store"', false],
			['radius_label', $locfinderSiteSetting, __('Set the screen reader label for the distance dropdown.', 'locfinder'), 'radius_label="Search radius"', false],
			['category_label', $locfinderSiteSetting, __('Set the screen reader label for the category dropdown.', 'locfinder'), 'category_label="Filter by category"', false],
			['any_distance_text', $locfinderSiteSetting, __('Set the first option in the distance dropdown.', 'locfinder'), 'any_distance_text="Any distance"', false],
			['all_categories_text', $locfinderSiteSetting, __('Set the first option in the category dropdown.', 'locfinder'), 'all_categories_text="All categories"', false],
		],
	],
	[
		'title'   => __('Results layout', 'locfinder'),
		'example' => '[locfinder results_layout="grid" grid_cols="2" posts_per_page="12"]',
		'rows'    => [
			['results_layout', $locfinderSiteSetting, __('Display results in a grid or list.', 'locfinder'), 'results_layout="grid"', false],
			['results_position', $locfinderSiteSetting, __('Place results below, left or right of the map.', 'locfinder'), 'results_position="left"', false],
			['grid_cols', '3', __('Set the number of columns in the grid.', 'locfinder'), 'grid_cols="2"', false],
			['results_columns', $locfinderSiteSetting, __('Set 1 or 2 columns when results are beside the map.', 'locfinder'), 'results_columns="1"', false],
			['full_width', $locfinderOff, __('Use the full width on desktop when results are beside the map.', 'locfinder'), 'full_width="1"', false],
			['posts_per_page', $locfinderSiteSetting, __('Set how many results appear per page.', 'locfinder'), 'posts_per_page="12"', false],
			['orderby', $locfinderSiteSetting, __('Sort by post_title, date or rand.', 'locfinder'), 'orderby="date"', false],
			['order', $locfinderSiteSetting, __('Set the sort direction, ASC or DESC.', 'locfinder'), 'order="DESC"', false],
		],
	],
	[
		'title'   => __('Result details', 'locfinder'),
		'example' => '[locfinder show_image="1" show_hours="1" show_email="1"]',
		'rows'    => [
			['show_image', $locfinderOff, __('Show the thumbnail image.', 'locfinder'), 'show_image="1"', false],
			['show_excerpt', $locfinderOff, __('Show a short excerpt.', 'locfinder'), 'show_excerpt="1"', false],
			['show_address', $locfinderOn, __('Show the address.', 'locfinder'), 'show_address="0"', false],
			['show_phone', $locfinderOn, __('Show the phone number.', 'locfinder'), 'show_phone="0"', false],
			['show_email', $locfinderOff, __('Show the email address.', 'locfinder'), 'show_email="1"', false],
			['show_website', $locfinderOn, __('Show the website link.', 'locfinder'), 'show_website="0"', false],
			['show_hours', $locfinderOff, __('Show the opening hours.', 'locfinder'), 'show_hours="1"', false],
			['show_categories', $locfinderOn, __('Show the category list.', 'locfinder'), 'show_categories="0"', false],
			['show_directions', $locfinderOn, __('Show the directions link.', 'locfinder'), 'show_directions="0"', false],
			['show_open_badge', $locfinderSiteSetting, __('Show the Open now or Closed now badge.', 'locfinder'), 'show_open_badge="0"', true],
			['link_title', $locfinderOn, __('Link the title to the location’s page.', 'locfinder'), 'link_title="0"', false],
			['title_html_tag', 'h2', __('Set the HTML tag for titles.', 'locfinder'), 'title_html_tag="h3"', false],
			['view_details_label', $locfinderSiteSetting, __('Set the text of the View details link.', 'locfinder'), 'view_details_label="See location"', false],
		],
	],
	[
		'title'   => __('Map', 'locfinder'),
		'example' => '[locfinder pin_color="#FF5733"]',
		'rows'    => [
			['pin_color', $locfinderSiteSetting, __('Set the pin color for this map.', 'locfinder'), 'pin_color="#FF5733"', false],
		],
	],
];

// Pro's features are active when it has hooked the Open now badge, as in BlockRegistrar.
$locfinderShowProLink = !has_filter('locfinder/pro/open_now_badge') && defined('LOCFINDER_PRO_URL') && LOCFINDER_PRO_URL !== '';

/**
 * Prints a code sample with its copy button (hidden until shortcodes.js
 * shows it).
 *
 * @param  string $code  The text shown and copied.
 * @param  string $extra Escaped markup after the code, e.g. the Pro badge.
 * @return void
 */
$locfinderCode = static function (string $code, string $extra = ''): void {
	printf(
		'<div class="locfinder-shortcode-docs__code"><code>%1$s</code>%2$s<button type="button" class="locfinder-shortcode-docs__copy" data-copy="%3$s" aria-label="%4$s" hidden>'
		. '<svg class="locfinder-shortcode-docs__copy-icon" aria-hidden="true" focusable="false" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/></svg>'
		. '<svg class="locfinder-shortcode-docs__copied-icon" aria-hidden="true" focusable="false" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="m5 12 5 5 9-10"/></svg>'
		. '</button></div>',
		esc_html($code),
		$extra, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by the caller (Admin::proBadge()).
		esc_attr($code),
		/* translators: %s: The shortcode or attribute being copied. */
		esc_attr(sprintf(__('Copy %s', 'locfinder'), $code))
	);
};
?>

<div class="locfinder-shortcode-docs" data-locfinder-shortcodes>
	<section class="locfinder-card locfinder-shortcode-docs__intro">
		<div>
			<h2 class="locfinder-shortcode-docs__title"><?php esc_html_e('Shortcodes', 'locfinder'); ?></h2>
			<p class="locfinder-shortcode-docs__lead"><?php esc_html_e('Add a location finder to any page or post.', 'locfinder'); ?></p>
			<p class="locfinder-shortcode-docs__note"><?php esc_html_e('In the block editor, the Location Finder block has the same options with previews.', 'locfinder'); ?></p>
		</div>
		<div class="locfinder-shortcode-docs__samples">
			<div>
				<p class="locfinder-shortcode-docs__label"><?php esc_html_e('Basic', 'locfinder'); ?></p>
				<?php $locfinderCode('[locfinder]'); ?>
			</div>
			<div>
				<p class="locfinder-shortcode-docs__label"><?php esc_html_e('With Pro', 'locfinder'); ?></p>
				<?php $locfinderCode('[locfinder taxonomy="service_area"]', Admin::proBadge()); ?>
				<?php if ($locfinderShowProLink) : ?>
					<a class="locfinder-shortcode-docs__pro-link" href="<?php echo esc_url(LOCFINDER_PRO_URL); ?>" target="_blank" rel="noopener noreferrer">
						<?php esc_html_e('Get Location Finder Pro', 'locfinder'); ?><span class="screen-reader-text"> <?php esc_html_e('(opens in a new tab)', 'locfinder'); ?></span><span aria-hidden="true"> &rarr;</span>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="locfinder-card locfinder-shortcode-docs__intro">
		<div>
			<h2 class="locfinder-shortcode-docs__title"><?php esc_html_e('Attributes', 'locfinder'); ?></h2>
			<p class="locfinder-shortcode-docs__lead"><?php esc_html_e('On and off accept 1/0, true/false or yes/no. Leave one out to use its default.', 'locfinder'); ?></p>
		</div>
		<div class="locfinder-shortcode-docs__filter" data-filter hidden>
			<label for="locfinder-shortcode-filter"><?php esc_html_e('Filter attributes', 'locfinder'); ?></label>
			<input type="search" id="locfinder-shortcode-filter" placeholder="<?php esc_attr_e('e.g. radius, label, hours', 'locfinder'); ?>" aria-describedby="locfinder-shortcode-count" autocomplete="off">
			<p id="locfinder-shortcode-count" class="locfinder-shortcode-docs__count" role="status" data-count></p>
		</div>
	</section>

	<?php foreach ($locfinderGroups as $locfinderIndex => $locfinderGroup) : ?>
		<?php $locfinderHeading = 'locfinder-shortcode-group-' . $locfinderIndex; ?>
		<section class="locfinder-card locfinder-shortcode-docs__group" aria-labelledby="<?php echo esc_attr($locfinderHeading); ?>" data-group>
			<h3 id="<?php echo esc_attr($locfinderHeading); ?>" class="locfinder-shortcode-docs__group-title"><?php echo esc_html($locfinderGroup['title']); ?></h3>
			<?php $locfinderCode($locfinderGroup['example']); ?>
			<table class="locfinder-shortcode-docs__table">
				<thead>
					<tr>
						<th scope="col"><?php esc_html_e('Attribute', 'locfinder'); ?></th>
						<th scope="col"><?php esc_html_e('Description', 'locfinder'); ?></th>
						<th scope="col"><?php esc_html_e('Example', 'locfinder'); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($locfinderGroup['rows'] as [$locfinderName, $locfinderDefault, $locfinderDescription, $locfinderExample, $locfinderPro]) : ?>
						<tr data-search="<?php echo esc_attr($locfinderName . ' ' . $locfinderDescription); ?>">
							<th scope="row">
								<span class="locfinder-shortcode-docs__name"><code><?php echo esc_html($locfinderName); ?></code><?php echo $locfinderPro ? Admin::proBadge() : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in Admin::proBadge(). ?></span>
								<span class="locfinder-shortcode-docs__default">
									<?php
									/* translators: %s: The attribute's default, e.g. "On" or "Site setting". */
									echo esc_html(sprintf(__('Default: %s', 'locfinder'), $locfinderDefault));
									?>
								</span>
							</th>
							<td><?php echo esc_html($locfinderDescription); ?></td>
							<td><?php $locfinderCode($locfinderExample); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</section>
	<?php endforeach; ?>

	<p class="locfinder-card locfinder-shortcode-docs__empty" data-empty hidden></p>
	<p class="screen-reader-text" aria-live="polite" data-copy-status></p>
</div>
