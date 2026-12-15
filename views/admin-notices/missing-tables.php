<?php
/**
 * Plugin Name: Wallee
 * Author: wallee AG
 * Text Domain: wallee
 * Domain Path: /languages/
 *
 * Wallee
 * This plugin will add support for all Wallee payments methods and connect the Wallee servers to your WooCommerce webshop (https://www.wallee.com).
 *
 * @category Class
 * @package  Wallee
 * @author   wallee AG (https://www.wallee.com)
 * @license  http://www.apache.org/licenses/LICENSE-2.0 Apache Software License (ASL 2.0)
 */

defined( 'ABSPATH' ) || exit;

?>
<div class="error notice notice-error">
	<p><strong><?php esc_html_e( 'wallee is missing required database tables. Payment methods are not available until they are restored.', 'woo-wallee' ); ?></strong></p>
	<p><?php esc_html_e( 'Missing tables:', 'woo-wallee' ); ?> <code><?php echo esc_html( implode( ', ', $missing_tables ) ); ?></code></p>
	<p><?php esc_html_e( 'Check whether the tables exist under an older name (for example with a "wc_" prefix) and restore them from a backup or rename them. Contact support and include this message and the WooCommerce logs if you need help.', 'woo-wallee' ); ?></p>
</div>
