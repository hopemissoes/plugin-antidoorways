<?php
/**
 * Ativação do plugin
 *
 * @package Hapvida_Banco_Antidoorway
 */

class HBD_Activator {

    /**
     * Executado durante a ativação do plugin
     */
    public static function activate() {
        // Criar post type temporariamente para flush rewrite rules
        $cpt = new HBD_Custom_Post_Type();
        $cpt->register_post_type();
        $cpt->register_taxonomies();

        // Flush rewrite rules
        flush_rewrite_rules();

        // Configurações padrão
        add_option('hbd_score_minimo', 80);
        add_option('hbd_max_similaridade', 50);
        add_option('hbd_version', HBD_VERSION);
        add_option('hbd_activated_time', current_time('mysql'));
    }
}
