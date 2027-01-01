# AIsh.li AI Chat Widget & Forms (WordPress Plugin)

Official WordPress plugin for **[AIsh.li](https://aish.li)** — embed privacy-first AI support chat widgets and JSON Schema conversational forms on any WordPress site using a lightweight `<ai-chat>` Web Component isolated inside a sandboxed iframe.

Install directly from the **[WordPress.org Plugin Directory](https://wordpress.org/plugins/aishli-ai-chat-widget-forms/)** (or search for **AIsh.li AI Chat Widget & Forms** under **Plugins -> Add New** in wp-admin).

- **WordPress.org**: [wordpress.org/plugins/aishli-ai-chat-widget-forms](https://wordpress.org/plugins/aishli-ai-chat-widget-forms/)
- **WordPress.org slug**: `aishli-ai-chat-widget-forms`
- **Display Title**: AIsh.li AI Chat Widget & Forms
- **Requires**: WordPress 6.2+, PHP 7.4+
- **License**: GPL-2.0-or-later

Try the live sandbox without signup at [trychatwidget.com](https://trychatwidget.com).

## Features

- Admin settings page under **Settings -> AIsh.li Chat** with automatic site origin detection for domain whitelisting
- Sitewide floating footer widget toggle (`open`, `max`, `dock`, `page_context`, `theme`)
- `[aishli_chat]` shortcode for embedding on specific pages or posts
- ES module script loading (`wp_enqueue_script_module()` on WP 6.5+, classic fallback on WP 6.2–6.4)
- Zero Google Analytics or advertising cookies inside embedded `<ai-chat>` widgets
- Clean `uninstall.php` removing saved plugin options

## Shortcode Examples

```text
[aishli_chat agent="your-account/your-agent"]
[aishli_chat agent="demo/restaurant" dock="true" open="true"]
[aishli_chat agent="your-account/support" max="true"]
[aishli_chat agent="your-account/support" page_context="off"]
[aishli_chat agent="your-account/support" theme="light"]
```

## Local Testing with WordPress Playground

Test the plugin in an ephemeral local WordPress instance with zero database setup:

```bash
npx --yes @wp-playground/cli server --auto-mount
```

Then activate the plugin under **Plugins**, whitelist `http://127.0.0.1:9400` in [Widget Sites](https://aish.li/en/keys/widgets), enter a Public Agent ID under **Settings -> AIsh.li Chat**, and save.

## External Services

When enabled on a page with a valid Agent ID, this plugin loads `https://widget.aish.li/widget.js` and sends visitor chat messages, host origin headers, and (by default) the visitor's sanitized page URL (`origin + pathname` only — query strings and hash fragments are stripped) to `https://api.aish.li` (operated by AIsh.li). Uncheck **Share Page URL Context** in settings or pass `page_context="off"` to the shortcode to disable page URL sharing. Only publicly accessible pages can be fetched by HTTP-enabled agents (host cookies and login tokens are never read or forwarded). See the [Terms of Service](https://aish.li/en/docs/terms), [Privacy Policy](https://aish.li/en/docs/privacy), and [GDPR Compliance Guide](https://aish.li/en/docs/gdpr).

## Documentation & Links

- [WordPress Integration Docs](https://aish.li/en/docs/integrations/wordpress)
- [Chat Widgets Guide](https://aish.li/en/docs/widget)
- [Integrations & Examples (`aish-li/aish.li-integrations`)](https://github.com/aish-li/aish.li-integrations)
- [Widget Sites Whitelist](https://aish.li/en/keys/widgets)
- [Public Agents Directory](https://aish.li/en/agents)

## License

GPL-2.0-or-later — see [LICENSE](LICENSE).
