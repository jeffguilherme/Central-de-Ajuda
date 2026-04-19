<?php
/**
 * Ativação do plugin - SEM criação automática de páginas
 */

if (!defined('ABSPATH')) {
    exit;
}

class CDAP_Activator {

    public static function activate() {
        // Criar tabelas customizadas
        self::create_tables();
        
        // Registrar post types
        self::register_post_types();
        
        // Flush rewrite rules
        flush_rewrite_rules();
        
        // Definir opções padrão
        self::set_default_options();
    }

    private static function create_tables() {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();

        // Tabela de analytics (útil/não útil)
        $table_analytics = $wpdb->prefix . 'cdap_analytics';
        $sql_analytics = "CREATE TABLE IF NOT EXISTS $table_analytics (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            post_id bigint(20) NOT NULL,
            user_id bigint(20) DEFAULT NULL,
            user_ip varchar(100) DEFAULT NULL,
            vote_type varchar(10) NOT NULL COMMENT 'useful ou not_useful',
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY post_id (post_id),
            KEY user_ip (user_ip)
        ) $charset_collate;";

        // Tabela de consentimento de cookies
        $table_cookies = $wpdb->prefix . 'cdap_cookie_consent';
        $sql_cookies = "CREATE TABLE IF NOT EXISTS $table_cookies (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            user_id bigint(20) DEFAULT NULL,
            user_ip varchar(100) DEFAULT NULL,
            consent_data longtext NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY user_ip (user_ip)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql_analytics);
        dbDelta($sql_cookies);
    }

    private static function register_post_types() {
        // Será feito na classe CDAP_Post_Types
    }

    private static function set_default_options() {
        $default_options = array(
            'cdap_primary_color' => '#3483fa',
            'cdap_secondary_color' => '#fff059',
            'cdap_cookie_banner_text' => 'Usamos cookies para melhorar sua experiência. Consulte mais informações na nossa Central de privacidade.',
            'cdap_cookie_banner_position' => 'bottom',
            'cdap_search_placeholder' => 'Buscar na Central de Ajuda...',
            'cdap_show_related_articles' => true,
            'cdap_analytics_enabled' => true,
        );

        foreach ($default_options as $key => $value) {
            if (get_option($key) === false) {
                add_option($key, $value);
            }
        }
    }
}