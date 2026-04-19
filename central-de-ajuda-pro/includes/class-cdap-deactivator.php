<?php
/**
 * Desativação do plugin
 */

if (!defined('ABSPATH')) {
    exit;
}

class CDAP_Deactivator {

    public static function deactivate() {
        // Limpar rewrite rules
        flush_rewrite_rules();
        
        // Opcional: limpar transients
        global $wpdb;
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_cdap_%'");
    }
}