=== SmartCheckout — Field Editor for WooCommerce ===
Contributors: farazshoaib
Tags: checkout customization, checkout fields, custom labels, field manager, woocommerce
Requires at least: 5.6
Tested up to: 7.0
Requires PHP: 7.2
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Customize WooCommerce checkout fields, labels, visibility, and required status without code.

== Description ==

SmartCheckout for WooCommerce gives you a clean, simple way to customize checkout fields without writing code.

From a lightweight admin interface, you can rename checkout field labels, show or hide optional checkout fields, and make supported fields required or optional again.

It is built for WooCommerce store owners who want a cleaner checkout experience without editing theme files or adding custom PHP snippets.

= What You Can Do =

* Change WooCommerce checkout field labels
* Show or hide optional checkout fields
* Make supported fields required or optional
* Manage billing and order notes fields from one screen
* Keep important WooCommerce core fields protected
* Save checkout field settings with one click
* Apply changes to the frontend checkout page
* Detect WooCommerce Checkout Blocks and offer a safe switch to classic checkout
* Optionally apply a modern two-column style to classic checkout

= Safe Checkout Editing =

SmartCheckout keeps essential WooCommerce checkout fields protected to help avoid checkout errors.

Core fields such as name, email, address, and other important checkout fields may be locked depending on WooCommerce requirements. This helps keep your checkout stable and compatible with standard WooCommerce behavior.

= Need More Checkout Control? =

SmartCheckout Pro adds advanced checkout field tools for stores that need more than basic label, visibility, and required-field editing.
Pro custom fields currently require classic checkout.

SmartCheckout Pro includes:

* Add new custom checkout fields
* Create select, radio, checkbox, date, email, phone, and textarea fields
* Reorder custom checkout fields
* Add basic conditional display rules
* Show custom field values in WooCommerce order admin
* Include custom field values in order emails
* Manage advanced checkout fields without code

[View SmartCheckout Pro](https://checkout.freemius.com/plugin/33400/plan/54827/)

= Freemius Connection =

SmartCheckout includes the Freemius SDK for an optional upgrade page and consent-based installation analytics. The free checkout editor works even when the administrator skips the connection.

If the administrator opts in, Freemius may receive basic administrator and website details, WordPress/PHP/plugin version and environment information, activation/deactivation information, and optional deactivation feedback. Theme and plugin information is shared only if the administrator permits it on the consent screen. SmartCheckout does not send checkout field settings, customer checkout entries, or order data to Freemius.

The connection can be skipped or disabled from the WordPress Plugins screen. Freemius [terms](https://freemius.com/terms/) and [privacy policy](https://freemius.com/privacy/) apply to information shared with Freemius.

= Best For =

SmartCheckout is useful if you want to:

* Rename checkout labels for your store language or brand
* Hide optional fields that are not needed
* Simplify the WooCommerce checkout page
* Make selected fields required or optional
* Improve the checkout experience without custom code

= Compatibility =

SmartCheckout works best with the classic WooCommerce checkout shortcode. When Checkout Blocks are detected, SmartCheckout can help switch the checkout page to classic checkout and save a backup of the previous block layout.

The optional modern classic checkout style is disabled by default and can be turned on or off from the SmartCheckout screen. It may not match every theme perfectly, especially sites with heavily customized checkout templates or third-party checkout replacement plugins.

== Installation ==

1. Upload the plugin ZIP file through Plugins > Add New > Upload Plugin, or install it from the WordPress.org plugin directory.
2. Activate the plugin.
3. Make sure WooCommerce is installed and active.
4. Go to WooCommerce > SmartCheckout.
5. Customize your checkout field labels, visibility, and required status.
6. Save your changes.

== Frequently Asked Questions ==

= Does this plugin require WooCommerce? =

Yes. SmartCheckout is built for WooCommerce checkout fields, so WooCommerce must be installed and active.

= Can I edit checkout field labels? =

Yes. You can rename supported WooCommerce checkout field labels from the SmartCheckout settings screen.

= Can I hide optional checkout fields? =

Yes. You can hide supported optional checkout fields from the checkout page.

= Can I make fields required or optional? =

Yes. Supported non-essential fields can be changed between required and optional.

= Can I hide required WooCommerce fields like billing email or address? =

Some important WooCommerce core fields are locked for stability and checkout compatibility. This helps prevent broken checkout flows.

= Can I add completely new checkout fields in the free version? =

No. The free version focuses on editing existing WooCommerce checkout fields. Adding new custom checkout fields is available in SmartCheckout Pro.

= Is there a Pro version? =

Yes. SmartCheckout Pro is available for store owners who need custom checkout fields, conditional display rules, order/email output, and more advanced checkout customization.

= What extra features are included in SmartCheckout Pro? =

SmartCheckout Pro lets you add new checkout fields, create radio/select/checkbox/date fields, display submitted values in WooCommerce orders and emails, reorder custom fields, and use basic conditional rules.

= Does this plugin work with WooCommerce Checkout Blocks? =

The free version detects Checkout Blocks and can switch the checkout page to the classic WooCommerce shortcode after backing up the current block layout. SmartCheckout Pro custom fields also require classic checkout; neither version currently edits fields in Checkout Blocks.

= Will my settings remain after updating the plugin? =

Yes. Your saved SmartCheckout settings should remain after normal plugin updates.

== Screenshots ==

1. SmartCheckout field editor screen.
2. Editing WooCommerce checkout labels.
3. Showing or hiding optional checkout fields.
4. Required and optional field controls.
5. SmartCheckout Pro upgrade option for advanced checkout fields.
6. Expanded Free vs Pro comparison table.

== Changelog ==

= 1.1.0 =
* Added the Freemius SDK to the free plugin for an optional in-dashboard upgrade page.
* Added a skippable Freemius opt-in with clearer data-sharing and privacy information.
* Kept SmartCheckout's free checkout editing available without a Freemius connection.
* Prevented duplicate Freemius initialization when SmartCheckout Pro is active alongside the free plugin.

= 1.0.12 =
* Protected checkout fields now retain WooCommerce's original required status even when older saved settings say otherwise.
* Clarified that SmartCheckout Pro custom fields require classic checkout; removed an inaccurate Checkout Block upgrade prompt.

= 1.0.11 =
* Added Checkout Block detection with a safe switch to the classic WooCommerce checkout shortcode.
* Added backup and restore controls for the previous Checkout Block page layout.
* Added an optional Modern Classic Checkout Style for classic checkout pages.
* Kept modern checkout styling disabled by default so stores can opt in manually.

= 1.0.10 =
* Added a top header CTA that scrolls to the Pro comparison section.
* Moved the Pro comparison below the checkout field manager to keep core field editing first.
* Improved Pro detection so inactive Pro installs still show the comparison prompt.

= 1.0.9 =
* Redesigned the SmartCheckout admin screen with a cleaner dashboard layout.
* Added checkout field summary stats for total, editable, visible, and protected fields.
* Improved the field manager with grouped field sections, clearer badges, and toggle-style controls.
* Added quicker save actions at the top and bottom of the field manager.
* Improved admin notices and protected-field handling.

= 1.0.8 =
* Added a top review request prompt on the SmartCheckout admin page after settings are saved.
* Added review request actions to leave a review, be reminded later, or mark the prompt as already reviewed.
* Updated WordPress.org plugin screenshots.

= 1.0.7 =
* Improved the SmartCheckout Pro admin announcement panel with feature highlights and a Free vs Pro comparison.
* Improved frontend checkout label refresh handling after WooCommerce checkout updates.
* Restored required and optional label markers when checkout labels are updated dynamically.
* Prevented empty saved labels from overwriting WooCommerce checkout labels.
* Refreshed plugin readme content, FAQ, screenshots, and Pro feature information.
* Added new WordPress.org plugin screenshots.

= 1.0.6 =
* Added the SmartCheckout Pro announcement banner to the admin field manager.
* Updated the plugin version for the new free release.

= 1.0.5 =
* Updated plugin information to match the latest WordPress.org release.
* Improved compatibility details.
* Added SmartCheckout Pro information for advanced checkout field features.
* Improved readme content and FAQ.

= 1.0.4 =
* Improved plugin stability.
* Fixed syntax issues.
* Improved WooCommerce field handling.

= 1.0.3 =
* Fixed syntax issues and improved plugin stability.

= 1.0.2 =
* Prevented site crashes when WooCommerce is not active by adding a dependency check.

= 1.0.1 =
* Fixed issue where certain WooCommerce core fields such as billing state, postcode, and address fields were not reflecting updated labels.
* Added dynamic frontend label override using localized JavaScript.
* Improved compatibility with WooCommerce default checkout country-based field re-rendering.

= 1.0.0 =
* Initial release.
* Added admin interface for managing WooCommerce billing and order fields.
* Added support for editing field labels.
* Added support for changing field visibility.
* Added support for required and optional field controls.

== Upgrade Notice ==

= 1.1.0 =
SmartCheckout now offers an optional Freemius connection for upgrade information and consent-based usage data. The free checkout editor still works if you skip it.

= 1.0.12 =
This update preserves WooCommerce's required settings for protected fields and corrects Checkout Block compatibility messaging.

= 1.0.11 =
This update adds Checkout Block detection, safe switch/restore controls for classic checkout, and an optional modern style for classic checkout pages.

= 1.0.10 =
This update improves the Pro comparison placement and adds a quick header CTA without blocking the main field manager.

= 1.0.9 =
This update refreshes the SmartCheckout admin field manager with a cleaner dashboard, field summary stats, grouped tables, and easier controls.

= 1.0.8 =
This update adds a gentle review request prompt to the SmartCheckout admin page and refreshes plugin screenshots.

= 1.0.7 =
This update improves the Pro feature announcement, frontend checkout label refresh behavior, readme content, and adds new WordPress.org screenshots.

= 1.0.6 =
This update adds the SmartCheckout Pro announcement banner to the admin field manager.

== License ==

SmartCheckout for WooCommerce is licensed under the GNU General Public License v2.0 or later.

You may redistribute it and/or modify it under the terms of that license.

https://www.gnu.org/licenses/gpl-2.0.html
