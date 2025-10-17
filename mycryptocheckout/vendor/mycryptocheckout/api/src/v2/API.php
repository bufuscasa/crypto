<?php
namespace mycryptocheckout\api\v2 {
    // ======================================================
    // HARDENING: in Local Mode forniamo stub e blocchiamo la logica remota
    // ======================================================
    if (defined('MYCC_LOCAL_MODE') && MYCC_LOCAL_MODE) {

        class Account {
            public $data;

            public function __construct($api = null) {
                $this->data = (object)[];
            }
            public function retrieve() { return true; }
            public function delete()   { /* no-op in local */ }
        }

        class Payments {
            public function __construct($api = null) {}
            public function send($post_id) { /* no-op in local */ }
            public function send_unsent_payments() { /* no-op in local */ }
        }

        class API
        {
            protected static $instance;
            protected $account;
            protected $payments;

            public function __construct()
            {
                $this->account  = new Account($this);
                $this->payments = new Payments($this);
            }

            /** @return Account */
            public function account() { return $this->account; }

            /** @return Payments */
            public function payments() { return $this->payments; }

            /** @return API */
            public static function instance()
            {
                if (!isset(static::$instance)) {
                    static::$instance = new static();
                }
                return static::$instance;
            }
        }

        // Blocca qui: in local mode usiamo gli stub di cui sopra
        return;
    }

    // ======================================================
    // Modalità remota (comportamento originale)
    // ======================================================
    class API
    {
        /**
         * @var API
         */
        protected static $instance;

        /**
         * @var Account
         */
        protected $account;

        /**
         * @var Payments
         */
        protected $payments;

        public function __construct()
        {
            $this->account  = new Account($this);
            $this->payments = new Payments($this);
        }

        /** @return Account */
        public function account() { return $this->account; }

        /** @return Payments */
        public function payments() { return $this->payments; }

        /** @return API */
        public static function instance()
        {
            if (!isset(static::$instance)) {
                static::$instance = new static();
            }
            return static::$instance;
        }
    }
}
