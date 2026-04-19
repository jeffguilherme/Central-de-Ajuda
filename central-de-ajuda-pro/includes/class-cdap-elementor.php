<?php
/**
 * Widgets para Elementor
 */

if (!defined('ABSPATH')) {
    exit;
}

class CDAP_Elementor {

    public function __construct() {
        add_action('elementor/widgets/register', array($this, 'register_widgets'));
        add_action('elementor/elements/categories_registered', array($this, 'add_elementor_category'));
    }

    public function add_elementor_category($elements_manager) {
        $elements_manager->add_category(
            'central-de-ajuda',
            array(
                'title' => 'Central de Ajuda',
                'icon' => 'fa fa-question-circle',
            )
        );
    }

    public function register_widgets($widgets_manager) {
        require_once CDAP_PLUGIN_DIR . 'includes/elementor-widgets/class-cdap-search-widget.php';
        require_once CDAP_PLUGIN_DIR . 'includes/elementor-widgets/class-cdap-categories-widget.php';
        require_once CDAP_PLUGIN_DIR . 'includes/elementor-widgets/class-cdap-featured-widget.php';
        
        $widgets_manager->register(new CDAP_Search_Widget());
        $widgets_manager->register(new CDAP_Categories_Widget());
        $widgets_manager->register(new CDAP_Featured_Widget());
    }
}