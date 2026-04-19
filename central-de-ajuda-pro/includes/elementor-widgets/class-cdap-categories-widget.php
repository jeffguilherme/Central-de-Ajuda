<?php
/**
 * Widget de Categorias para Elementor
 */

if (!defined('ABSPATH')) {
    exit;
}

class CDAP_Categories_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'cdap_categories';
    }

    public function get_title() {
        return 'Categorias de Ajuda';
    }

    public function get_icon() {
        return 'eicon-folder';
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
            'columns',
            array(
                'label' => 'Colunas',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '3',
                'options' => array(
                    '2' => '2 Colunas',
                    '3' => '3 Colunas',
                    '4' => '4 Colunas',
                ),
            )
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $columns = $settings['columns'];
        
        $categories = get_terms(array(
            'taxonomy' => 'categoria_ajuda',
            'hide_empty' => false,
        ));

        if (!$categories || is_wp_error($categories)) {
            return;
        }
        ?>
        <div class="cdap-categories-grid cdap-categories-grid--<?php echo esc_attr($columns); ?>-cols">
            <?php foreach ($categories as $category) : 
                $icon = get_term_meta($category->term_id, 'cdap_category_icon', true);
                $icon = $icon ? $icon : 'dashicons-category';
                $count = $category->count;
            ?>
                <a href="<?php echo get_term_link($category); ?>" class="cdap-category-card">
                    <div class="cdap-category-icon">
                        <?php if (strpos($icon, 'dashicons') !== false) : ?>
                            <span class="dashicons <?php echo esc_attr($icon); ?>"></span>
                        <?php else : ?>
                            <img src="<?php echo esc_url($icon); ?>" alt="">
                        <?php endif; ?>
                    </div>
                    <h3 class="cdap-category-title"><?php echo esc_html($category->name); ?></h3>
                    <p class="cdap-category-count"><?php echo intval($count); ?> artigo<?php echo $count !== 1 ? 's' : ''; ?></p>
                    <?php if ($category->description) : ?>
                        <p class="cdap-category-desc"><?php echo esc_html($category->description); ?></p>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>
        <?php
    }
}