=== Cookie Compliance for WordPress – Cookie Consent, GDPR & CCPA ===
Contributors: humanityco
Tags: gdpr, compliance, cookies, privacy, google consent mode
Requires at least: 4.9.6
Requires PHP: 7.4
Tested up to: 7.1.5
Stable tag: 3.1.29
License: MIT License
License URI: http://opensource.org/licenses/MIT

Cookie consent for GDPR, CCPA, ePrivacy: autoblocking, Google Consent Mode, Microsoft Consent Mode (Pro), GPC (Pro), WP Consent API.

== Description ==

<strong>Cookie Compliance for WordPress</strong> puts a clear, fair consent banner on your site and connects it to <strong>Cookie Compliance</strong>, the consent management platform by Hu-manity.co. (Previously published as "Compliance by Hu-manity.co", and before that "Cookie Notice".) The plugin runs the banner on your site; the Cookie Compliance dashboard is where you configure it, manage every domain you own and keep your consent records.

Built around <strong>Intentional Consent</strong>, the banner gives visitors three equal choices — accept none, some or all — so people can decide with confidence and you avoid the one-sided "dark pattern" designs that privacy regulators look at closely.

= Two ways to use it =

* <strong>Banner Only mode</strong> works on its own, with no account. You get the consent banner and its settings.
* <strong>Connected mode</strong> (free or paid) signs you in to Cookie Compliance from inside WordPress and adds automatic script blocking, purpose categories, consent records, Google Consent Mode, multilingual banners and multi-domain management.

= Banner Only mode =

* Customizable notice message
* Consent on click, scroll or close
* Multiple cookie expiry options
* Link to your Privacy Policy page, synchronized with the WordPress Privacy Policy page
* WPML and Polylang compatible
* SEO friendly
* <strong>WP Consent API integration</strong> registers Cookie Compliance as the active Consent Management Platform under the [WP Consent API](https://wordpress.org/plugins/wp-consent-api/) when that free companion plugin is active, so cooperative plugins such as WooCommerce, Google Site Kit, Burst Statistics, WP Statistics, AddToAny and Pixel Manager for WooCommerce follow the choice your visitors make in the banner — no account needed.

= Connected mode =

Signed in to Cookie Compliance, on a free or paid plan, you also get:

* <strong>Intentional Consent</strong> — three equal buttons that let visitors accept none, some or all cookies through packaged Data Access Levels. Supports the equal-choice principle in GDPR and other data protection laws.
* <strong>Cookie purpose categories</strong> — visitors choose by category, supporting opt-in consent.
* <strong>Consent duration selector</strong> — visitors control how long their consent lasts, in line with EU authority guidance of no more than 6 months.
* <strong>Consent metrics</strong> — the visitor's consent record and a list of blocked and allowed third parties, shown in the banner. Reflects guidance from authorities such as CNIL (France) and the ICO (UK).
* <strong>Customizable Privacy Paper and Privacy Contact</strong> — summarize your privacy notice and give visitors your privacy contact and links to data subject request forms, supporting the "informed" principle of valid consent.
* <strong>Automatic script blocking</strong> — holds non-essential scripts and iframes until the visitor chooses. To be compliant, your site must record consent before setting or sending cookies.
* <strong>Google Consent Mode v2</strong> (every plan) — adjusts how Google services (ad_storage, analytics_storage, ad_user_data, ad_personalization) behave according to visitor consent.
* <strong>Facebook Consent Mode</strong> and <strong>Microsoft Consent Mode</strong> (Professional plan) — apply visitor choices to Meta and Microsoft advertising (UET) signals the same way.
* <strong>Global Privacy Control (GPC)</strong> (Professional plan) — a visitor's browser-level opt-out is applied to the Marketing category as soon as the banner can read it, with no extra click.
* <strong>Do Not Track</strong> (every plan) — when you switch it on, the browser's Do Not Track signal is applied to the Marketing category.
* <strong>Consent record storage</strong> — every consent is recorded and available for export, supporting proof-of-consent requirements.
* <strong>Consent analytics dashboard</strong> — visits, a "trust score" and a consent activity graph, so you can tune the banner and track your acceptance rate.
* <strong>Default configurations</strong> for GDPR, CCPA and more, ready to deploy and fully customizable to match your site.
* <strong>Multilingual support</strong> — banner text is translated automatically, and you can customize every string.
* <strong>Multidomain management</strong> — manage additional Free or Professional domains under one account, each with its own banner configuration and design.

= Built for the laws that apply to you =

Cookie Compliance gives you configurable defaults and technical controls for GDPR and the ePrivacy Directive (EU), PECR (UK), LGPD (Brazil), PIPEDA (Canada), CCPA and CPRA (California), VCDPA (Virginia) and the Colorado Privacy Act, and follows guidance from authorities including the EDPS, ICO, CNIL, GPDP (Italy), BfDI (Germany), AEPD (Spain) and noyb.eu. Whether your site is fully compliant depends on how you configure it and how your site uses personal data.

== Installation ==

1. Install Cookie Compliance for WordPress either via the WordPress.org plugin directory, or by uploading the files to your server.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Go to Settings > Compliance in your WordPress admin — the setup wizard will launch automatically on first activation.
4. Choose your setup path in the welcome screen: sign in to Cookie Compliance (Free or Professional) for the full compliance features, or select Banner Only to run the plugin on its own.
5. If connecting: create a Cookie Compliance account or sign in to an existing one directly from the wizard — no need to leave WordPress.
6. Select your plan, configure your banner using the guided checklist, and you're live.
7. Return to Settings > Compliance any time to adjust your configuration, review consent logs in the Audit Trail, or manage your Cookie Compliance connection.

== Privacy ==

Cookie Compliance for WordPress is a Consent Management Platform client. Depending on how you use it, the plugin may send data to Hu-manity.co services on your behalf. This section describes what data leaves your WordPress server and when. It is kept up to date as the plugin evolves; material changes are noted in the changelog.

= Plugin-only mode (Banner Only) =

If you install the plugin and choose "Banner Only" in the Welcome screen — or never open the Welcome screen at all — the plugin operates entirely on your WordPress site. No account is created and the plugin does not initiate calls to Hu-manity.co services.

= Connected mode (Free or Professional) =

If you create a Cookie Compliance account from the Welcome screen (or log into an existing one), the plugin connects your site to the Hu-manity.co platform. While connected, the plugin sends data over HTTPS to Hu-manity.co's platform services (hosted under `*-api.hu-manity.co`) for the following purposes:

* Account sign-up and sign-in, and registering your site as an application.
* Fetching and updating your banner configuration.
* Asking, with your site's application credentials, whether your account has an unused Professional license and, only when you choose to, assigning one to this site.
* Fetching consent analytics and individual consent records shown in the Audit Trail.
* Processing subscription payments (Professional plans only).

The data sent depends on the feature you are using and typically includes:

* **Account-identifying data** such as the email address and password used for sign-up or sign-in.
* **Site-identifying data** such as your site's URL, title, description, and language.
* **Application credentials** (App ID and Secret Key) issued to your site at registration, included with subsequent platform requests.
* **Subscription and billing data** for Professional plans, such as the selected plan identifier and a one-time payment token described below.
* **Integration telemetry** such as the plugin version, the admin interface and language you use, which of the plugin's own options are switched on, basic diagnostics about how it is running, and which of the caching or JavaScript-optimisation plugins it needs to stay compatible with are active on your site, and whether a Google, Meta or Microsoft tracking plugin is active, sent as HTTP headers so we can understand integration adoption and support the plugin.
* **Operational metadata** such as the timestamp and locale of a request, as is normal for HTTPS API calls.

As the plugin evolves, additional non-personal fields of the same categories listed above may be sent to support new features. Material changes are noted in the changelog.

= Payments (Professional plans only) =

Payment card details are collected by Braintree's hosted-fields SDK running in your browser and are tokenized there. The plugin and Hu-manity.co servers do not receive raw card data. A one-time, non-replayable Braintree token is sent to Hu-manity.co's platform to create the subscription.

= Deactivation feedback =

If you deactivate the plugin and fill in the optional deactivation feedback form, the reason you select, any free-text comment you type, and your site URL are sent once to Hu-manity.co so we can improve the product. Submitting the form is optional; clicking "Skip" sends nothing. This applies to both Plugin-only and Connected modes.

= The banner shown to your site visitors =

The consent banner shown to your site visitors is served from `cdn.hu-manity.co/hu-banner.min.js`. When a visitor interacts with the banner, the banner script (running in the visitor's browser, not the plugin) communicates directly with Hu-manity.co services to record the consent decision — this is what makes consent records available to you in the Audit Trail. This data flow is between the visitor's browser and Hu-manity.co and does not pass through your WordPress server. Because these requests originate in the visitor's browser, the visitor's IP address is visible to Hu-manity.co as part of standard HTTPS network handling.

= Local state set by the plugin =

The plugin stores operational state in three places. None of this is transmitted to Hu-manity.co:

* **On your WordPress server (options and transients)** — for example, a welcome-modal dismissal timestamp (`cookie_notice_welcome_dismissed`) and short-lived caches of API tokens and configuration.
* **In the admin user's browser (localStorage)** — for example, first-run setup flags such as `cn_setup_wizard_complete_*` and `cn_has_platform_config_*`.
* **In visitor browsers (a short-lived `hu-form` cookie, 5 minutes)** — set when forms with consent integration are submitted. Used locally by the form-consent flow.

As the plugin evolves, additional keys may be stored in any of these locations. They remain local state on your site or in the user's browser — not data sent to Hu-manity.co. Material changes to this pattern would be noted in the changelog.

= Data the plugin does not send =

* The plugin does not transmit visitor IP addresses, cookies, page URLs, or page content as data fields. IP addresses are, as with any HTTPS request, visible to the receiving server as part of standard network handling.
* The plugin does not transmit the content of your posts, pages, users, or WordPress database.
* The plugin does not send data to third parties other than Hu-manity.co and, for Professional plan payments, Braintree (a PayPal service).

= Service providers =

* Hu-manity.co / Cookie Compliance — primary service provider.
    * Terms of Service: https://cookie-compliance.co/terms-of-service/
    * Privacy contact: https://cookie-compliance.co/documentation/privacy-contact/
* Braintree (a PayPal service) — processes Professional plan signups initiated from the plugin (not invoked for Banner Only or Free).
* When you manage your subscription from the Cookie Compliance web application, additional payment gateway providers may process your billing information.
* Hu-manity.co's email subscription service — receives your account email address and name to manage newsletter and operational email preferences. You can unsubscribe at any time via the email footer or by deleting your account.
* Help Scout Docs (hu-manityco.helpscoutdocs.com) — links to the Hu-manity.co help centre articles. A link opens in a new tab only when you click it. The plugin loads no Help Scout script and sends no data to Help Scout; your browser contacts the help centre only when you click a link.

Account and consent data is processed in the European Union (AWS Ireland region). Hu-manity.co's public marketing websites (hu-manity.co, cookie-compliance.co) are hosted separately in the United States.

= How long we retain your data =

* Plugin-side caches on your WordPress server (API tokens, subscription data, configuration) are short-lived, with TTLs typically up to 24 hours. The visitor `hu-form` cookie expires after 5 minutes.
* On the Hu-manity.co platform, account information and consent records are retained as long as your Cookie Compliance account is active, and are removed when the account is deleted or via an erasure request.

= What rights you have over your data =

* **Stop further sends.** Deactivate the plugin from the Plugins screen — no further plugin-initiated API calls will be made.
* **Export consent records.** Site owners can export cookie-consent and privacy-consent logs as CSV from the Cookie Compliance web application.
* **Delete your account and all associated data.** The Cookie Compliance web application has an account-deletion flow. Triggering it cancels active subscriptions, deletes your apps and banner configuration, removes your consent records from the platform, and nullifies free-text personal data before deleting the account.
* **Erasure of visitor data (GDPR Article 17 / CCPA Delete).** To request erasure of a specific visitor's records (by email, session ID, IP, or consent ID), contact Hu-manity.co via the privacy contact page above. Hu-manity.co processes the request and erases the matching records from its storage systems within 30 days, in line with GDPR Article 12.
* **Manage consent (visitors).** Site visitors can adjust their consent at any time through the consent banner.

== Frequently Asked Questions ==

= Is Cookie Compliance for WordPress free? =
Yes! This plugin is free software, and Cookie Compliance has a free plan. There are paid plans too, depending on your needs and your website traffic.

= Is this the same thing as Cookie Compliance? =
Yes. Cookie Compliance is one product, and this plugin is its WordPress component — it runs the consent banner on your site. The Cookie Compliance dashboard is the other half, where you configure the banner, manage every domain you own and keep your consent records. It was previously published as "Compliance by Hu-manity.co", and before that "Cookie Notice"; the plugin, your settings and your updates are unaffected by the name.

= Does Banner Only mode make my site fully compliant with GDPR or US Privacy Laws? =
No. Banner Only mode DOES NOT include technical compliance features such as automatic script blocking, consent purpose categories, or consent record storage. Those need the plugin signed in to Cookie Compliance.

= Does Connected mode make my site fully compliant with GDPR and US Privacy Laws? =
Not by itself — it gives you what you need to configure it that way. Signed in to Cookie Compliance you get the technical compliance features — automatic script blocking, consent purpose categories and consent record storage — covering requirements for over 100 countries and legal jurisdictions. Whether your site is fully compliant depends on how you configure them and on how your site uses personal data.

= Can I add Cookie Compliance with an AI assistant? =
Yes. Point an MCP-capable assistant (Claude Code, Cursor, and others) at https://mcp.cookie-compliance.co/mcp — no account is required to start. On WordPress, keep using this plugin for placement rather than pasting a snippet. Details: https://cookie-compliance.co/mcp/ — step-by-step platform recipes for AI coding assistants: https://manual.hu-manity.co/

== Screenshots ==

1. Cookie Compliance for WordPress — Overview, connected to Cookie Compliance
2. Cookie Compliance for WordPress — Cookie Consent tab, script blocking engine and Autoblocking
3. Cookie Compliance dashboard with visits and trust score
4. Cookie Compliance Portal — banner text settings
5. Cookie Compliance for WordPress — Cookie Consent tab in Banner Only mode, before connecting

== Changelog ==

= 3.1.29 =
* Tweak: Clearer wording in the notice that asks you to sign in again.
* Tweak: The classic settings screen now has a Support link.

= 3.1.28 =
* New: Signing in from the plugin now lets you choose which app this website uses.
* New: If your App Secret Key is no longer accepted, a notice asks you to sign in again. Your banner stays on.
* Fix: On a connected website, a sign-in that cannot be completed no longer changes the connection.
* Fix: On a website with an active paid plan, the plugin now stops a second payment before you are charged.
* Tweak: On a multisite network, the plugin now asks you to confirm before it connects every site to one app.

= 3.1.27 =
* New: When changes made in the Admin Portal are waiting to be published, your plugin changes to laws, consent signals, banner style, languages and Autoblocking wait with them. A notice lets you review them there or publish everything at once.
* New: "Next steps" on the Overview now tells you when the privacy policy or Do Not Sell link on your banner is on but has no address.
* Fix: First-time setup now starts from the laws already saved for your site.
* Fix: Clicking a selected law card now only opens its details. To switch the law off, use its tick box.
* Tweak: A website with its own business country now shows that country in the Privacy Laws panel, with a link to change it in the dashboard.

= 3.1.26 =
* Fix: A failed card or PayPal payment now tells you what to do next, and a retry on the same screen uses the details you just entered. If it is unclear whether you were charged, payment locks until you reload, so you can check for a receipt first.
* New: Sites still on the classic interface now move once to the new interface, when it is available in the admin's language. Your settings and banner stay the same.
* New: You can switch back to the classic interface at any time. From this version on, the plugin keeps your choice.
* Tweak: Updated the Braintree payment library.
* Tweak: Visit counts now use correct plural forms in translations, three typos are corrected, and an outdated line about Canada's Bill C-27 is removed.

= 3.1.25 =
* Tweak: On sites using the New engine, the Consent Behavior screen no longer shows settings the New banner does not use (count scroll, count click, count close, lock page) unless one is switched on (count close only while the close button is shown), and then it shows a note that it still applies if the site loads the Classic snippet.
* Tweak: Sites using the Classic engine see a short list of what the New engine adds, with a link to switch in the dashboard.
* Tweak: On sites using the New engine, the Meta and Microsoft Consent Mode help describes only the New engine.
* Tweak: The setup wizard no longer offers count scroll, count click or lock page. They can still be set in the dashboard on the Classic engine.
* Tweak: Nine settings now link to their Help Center article.
* Tweak: The Google Consent Mode help text is now one short line.
* Tweak: On sites using the New engine, the WordPress dashboard widget and the Overview now advise from your Autoblocking, Geolocation and GPC settings instead of the laws you ticked. With Autoblocking and Geolocation both off they point you to Autoblocking, and a Pro site with GPC off is told to turn it on.
* Tweak: Setting names and help texts now match your Cookie Compliance dashboard more closely, and describe what each setting does on the Classic and New engines. Renamed text may show in English until translations catch up.
* Tweak: Privacy-law notes in the settings now say when a rule applies (for example, GPC is required in California and other US states if you sell or share data), and the Meta and Microsoft notes no longer call their signals a legal requirement.
* Tweak: The fine notes for US state laws, Canada (PIPEDA) and South Africa (POPIA) now state who can fine and when.

= 3.1.24 =
* New: On sites using the New engine, the banner now knows your company's country from the first page a visitor opens. Sites based in the EU or the UK ask every visitor first from the moment the page loads, without waiting for your dashboard settings.
* New: The setup wizard now starts with the new default look: the banner on the left with the new colours, and the preview shows the same look. Running the wizard again on a connected site keeps the banner position you set in the dashboard.
* Fix: A site created from the plugin now shows its Autoblocking setting in the dashboard from the start, instead of "Not set".
* Tweak: Sites that select South Africa (POPIA) alone, or with other opt-out laws, now report opt-out consent to the WP Consent API, which matches how the banner treats South African visitors.
* Tweak: The settings a law turns on when you select it now come from the same law table the banner uses, so the plugin and the banner always agree. Your current settings do not change.
* Fix: On Free sites over the visit limit, your Autoblocking setting stays as you set it and you can still change it, in both interfaces. The screens show "Paused — visit limit reached, upgrade to resume" while scripts are not held for visitors, until the next cycle or an upgrade.
* New: Free sites that have saved 100 form consents now see a notice on the plugin's screens that new form consents are not being saved, with an upgrade link.
* Fix: Contact Form 7 reCAPTCHA now starts on pages where it was never held, for example after a visitor has already accepted, so those forms can be sent.

= 3.1.23 =
* Fix: The plan and upgrade screens no longer list Autoblocking as a Professional extra: every plan, including Free, has it, with your own providers and categories. Professional now names what it adds, such as unlimited visits and Facebook & Microsoft Consent Modes.
* Fix: On the classic settings screen of a site that is not connected, Cookie Categories and consent logs now show as free with an account.
* Tweak: On a Free site over its visit limit, the GPC signal box on the dashboard now reads "Scripts not held" instead of "Not honored": over the limit, scripts are not held for any visitor until the next cycle.

= 3.1.22 =
* New: In the new interface, on connected Professional sites with the New engine, the "Your banner" panel now shows your country settings from the dashboard: Managed or Manual, and in Manual, which countries you set to Opt-in, Opt-out or No banner.
* New: The classic settings screen now offers the switch to the new interface in a notice at the top, with the same confirmation step. You can dismiss it.
* New: The new interface is ready for translation on translate.wordpress.org. Language packs arrive as translators complete them.
* New: At checkout in the new interface, a link opens the dashboard so you can pay with PayPal or Stripe.
* Fix: On connected sites, saving in the plugin now keeps the laws and the privacy policy address you set in the dashboard. It sends only the laws you changed, and the new interface fills in the privacy policy address only while Sync with WordPress Privacy Page is on.
* Fix: Accounts created from the new interface now use your site's language.
* Fix: In the new interface, an empty privacy link text now uses the default "Privacy policy" label.
* Fix: In the new interface, the terms line at checkout now shows with correct spacing, and saving the banner position confirms with "✓ Saved".
* Tweak: Clearer help for Excluded Script Handles, and, in the new interface, for how Google Consent Mode lets Google tags load before the visitor's choice.

= 3.1.21 =
* New: Sites on the Free plan can now choose the Popup banner position, along with the other positions.
* Fix: If your Hu-manity sign-in expires while you are choosing a paid plan, signing back in now continues to payment for that plan instead of restarting the welcome wizard.
* Tested up to WordPress 7.1.5.

= 3.1.20 =
* New: On connected Free sites, Domain Info tells you when your Cookie Compliance account has an unused paid license, and lets you apply it to this site in one click — no sign-in needed.
* Fix: In the sign-up color options, Primary and Border now say what they color: Primary for switches that are on and the reopen button, Border for switches that are off.

= 3.1.19 =
* Fix: When you connect the plugin to a different site in your Cookie Compliance account, the banner uses the new site's rules from the first page view, not the previous site's.
* Fix: Terms of Service links in setup and checkout open the current terms on cookie-compliance.co. Also fixed Forgot password link.

= 3.1.18 =
* Fix: On sites using Polylang, Conditional display lists pages in every language, and rules for those pages are kept when you save.
* Improvement: The plugin now calls the Cookie Compliance web app your dashboard, the name you know it by.

= 3.1.17 =
* New: The Overview tab now shows your last 30 days of consent activity, the same charts as the WordPress dashboard widget.
* New: On connected sites, Cookie Consent lets you set your company's country, saved to your Cookie Compliance account.
* Fix: On connected sites, a privacy law's suggested settings apply when you first select that law. Later saves keep the banner choices you have made.
* Fix: On the Overview tab, Meta, Microsoft, and Global Privacy Control show as optional when they are off. Global Privacy Control stays recommended for CCPA and other US state laws.
* Fix: Support now opens in the Admin Portal with this domain already selected.
* Improvement: Clearer banner and Privacy Consent screens. Standard and Compact appear with the New engine, "Can't see your banner?" sits with your banner, and Admin Portal links open this site.

= 3.1.16 =
* Improvement: Simpler, more reliable privacy policy link. On connected sites, choose your policy page and turn on Sync to use it on your banner; set the link text in the Admin Portal. In Banner Only mode, the policy button always opens your policy.
* Tested up to WordPress 7.1.

= 3.1.15 =
* Docs: Refreshed the plugin page. Older version history now lives in changelog.txt. No change to your banner or settings.

= 3.1.14 =
* New: An Overview tab shows your protection status in plain words, your last 7 days of consents, and a one-click fix for anything that needs attention.
* New: Preview shows your banner even when it would be hidden for you, and says why.
* Improvement: Tabs are now Overview, Cookie Consent, Privacy Consent and Consent Logs. Laws, languages and Consent Signals (formerly consent mode) sit together on the Cookie Consent tab.
* Improvement: Compliance evidence follows your live banner and blocking settings, with no scan to wait for. The tracker list is removed, as it only showed trackers added by hand. Blocking is unchanged.
* Fix: With page caching on, preview, page-builder and JSON requests are no longer cached, so visitors always get the banner. If your cache may hold such a page, purge it once.
* Security: Account messages, such as sign-in or payment errors, show as plain text, and debug logs no longer store full account replies.

= 3.1.13 =
* New: Sites on the classic interface can move to the new admin interface from a card in the sidebar. Your settings, connection and banner stay exactly as they are.
* New: The new admin interface opens with a "Your banner" panel showing the banner your site really runs — its engine and style — with a quick way to preview it on your site.
* New: On sites using the New banner engine, you can choose a Standard or Compact banner right from WordPress. Setup now starts with this choice.
* New: Sites you add from the plugin now start on the New banner engine, the same as sites added in your Cookie Compliance account.
* Improvement: The new admin interface now includes the Privacy Consent tab and form consent logs, and saves your settings just like the classic screens.
* Improvement: On multisite networks, Network Administrators can manage network-wide settings from the new admin interface, and each sub-site's consent records stay private to that site.
* Improvement: "Revoke consent" is now called "Update consent", matching your Cookie Compliance account.
* Improvement: Removed banner templates, so the plugin no longer changes colours set in the Admin Portal. Set colours and position in Admin Portal → Configuration → Design.
* Improvement: Clearer protection status that shows exactly when your banner is live.
* Improvement: When your banner engine changes in your Cookie Compliance account, the plugin tells you once and offers to purge your page cache so visitors get the new banner.
* Improvement: On the Privacy Consent tab, the status card shows one Connection row, and its "Open Admin Portal" button opens this site's app; a connected site whose last check did not come back shows "Not confirmed" instead of the sign-up offer. Where you enter your App ID and App Secret Key, and on sign-in, a hint tells Google sign-ups to copy them from the Admin Portal.
* Improvement: Connect, sign-in and key labels now use the same words as your Cookie Compliance account.
* Improvement: The status cards are shorter and "Pull latest settings" appears once per page.
* Improvement: When you sign in to an account that has apps but none for this site, the plugin now asks which app this site should use, or lets you create a new one, instead of creating a new app for you.
* Fix: In the new admin interface, clearing your App ID and App Secret Key now disconnects the site fully, the same as the classic screens.
* Fix: On sites with page caching, connecting from the new admin interface now refreshes cached pages after your banner settings arrive, not before.
* Fix: The Protection tab no longer shows the Threat Intelligence panel, whose news items never changed.
* Fix: On connected sites, Save WordPress Settings now saves your WordPress settings only. It no longer changes your live banner's colours, position, opacity or consent behaviour; it still updates the banner's privacy policy link from your WordPress privacy page.
* Fix: On sites using CCPA or Other U.S. State Laws, the Do Not Sell link you enter with your laws is now saved to your banner (its default language). An address that is not a full web link is refused and nothing is saved.
* Fix: In setup, Apply & Finish now applies the languages you selected.
* Fix: Plan, pricing and language screens now list the same features, limits and discount as the product.
* Fix: Signing in from a WordPress installed in a subfolder (for example example.com/blog) now connects the app already on that domain, instead of stopping with "Domain URL already exists".
* Fix: On new accounts with no app yet, signing in from the plugin now creates the app for your site, instead of stopping with "No apps found".
* Fix: On accounts with two-step verification, signing in from the plugin now asks for the verification code instead of connecting with the password alone.

= 3.1.12 =
* Improvement: Your site stays connected and protected through a brief network or server problem, rather than waiting for the next scheduled check to recover.
* Improvement: Banner settings from your account hold steady between checks.
* Improvement: On multisite networks where the plugin is network-activated but each site keeps its own account, the WP Consent API integration follows that site's own selected privacy laws.
* Improvement: On multisite networks, your privacy laws, banner design, visit figures and consent records show up consistently across every screen, and visit-limit warnings reach each site.
* Improvement: On the Consent Logs screen, records that cannot be loaded are now reported as such instead of appearing as an empty list, and the CSV export does the same — a log with no entries and a log that could not be reached no longer look alike.
* Improvement: Upgrading to a paid plan now waits for the payment to be confirmed before reporting it. A declined card, or a network problem during checkout, is reported plainly with the reason — previously the upgrade could appear to have gone through and then revert. Connecting a site and adding billing details confirm their result the same way.
* Improvement: Forms protected by Gravity Forms reCAPTCHA wait for reCAPTCHA to finish loading after a visitor accepts cookies, so the form submits without a reload.
* Improvement: The Compliance dashboard reports what it can see — which protections are switched on. Turning Autoblocking off is no longer flagged where your selected laws permit it, and a switched-off script blocking engine is called out clearly.

= 3.1.11 =
* Fix: Region-specific (geolocation) rules now apply from a visitor's very first pageview, not just after the plugin's next scheduled refresh — as long as your settings synced within the last 12 hours.
* Fix: Free-plan sites now show their real 1,000 visits/month allowance right away instead of 0 right after reconnecting an account or switching back from a paid plan.

= 3.1.10 =
* New: Two controls over script blocking on the Configuration tab, where there was one. "Autoblocking" keeps its existing job — holding third-party scripts until a visitor chooses. The new "Script blocking engine" switch turns Cookie Compliance's blocking off entirely, for every visitor and every region, if you'd rather handle it yourself or with another tool. Both are on by default, so nothing changes unless you want it to.
* Fix: On sites connected to a Cookie Compliance account, a second publish made within about two minutes of the first now reaches your site promptly — handy when you're adjusting settings and republishing to check the result. What you publish has always been saved correctly; this shortens the wait for the site to pick it up. Affects 3.1.3 through 3.1.9, and complements the more frequent scheduled check added in 3.1.9.
* Fix: On WordPress multisite networks, the settings every site shares — your Cookie Compliance account, banner and blocking list — are now protected, so only a Network Administrator can change them and the whole network stays on the right account. Sites with their own separate account keep full control, and single-site installs are unaffected.
* Fix: On Free-plan sites that reach their monthly visit limit, your Autoblocking choice is now remembered while blocking is paused, and applies again the moment the next cycle begins — including if you save other settings in the meantime.
* Fix: On Free-plan sites, the visit-limit alert now appears only once autoblocking has actually paused — so it no longer warns that scripts may be firing while your Autoblocking setting still reads "On".

= 3.1.9 =
* Fix: On sites that honour Global Privacy Control or Do Not Track, a visitor's opt-out is now applied as soon as the banner can act on it, instead of waiting for your settings to load.
* Fix: On sites using Gravity Forms with Google reCAPTCHA, visitors can page through a multi-page form before choosing cookies — only the final submit waits for consent. Since 3.1.5 Next and Previous waited too. Worth retesting if you run a multi-page form.
* Fix: On those same sites, a visitor who has already accepted cookies is no longer asked to accept again when submitting. They are now told that the form is still loading, or that reCAPTCHA did not load, whichever is the case.
* Tweak: On those same sites, a developer can switch this compatibility off site-wide with the `cookie_notice_gravity_forms_recaptcha_enabled` filter. Google reCAPTCHA is still held until a visitor accepts, either way.
* Fix: On sites with page caching, your caching plugin is now told not to store pages viewed by anyone who can manage the banner. Script blocking is off on those pages, so a cached copy served to a visitor left them unprotected. Most caching plugins honour this; a CDN that ignores your site's caching rules needs its own exclusion for logged-in users. Purge your cache once after updating — copies already stored are not cleared automatically.
* Tweak: On sites connected to a Cookie Compliance account, the requests the plugin already makes now carry a little more about your setup — its version and which features are on, your site's language, basic diagnostics, which caching or optimisation plugins you use, and whether a Google, Meta or Microsoft tracking plugin is active. Nothing about your visitors, your content or your users is sent; the Privacy section lists it all.
* Tweak: On those same sites, publishing usually pushes your changes out within seconds; the scheduled check behind that now runs twice a day instead of once, halving the wait when a push cannot get through.

= 3.1.8 =
* Improvement: On sites running WordPress in a language other than English, the Compliance settings screens can now be translated. Their text was previously fixed in English no matter which language your site used. Translations are supplied by the translation community, so screens stay in English until a translation for your language is available.
* Fix: On sites using reCaptcha by BestWebSoft, the captcha now appears as soon as a visitor accepts cookies, rather than only when they accept within the first few seconds of the page loading. Until they accept, the form says that the captcha needs their consent, instead of reporting a connection problem.
* Tweak: On sites using Google, Facebook or Microsoft Consent Mode, your signal settings now travel with the page, so those platforms receive them from the first pageview of a visit.

= 3.1.7 =
* Rebrand: Plugin renamed from "Compliance by Hu-manity.co" to "Cookie Compliance for WordPress" — one product, of which this plugin is the WordPress half. The plugin's admin screens, and the name a screen reader announces for the banner, now read "Cookie Compliance" throughout. Your settings, connection, consent records and updates are unchanged; nothing to do. Renamed text may show in English until translations catch up.
* Fix: On sites using Google Consent Mode, the Advertising, Analytics and Functional group controls are replaced by one control per signal, still grouped under those headings. Each changes only its own signal, so Security Storage is no longer reset by another control and no longer reports itself as not applied. It can also be set to Basic Operations, for storage that is strictly necessary on your site.
* Fix: On sites connected to a Cookie Compliance account, opening Upgrade to Pro after being signed in a day or more now returns you to sign-in, instead of an error that refreshing could not clear.
* Fix: On sites whose domain was moved to a different Cookie Compliance app or plan, the visit limit now follows the current plan. It is enforced only from recent visit figures, and Sync Config is no longer switched off when the limit is reached — it is what clears it. Google Consent Mode no longer depends on your visit allowance, and your consent records stay viewable over it.
* Tweak: The Compliance settings screen now opens straight away and refreshes from the Admin Portal in the background, instead of showing nothing until that finished. If the refresh cannot complete, it says it is showing your last synced settings, and when they were synced.
* Tweak: If your consent mode settings change elsewhere while you have the Consent Modes panel open, your unsaved edits are kept and the panel tells you the stored settings have moved on.
* Tweak: Site Health now reports your plan, cycle visits against your limit, and how old the usage figures are — measured from when they were calculated, not from when this site last pulled them.

= 3.1.6 =
* Tweak: On sites managed from both the Admin Portal and the WordPress Protection screen, saving one consent mode setting now leaves the others exactly as you set them.
* Tweak: On sites using Google, Facebook, or Microsoft consent modes, each signal is now matched to a purpose category — Content Personalization, Site Optimization, or Ad Personalization — so the setting you pick is what the banner sends, and the category names match the Admin Portal. The earlier "Always" option has been retired; if you used it, open Protection and choose a category.

= 3.1.5 =
* Fix: On sites using Gravity Forms with Google reCAPTCHA, forms can now be submitted as soon as a visitor accepts cookies — on the same page, with no reload. Previously the submit button could stay in a loading state indefinitely. Visitors who have not chosen yet are now asked to accept cookies, instead of seeing a button that appears to do nothing. Sites that have already moved Google Recaptcha to Basic Operations are unaffected.
* Fix: On sites where visitors sign in — membership sites, online courses, shops — signed-in visitors now get cookie blocking and the correct consent signals to Google, Microsoft and Meta, the same as every other visitor. Previously any signed-in visitor was treated as someone working on the site: nothing was held back for them, and those services were told consent had been given before the visitor had answered the banner. Blocking is still switched off for users who can manage the banner, so you can keep working on your own site as before. If your site needs a wider exemption, a developer can adjust it with the `cn_manage_cookie_notice_cap` filter.

= 3.1.4 =
* Fix: On sites protected by a security plugin or firewall (such as WordFence), saving your settings after adding Google Tag Manager or analytics code could fail with a "403" error. The plugin now sends that code in a form these tools don't mistake for an attack, so your settings save normally.
* Fix: The consent banner now displays and blocks cookies reliably on sites using a JavaScript optimizer — including WP Rocket, Autoptimize, LiteSpeed Cache, SiteGround Speed Optimizer, WP Fastest Cache, and WP Hummingbird's "Delay JavaScript". These tools could delay or combine the Cookie Compliance script, so the banner appeared late (or not at all) and cookies could load before a visitor consented; the plugin now signals them to leave its script alone, whether or not the plugin's "Caching Compatibility" option is enabled.

Older versions (3.1.3 and earlier): see changelog.txt in the plugin folder.

== Upgrade Notice ==

= 3.1.15 =
Plugin page refresh only. No change to your banner or settings.
