<?php
/**
 * Plugin Name: Central de Ajuda Pro
 * Plugin URI: https://seusite.com/central-de-ajuda-pro
 * Description: Sistema completo de Central de Ajuda com busca AJAX, políticas de privacidade, cookies e analytics de utilidade.
 * Version: 1.1.0
 * Author: Seu Nome
 * Author URI: https://seusite.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: central-de-ajuda-pro
 * Domain Path: /languages
 */

// Prevenir acesso direto
if (!defined('ABSPATH')) {
    exit;
}

// Definir constantes
define('CDAP_VERSION', '1.1.0');
define('CDAP_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('CDAP_PLUGIN_URL', plugin_dir_url(__FILE__));
define('CDAP_PLUGIN_BASENAME', plugin_basename(__FILE__));

/**
 * Classe principal do plugin
 */
class Central_De_Ajuda_Pro {

    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->load_dependencies();
        $this->set_hooks();
    }

    private function load_dependencies() {
        require_once CDAP_PLUGIN_DIR . 'includes/class-cdap-activator.php';
        require_once CDAP_PLUGIN_DIR . 'includes/class-cdap-deactivator.php';
        require_once CDAP_PLUGIN_DIR . 'includes/class-cdap-post-types.php';
        require_once CDAP_PLUGIN_DIR . 'includes/class-cdap-ajax.php';
        require_once CDAP_PLUGIN_DIR . 'includes/class-cdap-cookies.php';
        require_once CDAP_PLUGIN_DIR . 'includes/class-cdap-analytics.php';
        require_once CDAP_PLUGIN_DIR . 'includes/class-cdap-elementor.php';
        require_once CDAP_PLUGIN_DIR . 'includes/class-cdap-legal-pages.php';
        require_once CDAP_PLUGIN_DIR . 'admin/class-cdap-admin.php';
        require_once CDAP_PLUGIN_DIR . 'public/class-cdap-public.php';
    }

    private function set_hooks() {
        register_activation_hook(__FILE__, array('CDAP_Activator', 'activate'));
        register_deactivation_hook(__FILE__, array('CDAP_Deactivator', 'deactivate'));

        add_action('plugins_loaded', array($this, 'init'));
    }

    public function init() {
        // Inicializar classes
        new CDAP_Post_Types();
        new CDAP_AJAX();
        new CDAP_Cookies();
        new CDAP_Analytics();
        new CDAP_Elementor();
        new CDAP_Legal_Pages();
        
        if (is_admin()) {
            new CDAP_Admin();
        } else {
            new CDAP_Public();
        }

        // Carregar traduções
        load_plugin_textdomain('central-de-ajuda-pro', false, dirname(CDAP_PLUGIN_BASENAME) . '/languages/');
    }
}

// Iniciar plugin
Central_De_Ajuda_Pro::get_instance();