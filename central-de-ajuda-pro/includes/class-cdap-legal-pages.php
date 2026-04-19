<?php
/**
 * Gerenciador de Páginas Legais
 * NÃO cria páginas automaticamente - usuário deve criar manualmente
 */

if (!defined('ABSPATH')) {
    exit;
}

class CDAP_Legal_Pages {

    public function __construct() {
        add_action('init', array($this, 'register_shortcodes'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
        add_filter('template_include', array($this, 'load_templates'));
        
        // Adicionar templates ao dropdown de páginas
        add_filter('theme_page_templates', array($this, 'add_page_templates'));
    }

    /**
     * Registrar shortcodes para uso manual
     */
    public function register_shortcodes() {
        add_shortcode('cdap_cookie_policy', array($this, 'cookie_policy_shortcode'));
        add_shortcode('cdap_privacy_policy', array($this, 'privacy_policy_shortcode'));
        add_shortcode('cdap_legal_info', array($this, 'legal_info_shortcode'));
        add_shortcode('cdap_disclaimer', array($this, 'disclaimer_shortcode'));
        add_shortcode('cdap_legal_menu', array($this, 'legal_menu_shortcode'));
    }

    /**
     * Enqueue assets apenas nas páginas legais
     */
    public function enqueue_assets() {
        if (!is_page_template('templates/page-cookies.php') && 
            !is_page_template('templates/page-privacy.php') &&
            !is_page_template('templates/page-legal.php') &&
            !is_page_template('templates/page-disclaimer.php') &&
            !is_page()) {
            return;
        }

        // Verificar se estamos em uma página que usa nossos shortcodes/templates
        $post = get_post();
        if (!$post) return;

        $has_shortcode = has_shortcode($post->post_content, 'cdap_cookie_policy') ||
                        has_shortcode($post->post_content, 'cdap_privacy_policy') ||
                        has_shortcode($post->post_content, 'cdap_legal_info') ||
                        has_shortcode($post->post_content, 'cdap_disclaimer');

        $has_template = in_array(get_page_template_slug(), array(
            'templates/page-cookies.php',
            'templates/page-privacy.php',
            'templates/page-legal.php',
            'templates/page-disclaimer.php'
        ));

        if (!$has_shortcode && !$has_template) {
            return;
        }

        wp_enqueue_style(
            'cdap-legal-pages',
            CDAP_PLUGIN_URL . 'public/css/legal-pages.css',
            array('cdap-public'),
            CDAP_VERSION
        );
    }

    /**
     * Adicionar templates ao dropdown do WordPress
     */
    public function add_page_templates($templates) {
        $templates['templates/page-cookies.php'] = 'Política de Cookies (Central de Ajuda)';
        $templates['templates/page-privacy.php'] = 'Declaração de Privacidade (Central de Ajuda)';
        $templates['templates/page-legal.php'] = 'Informações Legais (Central de Ajuda)';
        $templates['templates/page-disclaimer.php'] = 'Isenção de Responsabilidade (Central de Ajuda)';
        
        return $templates;
    }

    /**
     * Carregar templates customizados
     */
    public function load_templates($template) {
        if (is_singular('page')) {
            $page_template = get_page_template_slug();
            
            $legal_templates = array(
                'templates/page-cookies.php',
                'templates/page-privacy.php',
                'templates/page-legal.php',
                'templates/page-disclaimer.php'
            );

            if (in_array($page_template, $legal_templates)) {
                $new_template = CDAP_PLUGIN_DIR . $page_template;
                if (file_exists($new_template)) {
                    return $new_template;
                }
            }
        }

        return $template;
    }

    /**
     * Shortcode: Política de Cookies
     */
    public function cookie_policy_shortcode() {
        ob_start();
        include CDAP_PLUGIN_DIR . 'templates/page-cookies.php';
        return ob_get_clean();
    }

    /**
     * Shortcode: Declaração de Privacidade
     */
    public function privacy_policy_shortcode() {
        ob_start();
        include CDAP_PLUGIN_DIR . 'templates/page-privacy.php';
        return ob_get_clean();
    }

    /**
     * Shortcode: Informações Legais
     */
    public function legal_info_shortcode() {
        ob_start();
        include CDAP_PLUGIN_DIR . 'templates/page-legal.php';
        return ob_get_clean();
    }

    /**
     * Shortcode: Isenção de Responsabilidade
     */
    public function disclaimer_shortcode() {
        ob_start();
        include CDAP_PLUGIN_DIR . 'templates/page-disclaimer.php';
        return ob_get_clean();
    }

    /**
     * Shortcode: Menu de navegação legal
     */
    public function legal_menu_shortcode($atts) {
        $atts = shortcode_atts(array(
            'style' => 'horizontal',
            'show_icons' => 'yes'
        ), $atts);

        ob_start();
        include CDAP_PLUGIN_DIR . 'templates/legal-navigation.php';
        return ob_get_clean();
    }
}