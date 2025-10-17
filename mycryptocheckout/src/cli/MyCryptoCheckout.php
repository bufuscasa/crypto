<?php

namespace mycryptocheckout\cli;

use Exception;

/**
 * MyCryptoCheckout CLI commands.
 * @since 2018-05-30 23:47:17
 */
class MyCryptoCheckout extends \plainview\sdk_mcc\wordpress\cli\base
{
	/**
	 * Update account info from API or Local Mode.
	 *
	 * ## EXAMPLES
	 *
	 *     wp mycryptocheckout update_account
	 *
	 * @subcommand update_account
	 */
	public function update_account()
	{
		try {
			// ======================================================
			// PATCH: gestione modalità locale/remota
			// ======================================================
			if ( defined('MYCC_LOCAL_MODE') && MYCC_LOCAL_MODE ) {
				require_once plugin_dir_path(__FILE__) . '../../includes/class-mycc-account-factory.php';
				$account = \MyCC_Account_Factory::get_account();

				WP_CLI::line( 'Local Mode attivo — account simulato.' );
				WP_CLI::line( sprintf( 'Pagamenti residui: %d', $account->get_payments_left() ) );
				return;
			}
			// ======================================================

			// In modalità remota usa l’API ufficiale
			$result = \MyCryptoCheckout()->mycryptocheckout_retrieve_account();

			if ( $result )
				\WP_CLI::line( 'Account info updated. :) ' );
			else
				throw new Exception( 'Account info update failed. :(' );

		} catch ( Exception $e ) {
			\WP_CLI::error( $e->getMessage() );
		}
	}
}
