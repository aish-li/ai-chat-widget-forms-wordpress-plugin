<?php
/**
 * Plugin Name:       AI Chat Widget & Forms by AIsh.li
 * Plugin URI:        https://aish.li/en/docs/widget
 * Description:       Embed privacy-first AI chat widgets and JSON Schema conversational forms on any WordPress site.
 * Version:           1.0.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Author:            AIsh.li
 * Author URI:        https://aish.li
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       ai-chat-widget-forms-by-aish-li
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AISHLI_CHAT_VERSION', '1.0.0' );
define( 'AISHLI_CHAT_OPTION', 'aishli_chat_settings' );
define( 'AISHLI_CHAT_SCRIPT_HANDLE', 'aishli-chat-widget' );
define( 'AISHLI_CHAT_SCRIPT_URL', 'https://widget.aish.li/widget.js' );

/**
 * Returns default plugin settings.
 *
 * @return array<string, mixed>
 */
function aishli_chat_default_settings() {
	return array(
		'agent'        => '',
		'enabled'      => false,
		'open'         => false,
		'max'          => false,
		'dock'         => false,
		'page_context' => true,
		'theme'        => 'auto',
	);
}

/**
 * Returns stored plugin settings merged with defaults.
 *
 * @return array<string, mixed>
 */
function aishli_chat_get_settings() {
	$saved = get_option( AISHLI_CHAT_OPTION, array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return wp_parse_args( $saved, aishli_chat_default_settings() );
}

/**
 * Validates an AIsh.li agent identifier (format: account/agent-slug).
 *
 * @param string $agent Raw agent identifier.
 * @return bool
 */
function aishli_chat_is_valid_agent_id( $agent ) {
	return (bool) preg_match( '/^[a-zA-Z0-9._-]+\/[a-zA-Z0-9._-]+$/', $agent );
}

/**
 * Sanitizes and validates a demo JSON filename attribute.
 *
 * @param string $demo Raw demo filename.
 * @return string
 */
function aishli_chat_sanitize_demo( $demo ) {
	$demo = trim( sanitize_text_field( (string) $demo ) );
	if ( '' === $demo ) {
		return '';
	}
	if ( preg_match( '/^[a-zA-Z0-9._-]+\.json$/', $demo ) ) {
		return $demo;
	}
	return '';
}

/**
 * Sanitizes and validates a widget color theme value.
 *
 * @param string $theme Raw theme attribute or setting value.
 * @return string One of 'auto', 'light', or 'dark'.
 */
function aishli_chat_sanitize_theme( $theme ) {
	$normalized = strtolower( trim( (string) $theme ) );
	if ( in_array( $normalized, array( 'auto', 'light', 'dark' ), true ) ) {
		return $normalized;
	}
	return 'auto';
}

/**
 * Converts a shortcode/settings attribute value to a boolean.
 *
 * @param mixed $value Raw value.
 * @return bool
 */
function aishli_chat_to_bool( $value ) {
	if ( is_bool( $value ) ) {
		return $value;
	}
	$normalized = strtolower( trim( (string) $value ) );
	return in_array( $normalized, array( '1', 'true', 'yes', 'on' ), true );
}

/**
 * Computes this WordPress site's origin URL for AIsh.li domain whitelisting.
 *
 * @return string
 */
function aishli_chat_site_origin() {
	$home   = home_url();
	$scheme = wp_parse_url( $home, PHP_URL_SCHEME );
	$host   = wp_parse_url( $home, PHP_URL_HOST );
	$port   = wp_parse_url( $home, PHP_URL_PORT );

	if ( empty( $scheme ) || empty( $host ) ) {
		return $home;
	}

	$origin = $scheme . '://' . $host;
	if ( ! empty( $port ) ) {
		$origin .= ':' . (int) $port;
	}
	return $origin;
}

/**
 * Sanitizes settings submitted via the WordPress Settings API.
 *
 * @param mixed $input Raw option input.
 * @return array<string, mixed>
 */
function aishli_chat_sanitize_settings( $input ) {
	$defaults = aishli_chat_default_settings();
	if ( ! is_array( $input ) ) {
		return $defaults;
	}

	$previous = aishli_chat_get_settings();
	$raw_agent = isset( $input['agent'] ) ? trim( sanitize_text_field( wp_unslash( $input['agent'] ) ) ) : '';

	if ( '' !== $raw_agent && ! aishli_chat_is_valid_agent_id( $raw_agent ) ) {
		add_settings_error(
			AISHLI_CHAT_OPTION,
			'aishli_chat_invalid_agent',
			__( 'Agent ID must use the format account/agent (letters, numbers, dots, underscores, and hyphens only).', 'ai-chat-widget-forms-by-aish-li' )
		);
		$agent = (string) $previous['agent'];
	} else {
		$agent = $raw_agent;
	}

	return array(
		'agent'        => $agent,
		'enabled'      => ! empty( $input['enabled'] ),
		'open'         => ! empty( $input['open'] ),
		'max'          => ! empty( $input['max'] ),
		'dock'         => ! empty( $input['dock'] ),
		'page_context' => ! empty( $input['page_context'] ),
		'theme'        => aishli_chat_sanitize_theme( isset( $input['theme'] ) ? wp_unslash( $input['theme'] ) : 'auto' ),
	);
}

/**
 * Enqueues the AIsh.li <ai-chat> Web Component module script once per request.
 *
 * Uses wp_enqueue_script_module() on WordPress 6.5+ with a safe fallback to
 * wp_enqueue_script() + script_loader_tag on WordPress 6.2-6.4.
 */
function aishli_chat_enqueue_widget_script() {
	if ( is_admin() ) {
		return;
	}

	if ( function_exists( 'wp_enqueue_script_module' ) ) {
		wp_enqueue_script_module(
			AISHLI_CHAT_SCRIPT_HANDLE,
			AISHLI_CHAT_SCRIPT_URL,
			array(),
			null
		);
		return;
	}

	wp_enqueue_script(
		AISHLI_CHAT_SCRIPT_HANDLE,
		AISHLI_CHAT_SCRIPT_URL,
		array(),
		null,
		array(
			'in_footer' => true,
			'strategy'  => 'async',
		)
	);
}

/**
 * Adds type="module" and async attributes on the fallback classic script loader (WP < 6.5).
 *
 * @param string $tag    Generated script tag HTML.
 * @param string $handle Registered script handle.
 * @return string
 */
function aishli_chat_script_loader_tag( $tag, $handle ) {
	if ( AISHLI_CHAT_SCRIPT_HANDLE !== $handle ) {
		return $tag;
	}

	if ( false === strpos( $tag, 'type="module"' ) && false === strpos( $tag, "type='module'" ) ) {
		$tag = preg_replace( '/<script\b/', '<script type="module"', $tag, 1 );
	}
	if ( false === strpos( $tag, ' async' ) ) {
		$tag = preg_replace( '/<script\b/', '<script async', $tag, 1 );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'aishli_chat_script_loader_tag', 10, 2 );

/**
 * Renders the sanitized <ai-chat> custom element HTML.
 *
 * @param array<string, mixed> $attrs Widget attributes.
 * @return string
 */
function aishli_chat_render_tag( $attrs ) {
	$agent = isset( $attrs['agent'] ) ? trim( sanitize_text_field( (string) $attrs['agent'] ) ) : '';
	if ( '' === $agent || ! aishli_chat_is_valid_agent_id( $agent ) ) {
		return '';
	}

	$parts = array(
		'agent="' . esc_attr( $agent ) . '"',
	);

	if ( ! empty( $attrs['open'] ) ) {
		$parts[] = 'open';
	}
	if ( ! empty( $attrs['max'] ) ) {
		$parts[] = 'max';
	}
	if ( ! empty( $attrs['dock'] ) ) {
		$parts[] = 'dock';
	}
	if ( isset( $attrs['page_context'] ) ) {
		$page_context_raw = $attrs['page_context'];
		$is_disabled      = false;
		if ( is_bool( $page_context_raw ) ) {
			$is_disabled = ! $page_context_raw;
		} else {
			$page_context_norm = strtolower( trim( (string) $page_context_raw ) );
			$is_disabled       = in_array( $page_context_norm, array( 'off', '0', 'false', 'no' ), true );
		}
		if ( $is_disabled ) {
			$parts[] = 'page-context="off"';
		}
	}
	if ( isset( $attrs['theme'] ) ) {
		$theme = aishli_chat_sanitize_theme( (string) $attrs['theme'] );
		if ( 'auto' !== $theme ) {
			$parts[] = 'theme="' . esc_attr( $theme ) . '"';
		}
	}
	if ( ! empty( $attrs['demo'] ) ) {
		$demo = aishli_chat_sanitize_demo( (string) $attrs['demo'] );
		if ( '' !== $demo ) {
			$parts[] = 'demo="' . esc_attr( $demo ) . '"';
		}
	}

	return '<ai-chat ' . implode( ' ', $parts ) . '></ai-chat>';
}

/**
 * Enqueues the widget script early when the sitewide widget is active.
 */
function aishli_chat_maybe_enqueue_sitewide() {
	if ( is_admin() ) {
		return;
	}
	$settings = aishli_chat_get_settings();
	if ( ! empty( $settings['enabled'] ) && aishli_chat_is_valid_agent_id( (string) $settings['agent'] ) ) {
		aishli_chat_enqueue_widget_script();
	}
}
add_action( 'wp_enqueue_scripts', 'aishli_chat_maybe_enqueue_sitewide' );

/**
 * Outputs the sitewide <ai-chat> widget in the footer when enabled.
 */
function aishli_chat_render_sitewide_footer() {
	if ( is_admin() ) {
		return;
	}
	$settings = aishli_chat_get_settings();
	if ( empty( $settings['enabled'] ) ) {
		return;
	}
	$tag = aishli_chat_render_tag( $settings );
	if ( '' === $tag ) {
		return;
	}
	// Output is strictly constructed and escaped inside aishli_chat_render_tag().
	echo "\n" . $tag . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'wp_footer', 'aishli_chat_render_sitewide_footer' );

/**
 * Registers the [aishli_chat] shortcode for embedding on specific pages or posts.
 *
 * Example: [aishli_chat agent="your-account/your-agent" dock="true" open="true"]
 *
 * @param array<string, string>|string $atts Shortcode attributes.
 * @return string
 */
function aishli_chat_shortcode( $atts ) {
	$settings = aishli_chat_get_settings();
	$merged   = shortcode_atts(
		array(
			'agent'        => (string) $settings['agent'],
			'open'         => ! empty( $settings['open'] ) ? 'true' : 'false',
			'max'          => ! empty( $settings['max'] ) ? 'true' : 'false',
			'dock'         => ! empty( $settings['dock'] ) ? 'true' : 'false',
			'page_context' => ! empty( $settings['page_context'] ) ? 'on' : 'off',
			'theme'        => isset( $settings['theme'] ) ? aishli_chat_sanitize_theme( (string) $settings['theme'] ) : 'auto',
			'demo'         => '',
		),
		is_array( $atts ) ? $atts : array(),
		'aishli_chat'
	);

	$attrs = array(
		'agent'        => $merged['agent'],
		'open'         => aishli_chat_to_bool( $merged['open'] ),
		'max'          => aishli_chat_to_bool( $merged['max'] ),
		'dock'         => aishli_chat_to_bool( $merged['dock'] ),
		'page_context' => $merged['page_context'],
		'theme'        => $merged['theme'],
		'demo'         => $merged['demo'],
	);

	$tag = aishli_chat_render_tag( $attrs );
	if ( '' === $tag ) {
		return '';
	}

	aishli_chat_enqueue_widget_script();
	return $tag;
}
add_shortcode( 'aishli_chat', 'aishli_chat_shortcode' );

/**
 * Registers the plugin settings page under Settings -> AIsh.li Chat.
 */
function aishli_chat_register_admin_menu() {
	add_options_page(
		__( 'AI Chat Widget & Forms by AIsh.li', 'ai-chat-widget-forms-by-aish-li' ),
		__( 'AIsh.li Chat', 'ai-chat-widget-forms-by-aish-li' ),
		'manage_options',
		'ai-chat-widget-forms-by-aish-li',
		'aishli_chat_render_settings_page'
	);
}
add_action( 'admin_menu', 'aishli_chat_register_admin_menu' );

/**
 * Registers plugin settings and fields using the WordPress Settings API.
 */
function aishli_chat_register_settings() {
	register_setting(
		'aishli_chat_settings_group',
		AISHLI_CHAT_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'aishli_chat_sanitize_settings',
			'default'           => aishli_chat_default_settings(),
		)
	);

	add_settings_section(
		'aishli_chat_main_section',
		__( 'Widget Configuration', 'ai-chat-widget-forms-by-aish-li' ),
		'__return_empty_string',
		'ai-chat-widget-forms-by-aish-li'
	);

	add_settings_field(
		'aishli_chat_agent',
		__( 'Default Agent ID', 'ai-chat-widget-forms-by-aish-li' ),
		'aishli_chat_field_agent',
		'ai-chat-widget-forms-by-aish-li',
		'aishli_chat_main_section'
	);

	add_settings_field(
		'aishli_chat_enabled',
		__( 'Sitewide Footer Widget', 'ai-chat-widget-forms-by-aish-li' ),
		'aishli_chat_field_checkbox',
		'ai-chat-widget-forms-by-aish-li',
		'aishli_chat_main_section',
		array(
			'key'   => 'enabled',
			'label' => __( 'Display the floating <ai-chat> widget on all public pages', 'ai-chat-widget-forms-by-aish-li' ),
		)
	);

	add_settings_field(
		'aishli_chat_open',
		__( 'Open on Load', 'ai-chat-widget-forms-by-aish-li' ),
		'aishli_chat_field_checkbox',
		'ai-chat-widget-forms-by-aish-li',
		'aishli_chat_main_section',
		array(
			'key'   => 'open',
			'label' => __( 'Open the widget automatically instead of starting minimized', 'ai-chat-widget-forms-by-aish-li' ),
		)
	);

	add_settings_field(
		'aishli_chat_max',
		__( 'Maximized Mode', 'ai-chat-widget-forms-by-aish-li' ),
		'aishli_chat_field_checkbox',
		'ai-chat-widget-forms-by-aish-li',
		'aishli_chat_main_section',
		array(
			'key'   => 'max',
			'label' => __( 'Start maximized or enable fullscreen toggle expansion', 'ai-chat-widget-forms-by-aish-li' ),
		)
	);

	add_settings_field(
		'aishli_chat_dock',
		__( 'Docked Side Panel', 'ai-chat-widget-forms-by-aish-li' ),
		'aishli_chat_field_checkbox',
		'ai-chat-widget-forms-by-aish-li',
		'aishli_chat_main_section',
		array(
			'key'   => 'dock',
			'label' => __( 'Dock as a right-hand side panel on desktop screens (>= 1024px)', 'ai-chat-widget-forms-by-aish-li' ),
		)
	);

	add_settings_field(
		'aishli_chat_page_context',
		__( 'Share Page URL Context', 'ai-chat-widget-forms-by-aish-li' ),
		'aishli_chat_field_checkbox',
		'ai-chat-widget-forms-by-aish-li',
		'aishli_chat_main_section',
		array(
			'key'   => 'page_context',
			'label' => __( 'Share sanitized page URL (origin + path only; query strings and hashes stripped). Uncheck to emit page-context="off". Only publicly accessible pages can be fetched by HTTP-enabled agents.', 'ai-chat-widget-forms-by-aish-li' ),
		)
	);

	add_settings_field(
		'aishli_chat_theme',
		__( 'Color Theme', 'ai-chat-widget-forms-by-aish-li' ),
		'aishli_chat_field_theme',
		'ai-chat-widget-forms-by-aish-li',
		'aishli_chat_main_section'
	);
}
add_action( 'admin_init', 'aishli_chat_register_settings' );

/**
 * Renders the Agent ID text field.
 */
function aishli_chat_field_agent() {
	$settings = aishli_chat_get_settings();
	?>
	<input
		type="text"
		id="aishli_chat_agent"
		name="<?php echo esc_attr( AISHLI_CHAT_OPTION ); ?>[agent]"
		value="<?php echo esc_attr( (string) $settings['agent'] ); ?>"
		placeholder="your-account/your-agent"
		class="regular-text"
	/>
	<p class="description">
		<?php
		printf(
			/* translators: %s: link to AIsh.li Agents directory */
			esc_html__( 'Enter a Public agent ID from %s (for example: demo/restaurant or your-account/support).', 'ai-chat-widget-forms-by-aish-li' ),
			'<a href="' . esc_url( 'https://aish.li/en/agents' ) . '" target="_blank" rel="noopener">AIsh.li Agents</a>'
		);
		?>
	</p>
	<?php
}

/**
 * Renders a boolean checkbox settings field.
 *
 * @param array{key: string, label: string} $args Field arguments.
 */
function aishli_chat_field_checkbox( $args ) {
	$settings = aishli_chat_get_settings();
	$key      = $args['key'];
	$checked  = ! empty( $settings[ $key ] );
	?>
	<label for="aishli_chat_<?php echo esc_attr( $key ); ?>">
		<input
			type="checkbox"
			id="aishli_chat_<?php echo esc_attr( $key ); ?>"
			name="<?php echo esc_attr( AISHLI_CHAT_OPTION ); ?>[<?php echo esc_attr( $key ); ?>]"
			value="1"
			<?php checked( $checked ); ?>
		/>
		<?php echo esc_html( $args['label'] ); ?>
	</label>
	<?php
}

/**
 * Renders the Color Theme select settings field.
 */
function aishli_chat_field_theme() {
	$settings = aishli_chat_get_settings();
	$theme    = aishli_chat_sanitize_theme( isset( $settings['theme'] ) ? (string) $settings['theme'] : 'auto' );
	?>
	<select
		id="aishli_chat_theme"
		name="<?php echo esc_attr( AISHLI_CHAT_OPTION ); ?>[theme]"
	>
		<option value="auto" <?php selected( $theme, 'auto' ); ?>>
			<?php echo esc_html__( 'Auto (match visitor system preference)', 'ai-chat-widget-forms-by-aish-li' ); ?>
		</option>
		<option value="light" <?php selected( $theme, 'light' ); ?>>
			<?php echo esc_html__( 'Light', 'ai-chat-widget-forms-by-aish-li' ); ?>
		</option>
		<option value="dark" <?php selected( $theme, 'dark' ); ?>>
			<?php echo esc_html__( 'Dark', 'ai-chat-widget-forms-by-aish-li' ); ?>
		</option>
	</select>
	<p class="description">
		<?php echo esc_html__( 'Auto omits the theme attribute so the widget follows each visitor\'s prefers-color-scheme setting. Choose Light or Dark to pin a fixed theme matching your site.', 'ai-chat-widget-forms-by-aish-li' ); ?>
	</p>
	<?php
}

/**
 * Renders the plugin settings screen.
 */
function aishli_chat_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$origin = aishli_chat_site_origin();
	?>
	<div class="wrap">
		<h1><?php echo esc_html__( 'AI Chat Widget & Forms by AIsh.li', 'ai-chat-widget-forms-by-aish-li' ); ?></h1>

		<div class="notice notice-info inline">
			<p>
				<strong><?php echo esc_html__( 'Setup Checklist:', 'ai-chat-widget-forms-by-aish-li' ); ?></strong>
				<?php
				printf(
					/* translators: 1: site origin, 2: link to Widget Sites page, 3: link to Agents page */
					esc_html__( '1) Whitelist %1$s under %2$s. 2) Set your agent visibility to Public under %3$s. 3) Enter your Agent ID below and save.', 'ai-chat-widget-forms-by-aish-li' ),
					'<code>' . esc_html( $origin ) . '</code>',
					'<a href="' . esc_url( 'https://aish.li/en/keys/widgets' ) . '" target="_blank" rel="noopener">Widget Sites</a>',
					'<a href="' . esc_url( 'https://aish.li/en/agents' ) . '" target="_blank" rel="noopener">Agents</a>'
				);
				?>
			</p>
		</div>

		<form method="post" action="options.php">
			<?php
			settings_fields( 'aishli_chat_settings_group' );
			do_settings_sections( 'ai-chat-widget-forms-by-aish-li' );
			submit_button();
			?>
		</form>

		<h2><?php echo esc_html__( 'Shortcode Usage', 'ai-chat-widget-forms-by-aish-li' ); ?></h2>
		<p><?php echo esc_html__( 'Embed the widget or a conversational form on specific pages or posts with the [aishli_chat] shortcode:', 'ai-chat-widget-forms-by-aish-li' ); ?></p>
		<pre><code>[aishli_chat agent="your-account/your-agent"]
[aishli_chat agent="demo/restaurant" dock="true" open="true"]
[aishli_chat agent="your-account/support" max="true"]
[aishli_chat agent="your-account/support" page_context="off"]
[aishli_chat agent="your-account/support" theme="light"]</code></pre>

		<p class="description">
			<?php
			printf(
				/* translators: 1: docs link, 2: live sandbox link */
				esc_html__( 'Documentation: %1$s | Interactive Demo Sandbox: %2$s', 'ai-chat-widget-forms-by-aish-li' ),
				'<a href="' . esc_url( 'https://aish.li/en/docs/widget' ) . '" target="_blank" rel="noopener">aish.li/en/docs/widget</a>',
				'<a href="' . esc_url( 'https://trychatwidget.com' ) . '" target="_blank" rel="noopener">trychatwidget.com</a>'
			);
			?>
		</p>
	</div>
	<?php
}

/**
 * Adds a Settings link to the plugin row on the Plugins screen.
 *
 * @param string[] $links Existing action links.
 * @return string[]
 */
function aishli_chat_action_links( $links ) {
	$url = admin_url( 'options-general.php?page=ai-chat-widget-forms-by-aish-li' );
	array_unshift(
		$links,
		'<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'ai-chat-widget-forms-by-aish-li' ) . '</a>'
	);
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'aishli_chat_action_links' );
