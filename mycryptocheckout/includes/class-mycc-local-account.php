<?php
// includes/class-mycc-local-account.php

class MyCC_LocalAccount {
    private $option_prefix = 'mycc_payments_';

    // Ritorna quanti pagamenti rimangono nel mese corrente
    public function get_payments_left() {
        $key  = $this->get_month_key();
        $used = (int) get_option($key, 0);
        // Legge il limite configurato da admin (fallback 999999)
        $local_limit = (int) get_option('mycc_local_limit', 999999);
        if ($local_limit < 1) {
            $local_limit = 1;
        }
        return max(0, $local_limit - $used);
    }

    // Disponibilità a ricevere pagamento
    public function is_available_for_payment() {
        return $this->get_payments_left() > 0;
    }

    // Registra un pagamento locale (dopo conferma)
    public function record_payment($amount = 0.0, $metadata = []) {
        $key  = $this->get_month_key();
        $used = (int) get_option($key, 0);
        update_option($key, $used + 1);

        // Log dettagliato
        $this->append_log([
            'time'   => time(),
            'amount' => $amount,
            'meta'   => $metadata
        ]);
    }

    // Decrementa manualmente (es. annullo)
    public function decrement_payment($n = 1) {
        $key  = $this->get_month_key();
        $used = (int) get_option($key, 0);
        $new  = max(0, $used - (int)$n);
        update_option($key, $new);
    }

    // Reset mensile (usato da WP-Cron)
    public function reset_monthly_counters() {
        $key = $this->get_month_key();
        delete_option($key);
        delete_option($key . '_log');
    }

    // Logger semplice in option
    private function append_log($entry) {
        $key = $this->get_month_key() . '_log';
        $log = get_option($key, []);
        if (!is_array($log)) {
            $log = [];
        }
        $log[] = $entry;
        // Mantieni max 1000 voci
        update_option($key, array_slice($log, -1000));
    }

    // Chiave option per mese corrente (es. mycc_payments_2025_10)
    private function get_month_key() {
        return $this->option_prefix . date('Y_m');
    }
}
