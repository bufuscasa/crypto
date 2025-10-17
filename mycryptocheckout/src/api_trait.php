<?php

namespace mycryptocheckout;

/**
 * Trait that provides communication with the MyCryptoCheckout API.
 * 
 * MODIFICATA per la modalità locale (LOCAL_MODE)
 * Tutte le chiamate esterne sono disattivate se MYCC_LOCAL_MODE è true.
 */

trait api_trait
{
    /**
     * Recupera i dati account dall’API remota
     * oppure finge il successo in Local Mode.
     */
    public function mycryptocheckout_retrieve_account()
    {
        // ======================================================
        // PATCH: disattiva completamente le chiamate esterne
        // ======================================================
        if (defined('MYCC_LOCAL_MODE') && MYCC_LOCAL_MODE) {
            $this->debug('Local Mode: skipping remote account retrieve.');
            return true; // simuliamo successo
        }
        // ======================================================

        $this->debug('Action mycryptocheckout_retrieve_account called!');
        $result = $this->api()->account()->retrieve();

        if ($result) {
            $account = $this->api()->account();
            if (isset($account->data->license_expired))
                if ($account->data->license_expired)
                    $this->expired_license()->add($account->data->license_expired);
        }

        return $result;
    }

    /**
     * Invia un pagamento al server remoto
     * oppure lo registra localmente in Local Mode.
     */
    public function mycryptocheckout_send_payment($post_id)
    {
        // ======================================================
        // PATCH: Local Mode = nessuna chiamata API remota
        // ======================================================
        if (defined('MYCC_LOCAL_MODE') && MYCC_LOCAL_MODE) {
            require_once plugin_dir_path(__FILE__) . '../includes/class-mycc-account-factory.php';
            $account = \MyCC_Account_Factory::get_account();

            // Recupera eventuale importo/metadati (se disponibili)
            $amount = 0.0;
            $metadata = ['post_id' => $post_id];

            // Se esiste un metodo interno per calcolare l’importo, puoi usarlo qui
            // $amount = $this->payments()->get_amount_for_post($post_id);

            $account->record_payment($amount, $metadata);
            $this->debug("Local Mode: payment for post {$post_id} recorded locally.");
            return; // blocca l’invio remoto
        }
        // ======================================================

        // Modalità remota originale
        $this->api()->payments()->send($post_id);
    }

    /**
     * Sincronizza i pagamenti pendenti
     */
    public function mycryptocheckout_send_unsent_payments()
    {
        // In local mode saltiamo l’invio
        if (defined('MYCC_LOCAL_MODE') && MYCC_LOCAL_MODE) {
            $this->debug('Local Mode: skipping unsent payment sync.');
            return;
        }

        $this->api()->payments()->send_unsent_payments();
    }
}
