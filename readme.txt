=== AIsh.li AI Chat Widget & Forms ===
Contributors: aishli
Tags: ai chat, chat widget, chatbot, conversational form, survey
Requires at least: 6.2
Tested up to: 7.2
Stable tag: 1.0.2
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Privacy-first AI chat widget, support chatbot, and conversational forms & surveys with JSON Schema output and zero model training.

== Description ==

**AIsh.li AI Chat Widget & Forms** connects your WordPress site to custom AI agents, customer support chatbots, and progressive JSON Schema conversational forms and surveys powered by [AIsh.li](https://aish.li).

Instead of loading bloated scripts that clash with your theme CSS, the widget renders as a lightweight `<ai-chat>` Web Component isolated inside a sandboxed iframe with domain origin whitelisting.

= Key Features =

* **Two-Step Setup**: Enter your Public Agent ID under **Settings -> AIsh.li Chat** and whitelist your site domain.
* **Sitewide Widget or `[aishli_chat]` Shortcode**: Show the floating widget across all public pages, or place it selectively on Support, Contact, or Booking pages.
* **Conversational Forms & Surveys**: Collect structured lead, booking, survey, or support fields through natural multi-turn dialogue.
* **Sandboxed iframe Isolation**: Zero CSS/JS collisions with your WordPress theme or page builder.
* **Zero Tracking Cookies in Widget**: Embedded `<ai-chat>` widgets do not load Google Analytics, advertising cookies, or session replay scripts.
* **Commercial Zero-Training Inference**: Prompts and visitor conversations are not used to train foundation models.
* **Optional Display Modes**: Configure `open`, `max`, `dock` (desktop right-hand side panel), `theme` (`auto`, `light`, or `dark`; default `auto` follows visitor system preference), `page_context` (default on; opt out with `page_context="off"`), and offline `demo` replay attributes.

Try the interactive sandbox without signup at [trychatwidget.com](https://trychatwidget.com).

== Installation ==

1. Upload the `aishli-ai-chat-widget-forms` folder to `/wp-content/plugins/` (or install via **Plugins -> Add New**).
2. Activate the plugin through the **Plugins** screen in WordPress.
3. Whitelist your site origin (shown automatically on the plugin settings page) under [Widget Sites](https://aish.li/en/keys/widgets) in your AIsh.li account.
4. Set your agent visibility to **Public** under [Agents](https://aish.li/en/agents).
5. Open **Settings -> AIsh.li Chat**, enter your Agent ID (for example `your-account/support`), enable the sitewide footer widget or use the `[aishli_chat]` shortcode, and click **Save Changes**.

= Shortcode Examples =

* `[aishli_chat agent="your-account/your-agent"]`
* `[aishli_chat agent="demo/restaurant" dock="true" open="true"]`
* `[aishli_chat agent="your-account/support" max="true"]`
* `[aishli_chat agent="your-account/support" page_context="off"]`
* `[aishli_chat agent="your-account/support" theme="light"]`

== External Services ==

This plugin connects to the AIsh.li platform to load the embeddable `<ai-chat>` chat widget and process visitor chat conversations. No scripts or requests are sent unless a valid Agent ID is active on the page (via the sitewide footer option or the `[aishli_chat]` shortcode).

* **Widget Script CDN (`https://widget.aish.li/widget.js`)**: Loaded asynchronously when the widget is displayed so the `<ai-chat>` Web Component and sandboxed iframe can render.
* **AIsh.li Runtime API (`https://api.aish.li`)**: When a website visitor opens the widget and submits a message, the visitor's message, session identifier, host site origin (for whitelist verification), and by default the visitor's sanitized page URL (`origin + pathname` only; query strings and hash fragments stripped) are sent to AIsh.li to generate the AI response and return structured form outputs if configured. Disable page URL sharing globally under **Settings -> AIsh.li Chat** or per page with `[aishli_chat ... page_context="off"]`. Only publicly accessible pages can be fetched by HTTP-enabled agents (host cookies and auth tokens are never read or forwarded).

For full legal and privacy details, see:

* [AIsh.li Terms of Service](https://aish.li/en/docs/terms)
* [AIsh.li Privacy Policy](https://aish.li/en/docs/privacy)
* [GDPR Compliance Guide](https://aish.li/en/docs/gdpr)

== Frequently Asked Questions ==

= Do I need an AIsh.li account? =

Yes. You can create a free account with 50 starter trial credits at [aish.li](https://aish.li) (or bring your own Gemini API key via BYOK).

= Why does the widget show an origin error? =

For quota security, AIsh.li blocks embeds from unregistered domains. Copy the exact origin displayed at the top of **Settings -> AIsh.li Chat** and add it under [Widget Sites](https://aish.li/en/keys/widgets).

= Will the widget break my theme CSS or slow down my site? =

No. The loader script is loaded asynchronously as an ES module (`type="module" async`) only on pages where the widget is enabled, and the chat UI renders inside a sandboxed iframe.

= Are visitor messages used to train AI models? =

No. Commercial inference APIs used by AIsh.li prohibit training foundation models on customer and visitor conversations.

== Screenshots ==

1. Settings screen under Settings -> AIsh.li Chat with automatic origin whitelist helper and shortcode examples.
2. Embedded <ai-chat> widget running inside a sandboxed iframe on a WordPress page.

== Changelog ==

= 1.0.2 =
* Initial WordPress.org Plugin Directory release with plugin screenshots and 128x128 icon asset.

= 1.0.1 =
* Renamed plugin to AIsh.li AI Chat Widget & Forms with slug and text domain `aishli-ai-chat-widget-forms`.
* Added `theme` setting and shortcode attribute (`auto`, `light`, `dark`).
* Added `page_context` setting and shortcode attribute (`on`/`off`) for sanitized page URL sharing, and removed deprecated `history` attribute.

= 1.0.0 =
* Initial release with Settings API configuration, automatic site origin helper, sitewide footer embed, `[aishli_chat]` shortcode, ES module script loading, and clean uninstall support.
