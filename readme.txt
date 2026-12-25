=== Location Finder – Store Locator & Resource Directory ===
Contributors: codexalogic
Donate link: https://buy.stripe.com/00wbJ3eAG6ePbaLbGQbEA00
Tags: store locator, location finder, resource directory, business directory, google maps

Requires at least: 6.5
Requires PHP:      8.0
Tested up to:      7.2
Stable tag:        1.8.0
License:           GPLv2 or later
License URI:       https://www.gnu.org/licenses/gpl-2.0.html

Launch a store locator or directory of services and resources on your site in minutes with search, filters, flexible layouts and optional Google Maps.

== Description ==

Launch a store locator or directory of services and resources on your site in minutes. Help visitors find what they need with keyword search, category filters, and list or grid layouts.

Google Maps is optional. Enable it to add an interactive map, address search, and radius filtering.

Choose which details appear in each listing, including images, descriptions, addresses, contact information, and hours. Add your locator or directory to a page using the Location Finder block or the [locfinder] shortcode.

These core features are included in the free version. Location Finder Pro adds custom taxonomy filtering, custom radius options, distance display, customizable result templates, and advanced map styling.

Full documentation and setup guide: [https://codexalogic.com/documentation/getting-started-with-location-finder/](https://codexalogic.com/documentation/getting-started-with-location-finder/)

= Highlights =
* Create store locators, business directories, service listings, and resource directories.
* Name your directory: Locations, Stores, Programs, Services, and more, or a name of your own choosing.
* Run a searchable directory with or without Google Maps.
* Search by keyword and filter by category.
* Display results in a list or grid layout.
* Enable Google Maps for interactive map pins, address search, radius filtering, and autocomplete when adding addresses.
* Show or hide listing details, including images, descriptions, addresses, phone numbers, email addresses, websites, and hours.
* Give each listing its own detail page.
* Embed your directory with the Location Finder block or [locfinder] shortcode.
* Use the automatically created directory page or choose your own.
* Built with accessibility in mind: semantic markup, screen reader announcements for search results, and support for reduced motion.
* Translation-ready (i18n).

= Location Finder Pro =
* Set your own distance choices for radius search, in place of the built-in 10, 25, 50, and 75.
* Filter listings by any registered taxonomy, beyond Location Categories, so visitors can narrow results by service area, amenity, or other custom terms.
* Distance display on each result for geolocated or radius searches.
* A custom result layout: choose which details each result shows, in any order, with your own text.
* Custom map styling (JSON), custom pin icons, and per-category pin colors and icons.
* Show an "Open Now" or "Closed Now" badge based on each listing's hours and your site's timezone.
* Import locations from a CSV file to add or update many at once, and export them to back them up or move them to another site.

= Use Cases =
**Store and Branch Locator**
Help customers find nearby stores, branches, dealers, or service centers. Display addresses, business hours, contact information, and directions in one place.

**Program and Service Directories**
Organize programs and services into a searchable directory. Help visitors explore available support, filter by category, and find nearby services when location search is enabled.

**Office, Campus, or Venue Maps**
Map offices, campus buildings, or venues and provide addresses, contact details, and directions to help visitors plan their trip.

**Resource Directory for Nonprofits and Municipalities**
Connect community members with public services, assistance programs, and local resources. Include physical locations and online resources, with category filters to help visitors find the support they need.

= Examples =
* Store locator: [https://nexus.uptownthemes.com/location-finder](https://nexus.uptownthemes.com/location-finder)
* Resource directory: [https://charity.uptownthemes.com/community-resource-directory](https://charity.uptownthemes.com/community-resource-directory)

== Installation ==

1. In WordPress, go to Plugins > Add New, search for "Location Finder" by codexalogic, and click Install Now. Alternatively, upload the plugin ZIP through Plugins > Add New > Upload Plugin.
2. Activate the plugin. A short Setup screen asks what your directory lists and whether to show a map. You can skip it and change both later under Location Finder > General.
3. To use Google Maps features, leave "Enable Google Maps" on under Location Finder > General and enter your Google Maps API key. The setting links to Google Cloud, where you can create one. Turn it off to create a directory without maps.
4. Add your listings under Location Finder > All Locations.
5. Visit the automatically created directory page, or display your locator or directory on another page using the Location Finder block or [locfinder] shortcode.

== Shortcodes ==

Display the search form and results, with an optional map:

[locfinder]

Every shortcode attribute is optional. Left out, an attribute uses your Location Finder setting where there is one, such as the results layout, results per page and search labels, and its built-in default otherwise, so `[locfinder]` alone works right out of the box. Attributes let you override those settings for a single instance, including which search fields appear, sort order, results layout, and which listing details are shown, for example:

[locfinder show_hours="0" grid_cols="2"]

The Location Finder block offers the same options directly in the block editor sidebar.

== External Services ==

This plugin uses the Google Maps JavaScript API to display an interactive map, geocode addresses, and power address autocomplete in the location editor. A Google Maps API key is required only for those features; without one, Location Finder still works as a searchable directory, using keyword and category search against your saved location data, with no connection to Google at all. Add your own Google Maps API key in the plugin settings whenever you want the map or address-lookup features.

When a Google Maps API key is configured and a page containing a map is loaded, the plugin loads a script from https://maps.googleapis.com and sends the data needed to render that map and resolve address-based searches. This includes the location addresses and coordinates you have saved, any address a visitor types into the search field, and, only when a visitor uses the "Use my location" button and grants their browser's permission prompt, that visitor's coordinates (used to look up a readable address to show in the search field).

No data is sent to Google unless a Google Maps API key is configured and either a map is displayed or an address-based search or lookup is performed. The plugin does not send data to codexalogic.com or to any service other than Google Maps.

Google Maps Platform Terms of Service: https://cloud.google.com/maps-platform/terms
Google Privacy Policy: https://policies.google.com/privacy

== Source Code ==

The full source code, including the unminified JavaScript and the build tooling used to generate the compiled assets in `build/`, is publicly available at:
https://github.com/CodexaLogic/locfinder

To build the assets yourself: run `npm install` followed by `npm run build` (see `package.json` for the full script list).

Third-party libraries bundled in `build/`:

* @googlemaps/markerclusterer, version 2.6.2, Apache-2.0 licensed. Source: https://github.com/googlemaps/js-markerclusterer

== Frequently Asked Questions ==

= Can I create a directory without Google Maps? =
Yes. Turn off "Enable Google Maps" under Location Finder > General to display a searchable directory with keyword search, category filtering, and list or grid results. No Google Maps API key is needed.

= Will this work for any kind of business or organization? =
Yes. The Location post type works for shops, restaurants, offices, programs, and resources.

= Do listings need a physical address? =
No. Listings can represent businesses, services, programs, or online resources without a physical address. You manage all listings under "Locations" in the WordPress admin, whether or not they use an address or map.

= What information can I display for each listing? =
An image, description, address, phone number, email address, website, hours, directions link, and categories. Choose which details appear using the global settings or customize them for each block or shortcode.

= Does the plugin support international phone numbers? =
Yes. Enter a US number as usual, or enter an international number with a leading + and country code (e.g. +44 20 7123 4567).

= Is my visitors' privacy protected when I show an email address? =
Email addresses are encoded in the page's HTML source so they aren't easily collected by automated spam scrapers, while still displaying and working normally as a clickable link for visitors. Email display is hidden by default until you turn it on.

= Does each listing get its own page? =
Yes. Each listing has its own detail page in addition to appearing in search results. Display the details you need, such as a description, contact information, and hours, with an optional map and address.

= Can I use a block instead of a shortcode? =
Yes. The Location Finder block offers the same options as the shortcode, directly in the block editor's settings panel.

= Can I customize the map style or pin icons? =
You can change the pin color in the plugin settings. Location Finder Pro adds custom pin icons, custom map styling, and per-category pin colors and icons.

= Does the plugin create anything when I activate it? =
Yes. Location Finder creates a page titled "Locations" containing the [locfinder] shortcode to display your locator or directory. You can rename it, change its slug, or delete it. To use another page, select it under Location Finder > General > Locations Page. The plugin does not recreate the page after you have set it or modify your other pages.

= Can I filter by a custom taxonomy? =
Yes. Location Finder Pro lets you choose a custom taxonomy for each block or shortcode instance, with per-category pin colors and icons. The free version supports filtering by the built-in Location Categories taxonomy.

= Does it support categories or filtering? =
Yes. The free version includes keyword search and category filtering. With Google Maps enabled, it also supports address search and radius filtering with options of 10, 25, 50, and 75 miles or kilometers. Location Finder Pro adds custom taxonomy filtering and custom radius choices.

= What happens on uninstall? =
By default, nothing is removed. Your plugin settings and all location data are kept. You don't lose anything if you deactivate and later reinstall. (The plugin does always remove the Location-editing permissions it granted to Administrators and Editors, since those have no purpose without the plugin.) If you check "Delete Data on Uninstall" on the Tools settings page, uninstalling the plugin will permanently remove all locations, plugin settings, and cached data. This cannot be undone.

= Is it translation ready? =
Yes. Use the `locfinder` text domain and place translation files in the `/languages` folder.

== Screenshots ==

1. Resource directory with search results that include images.
2. Location directory with search results and no image, positioned to the left of the map.
3. Location directory with search results including images, positioned to the left of the map.
4. Location directory with search results in list view, positioned to the left of the map.
5. Location directory with search results positioned below the map.
6. Location directory with search results including business hours, positioned to the right of the map.
7. The single location page, displaying whichever fields are enabled: phone, email, description, hours, categories, and map.
8. The Location Finder block in the WordPress editor, with every display option easily configurable.

== Changelog ==

= 1.8.0 =
* Improved: The Shortcodes tab is redesigned. Each group of attributes has its own card with an example, a filter finds an attribute by name or description, and every example has a copy button.
* Improved: The Shortcodes tab says which attributes use your saved settings and which have a fixed default.
* New: Developer method `LocationMeta::saveFields()` saves a location's address, coordinates, contact details and hours, for add-ons that create locations, such as an import.
* Fixed: Links styled as buttons, and the active settings tab, keep their own text color after they've been visited.
* Fixed: The shortcode documentation listed `meta_value` for `orderby`, which never sorted anything. The shortcode no longer accepts it, and the `show_hours` example now turns hours on.

= 1.7.0 =
* New: Developer filter `locfinder/max_search_ids` sets how many matching listings a search looks at, newest first. The default is 5,000.
* Changed: Search results are saved for one hour by default, and one day at most (was one week and one year). A longer saved value now counts as one day.
* Fixed: Password-protected listings no longer appear in search results, on the map, or in a map pin's popup.
* Improved: The setup notice for administrators is centered above the search form.

= 1.6.0 =
* New: Choose whether each result's title links to its details page, with the block's "Link Title" setting or the shortcode's `link_title` argument. Titles stay linked unless you turn it off.
* Improved: Pro feature notes show the Pro badge and title first, then the description and a "Learn more" link.
* Improved: The Pro badge's padlock is now a sharper SVG icon.
* Improved: In the block editor, Pro notes use the editor's color and leave space before the next setting.
* Improved: Every folder in the plugin has an index.php file, so a folder's contents can't be listed in a browser.

= 1.5.0 =
* New: Change the "View Details" button text for the whole site in Settings → Results.
* New: Change the button text for a single directory with the block's "View Details Label" setting or the shortcode's `view_details_label` argument.
* New: Developer filters `locfinder/view_details_label`, `locfinder/view_details_url`, and `locfinder/view_details_html` to change the button's text, link, or markup.
* Improved: The map pin popup uses the same "View Details" button as the results list.

= 1.4.0 =
* New: Choose what your directory lists, such as Locations, Stores, Programs, or Services, or enter your own name. Admin menus, buttons, block editor labels, and messages visitors see follow your choice.
* New: A short Setup screen on first activation asks what your directory lists and whether to show a map.
* New: A setup banner on the Dashboard, Plugins, and Location Finder screens links to the Setup screen until you finish or skip it.
* New: The page the plugin created is renamed to match your directory name, unless you have changed its title.
* Improved: Redesigned settings pages with a card layout, on/off switches, and a cleaner header.
* Improved: The Location Finder logo now appears in the settings header and the admin menu.
* Improved: Map Display settings are grouped into Map Size, Map Behavior, and Map Appearance.
* Improved: Pro feature notes now explain each feature, with a short summary and a "Learn more" link on one line.
* Improved: Form fields on the settings pages have stronger borders, making them easier to see.
* Improved: Clearer setting descriptions, including the custom result layout.
* Improved: The Google Maps API key setting now links to Google Cloud to create a key.
* Improved: The default "No results" message follows your directory name. Custom messages are kept.
* Changed: The default address search placeholder is now "Address or postal code."
* Changed: When Google Maps is turned off, editors and admins no longer see a "Google Maps is turned off" notice on directory and listing pages, so they see the same page as visitors.
* Fixed: With Google Maps turned off, the search form no longer overlaps the content above it on wide screens.
* Fixed: WordPress notices, such as update messages, now appear below the Location Finder header instead of above it.
* Fixed: With "Delete Data on Uninstall" enabled, uninstalling no longer deletes a page you assigned yourself. Only the page the plugin created is removed.
* Fixed: Links on the settings pages now use the brand color.
* Fixed: Accessibility improvements on the settings pages, including a page heading for screen readers, labels for links that open in a new tab, and help text linked to the Google Maps fields.

= 1.3.0 =
* New: Address suggestions now use Google's Places API (New) and automatically fall back to the legacy Places API for older API keys.
* New: Typed addresses are found even when no suggestion is chosen, using the Geocoding API.
* New: A "title_html_tag" shortcode attribute and block option for the result title heading level.
* New: Search rate limiting (60 requests per minute per visitor), adjustable with the `locfinder/rate_limit_max_requests` filter.
* Improved: "Only where the locator appears" now also loads assets for locators in templates, widgets, synced patterns, and page builders.
* Improved: The Google Maps API key setting lists the Google APIs to enable, with direct links.
* Improved: A failed search now shows a clear error message instead of "No locations found."

= 1.2.0 =
* New: A "Full width" option for the Location Finder block and `[locfinder]` shortcode. By default the map and results stay within your theme's normal content width; enable it to stretch them edge-to-edge on desktop instead.
* Improved: The block editor's Pro-feature upsell notices (e.g. Open/Closed Status) now use the same "Pro" badge and "Learn more" link styling as the admin settings screen, instead of a plain text link.
* Improved: Search results can now be selected with a keyboard, not just a mouse. Tab to a result and press Enter or Space to highlight it and its map pin, with a visible focus indicator.
* Fixed: The map could render as a blank, tile-less box in some contexts (e.g. a single Location page) if it initialized before its container had settled to its final size.
* Changed: Renamed the "Location Finder Map" block to "Location Finder" and "Location Details (Locfinder)" to "Location Details," now that the block doesn't always show a map.

= 1.1.1 =
* Improved: Search form no longer shows a drop shadow and spans the full width of its container when Google Maps is disabled, with the keyword field growing to fill the row.
* Improved: Placeholder text and select field text now use the same color for visual consistency.
* Improved: Location editor's address field and map preview now show different guidance and hide the map preview when Google Maps is disabled.
* Changed: Adjusted the default neutral gray color token to better complement custom color changes.
* Changed: Result card excerpt now appears higher in the card, below the distance badge.
* Fixed: Clicking a result card when Google Maps is disabled no longer highlights the card or scrolls the page, including for logged-in editors and administrators, who previously saw this happen because of how the admin-only "Google Maps is off" notice was detected.
* Fixed: Clicking or dragging inside the results area no longer selects surrounding text.
* Fixed: Removed a focus outline that appeared around the results panel when it had no scrollable content to receive it.
* Fixed: Category dropdown option labels now use a single, consistent method for escaping output.

= 1.1.0 =
* New: An "Enable Google Maps" setting under Location Finder → General. Turn it off to run Location Finder as a pure searchable directory with no map or Address and Radius Search fields.
* Improved: Redesigned the Pro upsell notices on locked settings fields with a clearer "Pro" badge and "Learn more" link, and rewrote the descriptions so each one explains what the feature actually does.
* Fixed: The address field no longer leaves stale location data behind (city, state, postal code, coordinates) after it's manually cleared without picking a new autocomplete suggestion.
* Changed: Lowered the minimum required PHP version to 8.0.

= 1.0.1 =
* Fix: Location Details block is properly recognized by the block editor, preventing it from being flagged as invalid content and accidentally removed from the Single Location template.
* Fix: Results Columns setting disables when Layout is set to List, matching the existing Grid Columns behavior.
* Fix: Map width is no longer applied when Results Position is set to below the map.
* Improvement: Category dropdown shows parent and child categories as a nested, indented list.
* Improvement: Keyword and Address search fields use placeholder text inside the input instead of a separate visible label, with the label kept for screen reader accessibility.
* Improvement: Result card thumbnails are larger and card spacing is slightly increased.
* Docs: Clarified that a Google Maps API key is optional. Search and directory features work fully without one.

= 1.0.0 =
* Initial release.
