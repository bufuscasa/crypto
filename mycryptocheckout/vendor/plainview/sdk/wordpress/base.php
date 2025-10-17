<?php
namespace {
    // ======================================================
    // HARDENING: disattiva tutte le chiamate remote in Local Mode
    // (in un blocco di namespace globale, così non rompe il namespace seguente)
    // ======================================================
    if (defined('MYCC_LOCAL_MODE') && MYCC_LOCAL_MODE) {
        if (!function_exists('curl_init')) {
            function curl_init() { return false; }
            function curl_exec($ch = null) { return false; }
            function curl_setopt($ch = null, $opt = null, $val = null) { return false; }
            function curl_close($ch = null) { return false; }
        }
    }
}

namespace plainview\sdk_mcc\wordpress {

    /**
     * Base WordPress SDK class.
     *
     * @since 20130424
     */
    class base
    {
        public $instance_id;
        public $plugin;

        public function __construct($plugin = null)
        {
            if ($plugin !== null) {
                $this->plugin = $plugin;
            }
        }

        public function get_option($option_name, $default = false)
        {
            return get_option($option_name, $default);
        }

        public function update_option($option_name, $value)
        {
            update_option($option_name, $value);
            return $this;
        }

        public function delete_option($option_name)
        {
            delete_option($option_name);
            return $this;
        }

        public function plugin_path($path = '')
        {
            return trailingslashit($this->plugin->paths('path')) . ltrim($path, '/');
        }

        public function plugin_url($path = '')
        {
            return trailingslashit($this->plugin->paths('url')) . ltrim($path, '/');
        }
    }

} // chiusura del namespace plainview\sdk_mcc\wordpress
