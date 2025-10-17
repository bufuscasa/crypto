<?php

namespace mycryptocheckout;

use Exception;

/**
	@brief		Handles admin things such as settings and currencies.
	@since		2017-12-09 07:05:04
**/
trait admin_trait
{
	/**
		@brief		Do some activation.
		@since		2017-12-09 07:12:19
	**/
	public function activate()
	{
		global $wpdb;

		// Rename the wallets key.
		if ( $this->is_network )
			$wpdb->update( $wpdb->sitemeta, [ 'meta_key' => 'mycryptocheckout\MyCryptoCheckout_wallets' ], [ 'meta_key' => 'mycryptocheckout\MyCryptoCheckout_' ] );
		else
			$wpdb->update( $wpdb->options, [ 'option_name' => 'MyCryptoCheckout_wallets' ], [ 'option_name' => 'MyCryptoCheckout_' ] );

		wp_schedule_event( time(), 'hourly', 'mycryptocheckout_hourly' );

		// Run as soon as plugin is active.
		$next = wp_next_scheduled( 'mycryptocheckout_retrieve_account' );
		wp_unschedule_event( $next, 'mycryptocheckout_retrieve_account' );
		wp_schedule_single_event( time(), 'mycryptocheckout_retrieve_account' );
	}

	/**
		@brief		Admin account display and sync.
		@since		2017-12-11 14:20:17
	**/
	public function admin_account()
	{
		$form = $this->form();
		$form->id( 'account' );
		$r = '';

		if ( ! function_exists('curl_version') )
			$r .= $this->error_message_box()->_( __( 'Your PHP CURL module is missing. MyCryptoCheckout may not work 100% well.', 'mycryptocheckout' ) );

		$retrieve_account = $form->secondary_button( 'retrieve_account' )
			->value( __( 'Refresh your account data', 'mycryptocheckout' ) );

		if ( $this->debugging() )
			$delete_account = $form->secondary_button( 'delete_account' )
				->value( __( 'Delete account data', 'mycryptocheckout' ) );

		if ( $form->is_posting() )
		{
			$form->post();
			$form->use_post_values();

			if ( $this->debugging() )
				if ( isset($delete_account) && $delete_account->pressed() )
				{
					$this->api()->account()->delete();
				}

			if ( $retrieve_account->pressed() )
			{
				MyCryptoCheckout()->delete_site_option( 'public_listing' );

				$result = $this->mycryptocheckout_retrieve_account();
				if ( $result )
				{
					$r .= $this->info_message_box()->_( __( 'Account data refreshed!', 'mycryptocheckout' ) );
					try
					{
						MyCryptoCheckout()->api()->payments()->send_unsent_payments();
					}
					catch( Exception $e )
					{
						$r .= $this->error_message_box()->_( $e->getMessage() );
					}
				}
				else
					$r .= $this->error_message_box()->_( __( 'Error refreshing your account data. Is your site password protected? Do you have coming soon / maintenance mode enabled? A firewall blocking api.mycryptocheckout.com?', 'mycryptocheckout' ) );
			}
		}

		// ======================================================
		// PATCH: utilizza factory locale/remota
		// ======================================================
		require_once plugin_dir_path(__FILE__) . '../includes/class-mycc-account-factory.php';
		$account = \MyCC_Account_Factory::get_account();

		// ======================================================
		// Se Local Mode è attivo, mostra input per limite mensile
		// ======================================================
		if (defined('MYCC_LOCAL_MODE') && MYCC_LOCAL_MODE) {
			require_once plugin_dir_path(__FILE__) . '../includes/class-mycc-local-settings.php';
			$current_limit = \MyCC_Local_Settings::get_limit();

			$limit_input = $form->number('local_limit')
				->value($current_limit)
				->label(__('Limite mensile locale (numero di pagamenti)', 'mycryptocheckout'));

			if ($form->is_posting() && $limit_input->is_valid()) {
				\MyCC_Local_Settings::set_limit($limit_input->get_post_value());
				$r .= $this->info_message_box()->_('Limite mensile locale aggiornato.');
			}
		}

		// ======================================================
		// Visualizzazione dati account (locale o remoto)
		// ======================================================
		if ( method_exists($account, 'is_valid') && ! $account->is_valid() )
			$r .= $this->admin_account_invalid();
		else
			$r .= $this->admin_account_valid( $account );

		$r .= $form->open_tag();
		$r .= $form->display_form_table();
		$r .= $form->close_tag();

		echo $r;
	}

	/**
		@brief		Show invalid account message.
	**/
	public function admin_account_invalid()
	{
		$r = $this->error_message_box()->_( __( 'Your account could not be validated. Please check your settings or switch to Local Mode.', 'mycryptocheckout' ) );
		return $r;
	}

	/**
		@brief		Show valid account summary.
	**/
	public function admin_account_valid( $account )
	{
		$r = '';
		if ( method_exists($account, 'get_payments_left') )
		{
			$remaining = $account->get_payments_left();
			$r .= sprintf( __( '<p>You have <strong>%d</strong> payments remaining this month.</p>', 'mycryptocheckout' ), $remaining );
		}
		return $r;
	}

	/**
		@brief		Allow the user to sort the wallets via ajax.
		@since		2018-10-17 18:54:22
	**/
	public function wp_ajax_mycryptocheckout_sort_wallets()
	{
		if ( ! isset( $_REQUEST[ 'nonce' ] ) )
			wp_die( 'No nonce.' );
		$nonce = $_REQUEST[ 'nonce' ];

		if ( ! wp_verify_nonce( $nonce, 'mycryptocheckout_sort_wallets' ) )
			wp_die( 'Invalid nonce.' );

		// Load the wallets.
		$wallets = $this->wallets();

		foreach( $wallets as $wallet_id => $wallet )
		{
			foreach( $_POST[ 'wallets' ] as $wallet_order => $post_wallet_id )
			{
				if ( $wallet_id != $post_wallet_id )
					continue;
				$wallet->set_order( $wallet_order );
			}
		}

		$wallets->save();
	}
}
