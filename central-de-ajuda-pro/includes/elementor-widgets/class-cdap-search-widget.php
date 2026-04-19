<?php
/**
 * Widget de Busca para Elementor
 */

if (!defined('ABSPATH')) {
    exit;
}

class CDAP_Search_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'cdap_search';
    }

    public function get_title() {
        return 'Busca Central de Ajuda';
    }

    public function get_icon() {
        return 'eicon-search';
    }

    public function get_categories() {
        return array('central-de-ajuda');
    }

    protected function register_controls() {
        $this->start_controls_section(
            'content_section',
            array(
                'label' => 'Configurações',
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'placeholder',
            array(
                'label' => 'Placeholder',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Buscar na Central de Ajuda...',
            )
        );

        $this->add_control(
            'show_categories',
            array(
                'label' => 'Mostrar filtros de categoria',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
            )
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $placeholder = $settings['placeholder'];
        $show_categories = $settings['show_categories'] === 'yes';
        ?>
        <div class="cdap-search-container">
            <div class="cdap-search-box">
                <input type="text" 
                       id="cdap-search-input" 
                       class="cdap-search-input" 
                       placeholder="<?php echo esc_attr($placeholder); ?>"
                       autocomplete="off">
                <button class="cdap-search-btn" type="button">
                    <span class="dashicons dashicons-search"></span>
                </button>
            </div>
            
            <?php if ($show_categories) : 
                $categories = get_terms(array(
                    'taxonomy' => 'categoria_ajuda',
                    'hide_empty' => false,
                ));
                if ($categories && !is_wp_error($categories)) : ?>
                <div class="cdap-search-filters">
                    <button class="cdap-filter-btn active" data-category="">Todas</button>
                    <?php foreach ($categories as $cat) : ?>
                        <button class="cdap-filter-btn" data-category="<?php echo esc_attr($cat->slug); ?>">
                            <?php echo esc_html($cat->name); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            <?php endif; ?>

            <div id="cdap-search-results" class="cdap-search-results"></div>
            <div id="cdap-search-suggestions" class="cdap-search-suggestions"></div>
        </div>
        <?php
    }
}