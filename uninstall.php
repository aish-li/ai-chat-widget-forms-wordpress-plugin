<?php
/**
 * Removes plugin options when deleted from WordPress.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'aishli_chat_settings' );
