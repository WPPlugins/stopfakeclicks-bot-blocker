=== stopfakeclicks – Bot Blocker for Google Ads ===
Contributors: stopfakeclicks
Tags: click fraud, google ads, bot protection, woocommerce, ppc
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.6.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Spots bots and repeat clickers from your Google Ads and blocks them in Google Ads. Real shoppers are never blocked.

== Description ==

Bots and repeat clickers burn your Google Ads budget. stopfakeclicks spots them on your WooCommerce shop, then blocks them in Google Ads with IP exclusions added by a script you paste into your Google Ads account. No Google Ads login is shared and no API connection is needed.

This plugin:

* adds the stopfakeclicks tag to your shop. The tag reports visits that arrive from a Google ad, sets no cookies and loads after the page;
* if Website visits is switched on for your site in stopfakeclicks, counts page views so your dashboard shows where visitors come from (daily totals only, no visitor id);
* tells stopfakeclicks when a visitor from an ad adds to cart or buys, so real shoppers are never blocked.

You need a stopfakeclicks account (14-day free trial, then USD 9.99 a month). Your first 7 days are watch-only: suspicious sources are recorded, nothing is blocked.

Website: [stopfakeclicks.com](https://stopfakeclicks.com). Setup guide for WooCommerce: [stopfakeclicks.com/setup/woocommerce](https://stopfakeclicks.com/setup/woocommerce). The 7 steps that cut fake clicks before any tool, each linked to Google's own help: [How to stop fake clicks on Google Ads](https://stopfakeclicks.com/guides/stop-fake-clicks-google-ads).

= External service =

The plugin's script (included in the plugin) sends visit events to the stopfakeclicks service at https://api.stopfakeclicks.com/c, only for visits that arrive from a Google ad: the click id, the page path, the visitor's IP address and browser details, and add-to-cart and purchase events. This is how suspicious clicks are detected and real shoppers are recognised.
For the same visits it also sends a short summary of how the page was used (time on screen, time to the first interaction, and counts of mouse moves, touches, presses and scrolls; never positions, which keys were pressed or anything typed), a few yes/no flags for traces that browser automation tools leave, and a forms summary (how many keys were pressed, their median hold time and how many fields were filled without a key; which key it was is used only for a moment to match a press with its release and is never stored or sent, and field names and contents are never read) and a short one-way hash of the device (how the browser draws a test image, its graphics card and basic settings; never the raw values). With a consent plugin that uses the WP Consent API, the device hash is only computed after marketing consent, and you can switch it off in Settings > stopfakeclicks.
Website visits: on each page the script asks https://api.stopfakeclicks.com/v whether Website visits is switched on for your site (it sends your site key only). If it is on (new sites start with it on; you can switch it off in your stopfakeclicks settings), the script sends one event per page view to https://api.stopfakeclicks.com/c: the page path, the host name of the site the visitor came from, the utm_source and utm_medium of the link, and whether the link carries an ad click id. stopfakeclicks adds the country and the kind of device and keeps daily totals only: no IP address, no cookie, no visitor id, and nothing is stored in the visitor's browser. With a consent plugin that uses the WP Consent API, page views are counted only when the visitor allows anonymous statistics.
If ad details are switched on for your site in stopfakeclicks (off by default), your Google Ads script adds three parameters to your ad links: sfc_kw, sfc_pl and sfc_nw (the keyword, the placement and the network of the click). For those visits the landing event also sends these three values.
On the first real mouse, touch or scroll input on a page from an ad, the script pushes an event named sfc_human to the page's Google Tag Manager dataLayer. It stays in the visitor's browser and is not sent to stopfakeclicks. Which keys were pressed and anything typed are never sent or stored.
When you click Connect to stopfakeclicks in the settings, your browser opens https://api.stopfakeclicks.com/connect/wordpress with your site address, your WordPress admin return address and a one-time code. Nothing is sent before you click. After you sign in and confirm, you come back with your site key.

Terms: [stopfakeclicks.com/terms](https://stopfakeclicks.com/terms) – Privacy policy: [stopfakeclicks.com/privacy](https://stopfakeclicks.com/privacy)

If you use a consent plugin that supports the WP Consent API, the visit is only remembered after statistics consent. You can also stop the script entirely with the `stopfakeclicks_load_tag` filter.

== Installation ==

1. Install and activate the plugin.
2. Go to Settings > stopfakeclicks and click Connect to stopfakeclicks. Sign in or start the free trial, confirm, and you come back with your site key filled in. (You can also paste the key from stopfakeclicks.com/dashboard/script.)
3. Copy your Google Ads script from the dashboard, paste it in Google Ads (Tools > Bulk actions > Scripts), authorise it and set it to run hourly.

== Frequently Asked Questions ==

= Will it block my customers? =

No. Anyone who adds to cart or buys is trusted for good, and phones on mobile networks (where one IP is shared by many people) are never blocked.

= Does it slow my shop down? =

The tag is one small script loaded asynchronously, after your page. For visits from an ad, the device check runs once, when the browser is idle after the page has loaded.

= How many IP addresses can I exclude in Google Ads? =

Google Ads allows up to 500 excluded IP addresses per campaign. stopfakeclicks keeps its list at the account level, capped at 500 entries, and when the list is full it removes only its own oldest entries, never entries you added yourself.

= Does it work with Performance Max campaigns? =

Google does not offer campaign-level IP exclusions for Performance Max, video, App, hotel and Smart Display campaigns. An account-level exclusion list applies to Search, Shopping, Display, Performance Max, Demand Gen, Discover and YouTube campaigns, and that is the list the stopfakeclicks script keeps.

= Does stopfakeclicks need my Google Ads password or API access? =

No. No Google Ads login is shared and no API connection is needed. You paste a script into your own Google Ads account, authorise it there and set it to run hourly.

= Does it block anything in the first week? =

No. Your first 7 days are watch-only: suspicious sources are recorded and nothing is blocked.

= How do I stop fake clicks on Google Ads? =

In 7 steps: see what Google already filtered, find the paid clicks that show no person on your site, exclude their IP addresses (up to 500 per campaign), set location targeting to Presence, switch off search partners that don't sell, exclude bad placements (up to 65,000 per account) and ask Google to review the last 60 days. The full guide, with a link to Google's help for each step: [How to stop fake clicks on Google Ads](https://stopfakeclicks.com/guides/stop-fake-clicks-google-ads). This plugin does steps 2 and 3 for you.

= Can my conversion tags count only real people? =

Yes, with Google Tag Manager. The script pushes the event sfc_human to the dataLayer on the first real mouse, touch or scroll input, so you can use it as a trigger condition for your conversion tags. Which keys were pressed and anything typed are never sent or stored.

== Changelog ==

= 1.6.0 =
* WooCommerce Checkout Block (Store API) and classic checkout support for binding the original ad visit to confirmed paid orders, respecting WP Consent API statistics consent and the 30-day attribution window.
* Order confirmation pages wait for the server-confirmed order visit id so revisiting old orders or generic analytics events cannot misattribute a purchase.
* Updated storefront tag: keyboard accessibility input detection, strict same-origin POST add-to-cart verification, and visit storage cleanup when statistics consent is withdrawn.

= 1.5.0 =
* New detection signals, shown in your stopfakeclicks dashboard in watch-only mode (nothing is blocked by them): traces left by browser automation tools, and a forms summary (how many keys were pressed, their median hold time and how many fields were filled without a key; never which keys, field names or contents).
* Each report from the tag carries a time and a one-off code, which the server checks for consistency with the ad visit it belongs to.
* Readme: what is sent is updated for the new signals.

= 1.4.0 =
* Website visits: when it is switched on for your site in stopfakeclicks, the tag counts page views and your dashboard shows where visitors come from (search, AI assistants, social, ads, direct). Daily totals only: no cookies, no IP addresses, no visitor id.

= 1.3.0 =
* The tag pushes an sfc_human event to the dataLayer on the first real mouse, touch or scroll input, for conversion tags that should count only people.
* The tag reads the keyword, placement and network of the click from your ad links, when ad details are switched on for your site in stopfakeclicks (off by default).
* Readme: links to the stopfakeclicks website and guides, two new FAQ answers.

= 1.2.0 =
* New detection signals, shown in your stopfakeclicks dashboard under New signals in watch-only mode (nothing is blocked by them): a short summary of how visitors from an ad used the page, and the same device behind different IP addresses.
* Settings: a Device fingerprint option to switch the device check off.

= 1.1.1 =
* FAQ: four new answers (the 500 IP limit, Performance Max, no password or API access, the first week).

= 1.1.0 =
* Connect button: sign in to stopfakeclicks or start the free trial and come back with your site key filled in. No copying and pasting.

= 1.0.2 =
* Settings page: a Get my site key button opens the exact dashboard page with your site key, and the Google Ads script step links straight to your script.

= 1.0.1 =
* The tag tells stopfakeclicks the site runs WooCommerce, so your dashboard shows the right setup steps.

= 1.0.0 =
* First release.
