<?php
// includes/class-mycc-local-settings.php
class MyCC_Local_Settings {

    // Restituisce il limite impostato (default 999999)
    public static function get_limit() {
        return (int) get_option('mycc_local_limit', 999999);
    }

    // Aggiorna il limite
    public static function set_limit($value) {
        $value = (int) $value;
        if ($value < 1) $value = 1;
        update_option('mycc_local_limit', $value);
    }
}
