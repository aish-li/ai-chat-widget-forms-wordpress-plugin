# AI Chat Widget & Forms by AIsh.li (WordPress Plugin)

Official WordPress plugin for **[AIsh.li](https://aish.li)** — embed privacy-first AI support chat widgets and JSON Schema conversational forms on any WordPress site using a lightweight `<ai-chat>` Web Component isolated inside a sandboxed iframe.

- **WordPress.org slug**: `ai-chat-widget-forms-by-aishli`
- **Display Title**: AI Chat Widget & Forms by AIsh.li
- **Requires**: WordPress 6.2+, PHP 7.4+
- **License**: GPL-2.0-or-later

Try the live sandbox without signup at [trychatwidget.com](https://trychatwidget.com).

## Features

- Admin settings page under **Settings -> AIsh.li Chat** with automatic site origin detection for domain whitelisting
- Sitewide floating footer widget toggle (`open`, `max`, `dock`, `history`)
- `[aish_chat]` shortcode for embedding on specific pages or posts
- ES module script loading (`wp_enqueue_script_module()` on WP 6.5+, classic fallback on WP 6.2–6.4)
- Zero Google Analytics or advertising cookies inside embedded `<ai-chat>` widgets
- Clean `uninstall.php` removing saved plugin options

## Shortcode Examples

```text
[aish_chat agent="your-account/your-agent"]
[aish_chat agent="demo/restaurant" dock="true" open="true"]
[aish_chat agent="your-account/support" history="on" max="true"]
```

## External Services

When enabled on a page with a valid Agent ID, this plugin loads `https://widget.aish.li/widget.js` and sends visitor chat messages and host origin headers to `https://api.aish.li` (operated by AIsh.li). See the [Terms of Service](https://aish.li/en/docs/terms), [Privacy Policy](https://aish.li/en/docs/privacy), and [GDPR Compliance Guide](https://aish.li/en/docs/gdpr).

## Documentation & Links

- [Chat Widgets Guide](https://aish.li/en/docs/widget)
- [Integrations & Examples (`aish-li/aish.li-integrations`)](https://github.com/aish-li/aish.li-integrations)
- [Widget Sites Whitelist](https://aish.li/en/keys/widgets)
- [Public Agents Directory](https://aish.li/en/agents)

## License

GPL-2.0-or-later — see [LICENSE](LICENSE).
