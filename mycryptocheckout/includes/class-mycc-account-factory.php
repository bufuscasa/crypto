<?php
// includes/class-mycc-account-factory.php

class MyCC_Account_Factory {
    public static function get_account() {
        if (defined('MYCC_LOCAL_MODE') && MYCC_LOCAL_MODE) {
            // carica classe locale
            if (!class_exists('MyCC_LocalAccount')) {
                require_once plugin_dir_path(__FILE__) . 'class-mycc-local-account.php';
            }
            return new MyCC_LocalAccount();
        } else {
            // carica classe remota esistente
            if (!class_exists('MyCC_RemoteAccount')) {
                // adatta il path al file Account originale del plugin
                require_once plugin_dir_path(__FILE__) . '../vendor/mycryptocheckout/api/src/v2/Account.php';
                class_alias('Account', 'MyCC_RemoteAccount'); 
            }
            return new MyCC_RemoteAccount();
        }
    }
}
