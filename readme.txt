=== Woo Customer Notes+ ===
Contributors: sendhilkumar
Donate link: https://justwpthings.com/donate/
Tags: woocommerce, customer notes, order notes, notifications, customer portal
Requires at least: 6.0
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.2.0
Requires Plugins: woocommerce
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show WooCommerce customer order notes in a clean notification board with a modal detail view and read tracking.

== Description ==

Woo Customer Notes+ helps logged-in customers view customer-facing WooCommerce order notes in one place.

Features:

* `[woo_customer_notes]` shortcode to render the notification board anywhere.
* Displays notes from all of the current customer's orders.
* Modal view for full note details (author/date/order information).
* Read/unread state saved per logged-in user.
* Simple settings for primary color, glass opacity, and display name.
* Built with output escaping, nonce-protected AJAX, and settings sanitization.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/` or install from the WordPress plugins screen.
2. Activate **Woo Customer Notes+**.
3. Make sure WooCommerce is installed and active.
4. Add the shortcode `[woo_customer_notes]` to a page visible to logged-in customers.
5. Optional: configure plugin settings under **Settings > Woo Customer Notes+**.

== Frequently Asked Questions ==

= Does this plugin require WooCommerce? =

Yes. The plugin reads WooCommerce orders and customer notes.

= Who can see the notification board? =

Only logged-in users. Each user only sees notes from their own orders.

= How is read/unread state stored? =

Read note IDs are saved in user meta per customer account.

= Can I customize colors? =

Yes. You can change primary color and card glass opacity in plugin settings.

== Screenshots ==

1. Notification board grid view.
2. Modal detail view with order metadata.
3. Plugin settings page.

== Changelog ==

= 1.2.0 =

* Added a refined customer notification board experience for WooCommerce notes.
* Added modal detail view with order metadata.
* Added per-user read/unread tracking via AJAX.
* Added admin settings for visual customization.
* Added security hardening for sanitization, escaping, and AJAX input handling.

== Upgrade Notice ==

= 1.2.0 =

Includes security and output-hardening updates. Update recommended.

== Credits ==

Developed and maintained by Sendhil Kumar.
Author URI: https://www.linkedin.com/in/sendhil-kumarm/
Plugin URI: https://wordpress.org/plugins/woo-customer-notes-plus/
