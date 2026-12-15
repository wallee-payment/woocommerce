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
	<p><strong><?php esc_html_e( 'There was an issue executing the database migration for wallee.', 'woo-wallee' ); ?></strong></p>
	<?php if ( ! empty( $migration_error ) ) : ?>
		<p><code><?php echo wp_kses( $migration_error, array() ); ?></code></p>
	<?php endif; ?>
	<p><?php esc_html_e( 'The migration is retried on every request until it succeeds. Payment methods may not be available until then. Please make sure the database user is allowed to create, alter and rename tables, then reload this page. If the problem persists, contact support and include this message and the WooCommerce logs.', 'woo-wallee' ); ?></p>
</div>
