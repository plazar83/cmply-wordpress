=== CMPly – Cookie Consent Banner & GDPR Cookie Scanner ===
Contributors: cmplyapp
Tags: cookies, consent, gdpr, cmp, cookie banner
Requires at least: 5.8
Tested up to: 7.0
Requires PHP: 7.4
Stable tag: 1.0.26
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Free customizable cookie banner, hybrid cookie scanner, prior-consent script blocking and Google Consent Mode v2. CMPly account required.

== Description ==

CMPly helps you manage cookie consent on your WordPress website with a customizable consent banner, preference center, cookie scanner and consent records in a single dashboard. Start with a free CMPly account and connect your site in a few clicks. No coding or credit card is required to get started.

**See what loads before consent, then decide what should run.** CMPly combines HTTP crawling with focused browser checks to help you find cookies, scripts, third-party services and browser storage, and review differences before and after consent.

= Start Free =

The free plan includes:

* 1 website and up to 25,000 page views per month.
* Visual design controls for your cookie banner and preference center, including colors, buttons and layouts.
* One automatic scan when you add your website, followed by up to 5 manual scans per month (no recurring automatic scans).
* Basic consent analytics with 30-day history.
* One configurable banner language.

CMPly branding remains on the free plan. Paid plans add higher limits, custom category structure, branding removal, additional languages and scheduled scans depending on your plan. See [current plans](https://cmply.app/pricing).

= Key Features =

* **Customizable Cookie Consent Banner** – Choose a layout, position, colors and button styles in the visual editor, with live desktop and mobile previews.
* **Cookie Preference Center** – Let visitors manage consent by category and revisit their choices.
* **Hybrid Cookie Scanner** – Combine HTTP crawling with representative browser checks to review cookies, scripts, third-party domains and browser storage.
* **Before-and-After Consent Evidence** – Compare the main page before consent and after accepting all categories. Review observed differences rather than relying only on cookie names.
* **Prior-Consent Blocking** – Control configured non-essential scripts until the required consent is given.
* **Google Consent Mode v2** – Manage global and regional consent defaults for your connected website directly in WordPress.
* **Cookie Classification and Consent Records** – Review detected technologies, assign categories and maintain a record of visitor consent choices.
* **Localization** – Use a configured banner language, with additional languages and browser-language detection according to your plan.
* **Fast SDK Delivery** – Load the CMPly SDK via Cloudflare CDN by default, with an origin compatibility option in WordPress.
* **Simple WordPress Integration** – Connect your WordPress site to CMPly in a few clicks; manage the consent configuration in the web app.

This plugin requires an active CMPly.app site configuration. CMPly provides the consent banner, cookie/provider metadata, scanning and consent management. WordPress handles the connection and automatically loads the same browser SDK used by CMPly on other websites.

= How It Works =

1. Install and activate CMPly.
2. In WordPress, open Settings > CMPly and connect your website to a free or existing CMPly account.
3. Review the initial scan in the CMPly dashboard and classify detected cookies and scripts.
4. Customize your banner and preference center, then save your configuration.
5. Visit your website in a fresh browser session to verify the banner and consent behavior. Clear your page cache if needed.

= Hybrid Website Scanning =

The scanner combines a broad HTTP crawl with focused browser rendering. On the main page, CMPly can compare a clean visit before consent with the same page after all categories are accepted. You can inspect individual cookies, scripts, third-party domains and browser storage key names. Results reflect the pages and browser states checked; they are observations for review, not an automatic legal compliance certification.

= Google Consent Mode v2 =

CMPly supports Google Consent Mode v2 and allows you to configure consent defaults for Google services.

You can manage global and regional consent settings directly from the CMPly settings inside WordPress.

= Technical Integration =

CMPly loads its SDK early in the page `<head>` so that configured third-party scripts can be controlled before they execute.

The SDK is intentionally loaded without `defer` or `async`, because delayed execution could allow tracking scripts to run before the visitor's consent preferences are known.

Advanced options include:

* Automatic or manual SDK embedding.
* Site ID configuration.
* SDK cache-busting version.
* Language override.
* URL exclusions with wildcard support.

== External services ==

This plugin connects to CMPly.app, a third-party consent-management service, when CMPly is enabled and a Site ID is configured.

When an administrator chooses Connect or Verify, WordPress sends the site URL, connection identifiers, plugin version, and a short-lived connection code to CMPly. CMPly returns the Site ID and API key server-to-server. When an administrator opens, refreshes, or saves the Google Consent Mode screen, WordPress sends the site URL, Site ID, connection ID, API key, and GCM settings to CMPly. GCM responses are cached in WordPress for five minutes. The API key is stored as a non-autoloaded WordPress option, is never printed in public HTML, and is deleted on disconnect or uninstall.

The administrator-side connection and GCM requests use CMPly endpoints under `https://cmply.app/api/integrations/wordpress/`, including `/sites/{siteId}/gcm`. These requests are used only to authenticate the WordPress connection and read or save the connected site's settings.

The plugin loads the CMPly JavaScript SDK from `https://cdn.cmply.app/sdk/init.js` by default. Cloudflare Pages delivers the static SDK and receives standard request metadata (such as IP address, browser user agent, and referrer). No WordPress connection credentials are sent to the CDN. See [Cloudflare's privacy policy](https://www.cloudflare.com/privacypolicy/).

The compatibility option in Settings > CMPly > Site Settings > SDK delivery loads the SDK from `https://cmply.app/sdk/init.js` instead. The CMPly API and account connection always remain on `https://cmply.app`.

The SDK may request these CMPly API endpoints in the visitor's browser:

* `/api/sites/{siteId}/sdk-config` to load banner settings.
* `/api/sites/{siteId}/cookies-list` to load cookie details.
* `/api/sites/{siteId}/providers` to load detected provider rules.
* `/api/sites/{siteId}/view` to record a banner/site view.
* `/api/consent` to record a consent choice.

Data sent to CMPly may include the configured Site ID, consent categories selected by the visitor, consent metadata generated by the SDK, and standard request metadata such as IP address, user agent, referrer, and timestamp. CMPly uses this data to provide cookie consent functionality, consent records, analytics, and script-blocking configuration.

Service links:

* CMPly: https://cmply.app
* Terms of Service: https://cmply.app/terms
* Privacy Policy: https://cmply.app/privacy

== Installation ==

1. Install CMPly from the WordPress plugin directory.
2. Activate the plugin.
3. Go to Settings > CMPly.
4. Click Connect to CMPly.
5. Follow the setup process to review the scan and configure your consent banner in the CMPly dashboard.
6. Clear your website cache if you use a caching plugin.

That's it — CMPly will automatically load the consent configuration on your website.

For an advanced manual setup, you can paste a Site ID from the CMPly dashboard instead of connecting an account.

== Frequently Asked Questions ==

= Is CMPly free? =

Yes. Start with a free account for one website, up to 25,000 page views per month, visual design controls, an initial automatic scan and five manual scans per month. CMPly branding remains on the free plan. No credit card is required. See [pricing](https://cmply.app/pricing) for limits and paid features.

= Do I need a CMPly account? =

Yes. The WordPress plugin connects your website to the hosted CMPly service, where the banner, scanner and consent configuration are managed. You can connect in a few clicks, or use your existing site's Site ID for an advanced manual setup.

= Where do I customize the banner? =

Open the CMPly dashboard from your WordPress plugin. The visual editor lets you adjust the banner and preference center, and preview the design without editing CSS.

= What is the difference between a cookie scan and consent evidence? =

The cookie scan discovers technologies across the website using HTTP and focused browser checks. Consent evidence compares the browser's observations before and after accepting all categories on the main page. The results help you review what loads in each state.

= Does CMPly scan my website for cookies? =

Yes. CMPly can scan your website for cookies, trackers, and third-party services so they can be reviewed and classified.

= Does CMPly block cookies before consent? =

CMPly can block configured non-essential scripts until the visitor provides the required consent.

= Does CMPly support Google Consent Mode v2? =

Yes. Global and regional Google Consent Mode v2 settings can be configured for your connected website directly from WordPress.

= Does CMPly support multiple languages? =

Yes. Configure a banner language in your CMPly account. Additional languages depend on your plan; browser-language detection can select from the languages you have configured.

= What if my site uses a Content Security Policy (CSP)? =

Allow `https://cdn.cmply.app` in your script sources and retain `https://cmply.app` for CMPly API requests. Existing restrictions on inline scripts and other resources still apply. If you cannot change your site's script policy, select CMPly server (compatibility) under Site Settings > SDK delivery, and clear any full-page cache after changing the delivery option. You can also keep an existing manually embedded SDK on its original URL.

= Why is the CMPly script not loaded with defer or async? =

CMPly needs to execute early during page loading so it can prevent configured third-party scripts from running before consent. Loading it with `defer` or `async` could make prior-consent blocking less reliable.

= What if I already added the CMPly script manually? =

Turn off Auto-inject SDK in Settings > CMPly and keep the manual script near the top of the document head. Keep only one CMPly SDK script on the page.

= How does the Connect button work? =

The button opens the CMPly web app with your WordPress site URL, return URL, and a signed WordPress callback-state token that expires after 30 minutes. CMPly separately returns a ten-minute, single-use authorization code. WordPress exchanges that code with CMPly over HTTPS and stores the resulting credentials server-side.

= Can I disable CMPly on specific pages? =

Yes. Add one path per line in Exclude Paths, for example:

`/checkout/*`

= Does this plugin set cookies by itself? =

The WordPress plugin stores only its admin settings in the WordPress database. The public consent cookie is created by the CMPly SDK in the visitor's browser.

== Screenshots ==

1. A customizable cookie consent banner on a neutral demonstration website.
2. The visitor preference center with consent categories and detected cookie counts (demonstration data).
3. Connect a WordPress website and configure SDK delivery in the CMPly plugin (demonstration data).
4. Design the banner visually with layout, color and live preview controls (demonstration configuration).
5. Compare before-consent and after-accept observations (demonstration scan data).
6. Review detected cookies and change their classifications (demonstration scan data).
7. Manage Google Consent Mode v2 and regional defaults in WordPress (demonstration configuration).
8. An alternative cookie banner style on the same neutral demonstration website.

== Changelog ==

= 1.0.26 =
* Updated the WordPress.org description with clear Free plan limits, visual design controls, hybrid scanning and consent evidence.
* Replaced listing screenshots with English-language demonstrations using fictional site data.
* Documentation and listing assets only; consent behavior and existing connections are unchanged.

= 1.0.25 =
* Deliver the SDK via Cloudflare CDN by default, including existing automatic installations without reconnecting.
* Keep account connection and API requests on CMPly's original server, independent of SDK delivery.
* Add a compatibility setting to keep loading the SDK from the original server when needed. Keep early script loading and existing exclusions unchanged.

= 1.0.24 =
* Refreshed the cookie banner screenshot using the official CMPly website for consistent branding.

= 1.0.23 =
* Added six real product screenshots for the WordPress.org listing.
* Documented the cookie banner, WordPress connection status, consent-aware scan results, cookie classification, banner customization, and Google Consent Mode v2.

= 1.0.22 =
* Reworked the WordPress.org listing around the cookie consent banner, automatic cookie scanner, prior-consent blocking, and Google Consent Mode v2.
* Added clearer setup steps, feature explanations, technical integration details, and frequently asked questions.
* Updated the plugin display name and description without changing the `cmply` slug or connection behavior.

= 1.0.21 =
* Fixed WordPress account connections when the web callback returns without the nested WordPress nonce.
* Kept the signed, administrator-bound callback state mandatory and continued validating a WordPress nonce whenever one is returned.

= 1.0.20 =
* Added authenticated editing of Google Consent Mode v2 and regional consent defaults from WordPress.
* Added validation, five-minute response caching, manual refresh, and actionable connection errors for GCM settings.

= 1.0.19 =
* Synchronized the GitHub release source with the reviewed WordPress.org package.
* Added automated, version-validated deployment to WordPress.org.

= 1.0.18 =
* Clarified the connection flow by distinguishing the signed WordPress callback state from the single-use CMPly authorization code.
* Reworded upgrade messaging to avoid implying guaranteed protection from legal risk.

= 1.0.17 =
* Hide Reconnect while the connection is healthy and show it only after a verification failure.

= 1.0.16 =
* Automatically refresh plan and pageview usage when CMPly settings open and the saved snapshot is older than 15 minutes.
* Keep Verify connection as an immediate manual refresh and diagnostic action.

= 1.0.15 =
* Show fractional pageview usage below ten percent instead of rounding it to zero.

= 1.0.14 =
* Preserve freshly synchronized pageview usage, limits, and connection ID through WordPress option sanitization.
* Hide dashboard upgrade promotions for paid plans.

= 1.0.13 =
* Allow Verify to repair a missing connection ID using the saved API key, Site ID, and domain.
* Store the connection ID separately from editable plugin settings.

= 1.0.12 =
* Hide the header upgrade button for paid plans.
* Synchronize pageviews from the same billing-period statistics used by the CMPly dashboard.

= 1.0.11 =
* Hide the dashboard connection prompt after a CMPly account has been connected.
* Use the saved connection ID as the persistent UI connection state.

= 1.0.10 =
* Show the safe CMPly API error and HTTP status when credential exchange fails.

= 1.0.9 =
* Pass callback state as a dedicated CMPly parameter so nested URL encoding cannot remove it.

= 1.0.8 =
* Added precise callback-state diagnostics for missing, malformed, expired, wrong-user, and invalid-signature failures.

= 1.0.7 =
* Use a stateless, administrator-bound HMAC callback state that survives navigation, caching, and multiple tabs.

= 1.0.6 =
* Store the one-time connection state in administrator metadata so it works independently of transient cache backends.

= 1.0.5 =
* Replaced the external callback nonce with a one-time administrator-bound state token.

= 1.0.4 =
* Fixed nonce encoding in the nested WordPress connection callback URL.
* Replaced the WordPress expired-link screen with an actionable plugin error message.

= 1.0.3 =
* Added visible connection success and error messages.
* Distinguished manual Site ID configuration from an authenticated CMPly account connection.

= 1.0.2 =
* Fixed duplicate upgrade button icon during cached asset transitions.

= 1.0.1 =
* Fixed admin icon rendering and enabled interactive FAQ answers.
* Added live plan and pageview usage synchronization from CMPly.

= 1.0.0 =
* Initial release.
* Added one-time connection exchange and server-side connection verification.
* Added live plan and pageview usage synchronization from CMPly.

== Upgrade Notice ==

= 1.0.26 =
Updated listing documentation and demonstration screenshots. No changes to consent behavior or existing connections.

= 1.0.25 =
The SDK now loads from cdn.cmply.app by default. Existing connections are retained. If your site restricts script sources, allow the CDN or choose CMPly server (compatibility) in Site Settings; clear the page cache after updating.
