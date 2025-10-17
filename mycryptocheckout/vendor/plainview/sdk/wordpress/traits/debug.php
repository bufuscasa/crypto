<?php
namespace plainview\sdk_mcc\wordpress\traits;

/**
 * Trait debug
 * Gestisce i log di debug. In Local Mode non logga nulla.
 */
trait debug
{
    /**
     * Aggiunge un messaggio di debug.
     *
     * @param string $message
     * @param mixed  $object
     */
    public function debug( $message = '', $object = null )
    {
        // Silenzia il logging se in Local Mode
        if ( defined('MYCC_LOCAL_MODE') && MYCC_LOCAL_MODE ) {
            return;
        }

        if ( ! method_exists( $this, 'debugging' ) ) {
            return;
        }

        if ( ! $this->debugging() ) {
            return;
        }

        if ( is_object( $message ) || is_array( $message ) ) {
            $message = print_r( $message, true );
        }

        if ( $object !== null ) {
            if ( is_object( $object ) || is_array( $object ) ) {
                $object = print_r( $object, true );
            }
            $message .= "\n" . $object;
        }

        error_log( sprintf( '[%s] %s', date( 'Y-m-d H:i:s' ), $message ) );
    }
}
