<?php

namespace mycryptocheckout;

/**
	@brief		Handles the setup of menus.
	@since		2017-12-09 07:05:04
**/
trait menu_trait
{
	/**
		@brief		Init!
		@since		2017-12-07 19:34:05
	**/
	public function init_menu_trait()
	{
		$this->add_action( 'admin_menu' );
		$this->add_action( 'network_admin_menu' );
	}

	/**
		@brief		Admin menu callback.
		@since		2017-12-07 19:35:46
	**/
	public function admin_menu()
	{
		$this->enqueue_js();

		// For normal admin.
		add_submenu_page(
			'options-general.php',
			__( 'MyCryptoCheckout Settings', 'mycryptocheckout' ),	// Page heading
			__( 'MyCryptoCheckout', 'mycryptocheckout' ),			// Menu item name
			'manage_options',
			'mycryptocheckout',
			[ &$this, 'admin_menu_tabs' ]
		);
	}

	public function admin_menu_tabs()
	{
		$tabs = $this->tabs();

		if (
			( ! defined( 'MYCRYPTOCHECKOUT_DISABLE_WALLET_EDITOR' ) )
			||
			( MYCRYPTOCHECKOUT_DISABLE_WALLET_EDITOR !== true )
		)
		{
			$tabs->tab( 'currencies' )
				->callback_this( 'admin_currencies' )
				->heading( __( 'MyCryptoCheckout Currencies', 'mycryptocheckout' ) )
				->name( __( 'Currencies', 'mycryptocheckout' ) );

			if ( $tabs->get_is( 'edit_wallet' ) )
			{
				$wallet_id = $_GET[ 'wallet_id' ];
				$wallets = $this->wallets();
				$wallet = $wallets->get( $wallet_id );
				$tabs->tab( 'edit_wallet' )
					->callback_this( 'admin_edit_wallet' )
					->heading( sprintf( __( 'Editing %s wallet', 'mycryptocheckout' ), $wallet->get_currency_id() ) )
					->name( __( 'Edit wallet', 'mycryptocheckout' ) )
					->parameters( $wallet_id );
			}
		}

		// ======================================================
		// PATCH: scheda Account compatibile con Local Mode
		// ======================================================
		require_once plugin_dir_path(__FILE__) . '../includes/class-mycc-account-factory.php';
		$account = \MyCC_Account_Factory::get_account();

		$tabs->tab( 'account' )
			->callback_this( 'admin_account' )
			->heading( __( 'MyCryptoCheckout Account', 'mycryptocheckout' ) )
			->name( __( 'Account', 'mycryptocheckout' ) );

		// Mostra in intestazione il tipo di account (locale/remoto)
		if (defined('MYCC_LOCAL_MODE') && MYCC_LOCAL_MODE) {
			$tabs->tab( 'account' )
				->heading( __( 'Local Account Mode (offline)', 'mycryptocheckout' ) );
		} else {
			$tabs->tab( 'account' )
				->heading( __( 'Remote Account Mode (API active)', 'mycryptocheckout' ) );
		}
		// ======================================================

		$tabs->tab( 'autosettlements' )
			->callback_this( 'autosettlement_admin' )
			->heading( __( 'MyCryptoCheckout Autosettlement Settings', 'mycryptocheckout' ) )
			->name( __( 'Autosettlements', 'mycryptocheckout' ) );

		if ( $tabs->get_is( 'autosettlement_edit' ) )
		{
			$autosettlement_id = $_GET[ 'autosettlement_id' ];
			$autosettlements = $this->autosettlements();
			$autosettlement = $autosettlements->get( $autosettlement_id );
			$tabs->tab( 'autosettlement_edit' )
				->callback_this( 'autosettlement_edit' )
				->heading( sprintf( __( 'Editing autosettlement %s', 'mycryptocheckout' ), $autosettlement->get_type() ) )
				->name( __( 'Edit autosettlement', 'mycryptocheckout' ) )
				->parameters( $autosettlement_id );
		}

		$tabs->tab( 'donations' )
			->callback_this( 'admin_donations' )
			->heading( __( 'MyCryptoCheckout Donations', 'mycryptocheckout' ) )
			->name( __( 'Donations', 'mycryptocheckout' ) );

		if ( $this->is_network )
			$tabs->tab( 'local_settings' )
				->callback_this( 'admin_local_settings' )
				->heading( __( 'MyCryptoCheckout Network Settings', 'mycryptocheckout' ) )
				->name( __( 'Global Settings', 'mycryptocheckout' ) );

		$tabs->tab( 'tools' )
			->callback_this( 'admin_tools' )
			->heading( __( 'MyCryptoCheckout Tools', 'mycryptocheckout' ) )
			->name( __( 'Tools', 'mycryptocheckout' ) );

		$tabs->tab( 'uninstall' )
			->callback_this( 'admin_uninstall' )
			->heading( __( 'Uninstall MyCryptoCheckout', 'mycryptocheckout' ) )
			->name( __( 'Uninstall', 'mycryptocheckout' ) )
			->sort_order( 90 ); // Always last.

		echo $tabs->render();
	}

	/**
		@brief		Network admin menu setup.
		@since		2017-12-30 20:51:49
	**/
	public function network_admin_menu()
	{
		add_submenu_page(
			'settings.php',
			__( 'MyCryptoCheckout Settings', 'mycryptocheckout' ),	// Page heading
			__( 'MyCryptoCheckout', 'mycryptocheckout' ),			// Menu item name
			'manage_options',
			'mycryptocheckout',
			[ &$this, 'admin_menu_tabs' ]
		);
	}
}
