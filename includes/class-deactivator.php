<?php
/**
 * Desativação do plugin
 *
 * @package Hapvida_Banco_Antidoorway
 */

class HBD_Deactivator {

    /**
     * Executado durante a desativação do plugin
     */
    public static function deactivate() {
        // Flush rewrite rules
        flush_rewrite_rules();

        // Limpar cache
        wp_cache_flush();
    }
}
