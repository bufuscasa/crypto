<?php
/*
Author:             edward_plainview
Author Email:       edward@plainviewplugins.com
Author URI:         https://plainviewplugins.com
Description:        Cryptocurrency payment gateway for WooCommerce and Easy Digital Downloads.
Plugin Name:        MyCryptoCheckout
Plugin URI:         https://mycryptocheckout.com
Text Domain:        mycryptocheckout
Version:            2.144
WC tested up to:    10.1.0
*/

namespace mycryptocheckout;

if (!defined('MYCC_LOCAL_MODE')) {
    define('MYCC_LOCAL_MODE', true); // cambia in false per tornare all'API remota
}

// ======================================================
// AUTOLOAD DEL PLUGIN
// ======================================================
require_once(__DIR__ . '/vendor/autoload.php');

#[\AllowDynamicProperties]
class MyCryptoCheckout extends \plainview\sdk_mcc\wordpress\base
{
    public $plugin_version = '2.144';

    use \plainview\sdk_mcc\wordpress\traits\debug;
    use admin_trait;
    use api_trait;
    use autosettlement_trait;
    use currencies_trait;
    use donations_trait;
    use wallets_trait;
    use menu_trait;
    use misc_methods_trait;
    use qr_code_trait;
    use payment_timer_trait;

    public function _construct()
    {
        parent::__construct();
    }
}

// ======================================================
// FUNZIONE HELPER GLOBALE
// ======================================================
if (!function_exists('MyCryptoCheckout')) {
    function MyCryptoCheckout()
    {
        static $instance = null;
        if ($instance === null) {
            $instance = new MyCryptoCheckout();
        }
        return $instance;
    }
}
