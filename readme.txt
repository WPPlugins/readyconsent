=== ReadyConsent ===
Contributors: zevvolabs
Tags: consent, privacy, cookies, dpdp, banner
Requires at least: 5.8
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 0.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds the ReadyConsent consent banner to your site with one setting. Needs a free or paid ReadyConsent account (site key).

== Description ==

Paste your site key and the ReadyConsent banner appears on every page. It holds back analytics and marketing trackers that load through scripts until the visitor accepts, and lets them change their mind later.

This plugin is a small connector. The banner, the consent log and the dashboard are part of the ReadyConsent service at readyconsent.in, which you sign up for separately.

Scripts written directly into your theme or page HTML cannot be stopped reliably by any script. Change those tags to type="text/plain" data-rc="analytics" (or "marketing") so they wait for consent.

ReadyConsent provides tools to help you prepare. It is not legal advice.

== External services ==

This plugin loads the banner script from the ReadyConsent service (https://readyconsent.in/rc.js). That is the plugin's whole purpose.

* What it is: ReadyConsent, a consent banner and consent log service.
* When it is used: only after you paste a site key in Settings > ReadyConsent. With no key, the plugin makes no request and outputs nothing.
* What is sent: each visitor's browser requests the script from readyconsent.in, so their IP address and browser details reach that server. When a visitor makes a consent choice, the banner records that choice for your site against your site key.
* Terms: https://readyconsent.in/terms
* Privacy policy: https://readyconsent.in/privacy

The plugin itself stores only your site key and the script host in the WordPress options table. Deleting the plugin removes both.

The plugin does not show any credit or link on your public site, and it contains no locked or trial features. All plugin code is included in readable form in this package.

== Installation ==

1. Upload the plugin and activate it.
2. Create a site in your ReadyConsent dashboard and copy its site key.
3. Go to Settings, ReadyConsent and paste your site key.

== Frequently Asked Questions ==

= Does it work without a ReadyConsent account? =

No. The banner comes from the ReadyConsent service, so you need a site key.

= Is this legal advice? =

No. It is a tool to help you prepare.

== Changelog ==

= 0.1.0 =

* First release.

== Upgrade Notice ==

= 0.1.0 =

First release.
