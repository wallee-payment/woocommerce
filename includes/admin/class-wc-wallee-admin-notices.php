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

/**
 * WC Wallee Admin Notices class
 */
class WC_Wallee_Admin_Notices {

	/**
	 * Init.
	 *
	 * @return void
	 */
	public static function init() {
		add_action(
			'admin_notices',
			array(
				__CLASS__,
				'manual_tasks_notices',
			)
		);
		add_action(
			'admin_notices',
			array(
				__CLASS__,
				'round_subtotal_notices',
			)
		);
		add_action(
			'admin_notices',
			array(
				__CLASS__,
				'missing_tables_notices',
			)
		);
	}

	/**
	 * Manual task notices.
	 *
	 * @return void
	 */
	public static function manual_tasks_notices() {
		$number_of_manual_tasks = WC_Wallee_Service_Manual_Task::instance()->get_number_of_manual_tasks();
		if ( 0 === (int) $number_of_manual_tasks ) {
			return;
		}
		$manual_taks_url = self::get_manual_tasks_url();
		require_once WC_WALLEE_ABSPATH . '/views/admin-notices/manual-tasks.php';
	}

	/**
	 * Returns the URL to check the open manual tasks.
	 *
	 * @return string
	 */
	protected static function get_manual_tasks_url() {
		$manual_task_url = WC_Wallee_Helper::instance()->get_base_gateway_url();
		$space_id = get_option( WooCommerce_Wallee::WALLEE_CK_SPACE_ID );
		if ( ! empty( $space_id ) ) {
			$manual_task_url .= '/s/' . $space_id . '/manual-task/list';
		}

		return $manual_task_url;
	}

	/**
	 * Round subtotal notices.
	 *
	 * @return void
	 */
	public static function round_subtotal_notices() {
		$screen = get_current_screen();
		if ( 'woocommerce_page_wc-settings' === $screen->id ) {
			if ( wc_tax_enabled() && ( 'yes' === get_option( 'woocommerce_tax_round_at_subtotal' ) ) ) {
				if ( 'yes' === get_option( WooCommerce_Wallee::WALLEE_CK_ENFORCE_CONSISTENCY ) ) {
					$error_message = esc_html__( "'WooCommerce > Settings > Wallee > Enforce Consistency' and 'WooCommerce > Settings > Tax > Rounding' are both enabled. Please disable at least one of them.", 'woo-wallee' );
					WooCommerce_Wallee::instance()->log( $error_message, WC_Log_Levels::ERROR );
					require_once WC_WALLEE_ABSPATH . '/views/admin-notices/round-subtotal-warning.php';
				}
			}
		}
	}

	/**
	 * Migration failed notices.
	 *
	 * @return void
	 */
	public static function migration_failed_notices() {
		$migration_error = WC_Wallee_Migration::get_migration_error();
		require_once WC_WALLEE_ABSPATH . 'views/admin-notices/migration-failed.php';
	}

	/**
	 * Notice for required plugin tables that are missing although no migration is pending.
	 *
	 * @return void
	 */
	public static function missing_tables_notices() {
		// A failed migration already shows its own notice.
		if ( null !== WC_Wallee_Migration::get_migration_error() || ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}
		try {
			$missing_tables = WC_Wallee_Migration::get_missing_tables();
		} catch ( Exception $e ) {
			return;
		}
		if ( empty( $missing_tables ) ) {
			return;
		}
		require_once WC_WALLEE_ABSPATH . 'views/admin-notices/missing-tables.php';
	}

	/**
	 * Plugin deactivated.
	 *
	 * @return void
	 */
	public static function plugin_deactivated() {
		require_once WC_WALLEE_ABSPATH . 'views/admin-notices/plugin-deactivated.php';
	}

	/**
	 * Subscription plugin deactivated.
	 *
	 * @return void
	 */
	public static function subscription_plugin_deactivated() {
		require_once WC_WALLEE_ABSPATH . 'views/admin-notices/subscription-plugin-deactivate.php';
	}
}
WC_Wallee_Admin_Notices::init();
