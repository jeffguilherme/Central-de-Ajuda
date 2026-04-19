<?php
/**
 * Widget de Artigos em Destaque
 */

if (!defined('ABSPATH')) {
    exit;
}

class CDAP_Featured_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'cdap_featured';
    }

    public function get_title() {
        return 'Artigos em Destaque';
    }

    public function get_icon() {
        return 'eicon-star';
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
            'title',
            array(
                'label' => 'Título',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Dúvidas Frequentes',
            )
        );

        $this->add_control(
            'count',
            array(
                'label' => 'Quantidade de artigos',
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 6,
            )
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $articles = get_posts(array(
            'post_type' => 'ajuda',
            'posts_per_page' => $settings['count'],
            'meta_key' => '_cdap_featured',
            'meta_value' => '1',
            'post_status' => 'publish',
        ));

        if (empty($articles)) {
            // Se não houver destaques, pegar os mais recentes
            $articles = get_posts(array(
                'post_type' => 'ajuda',
                'posts_per_page' => $settings['count'],
                'post_status' => 'publish',
            ));
        }
        ?>
        <div class="cdap-featured-section">
            <h2 class="cdap-section-title"><?php echo esc_html($settings['title']); ?></h2>
            <div class="cdap-featured-grid">
                <?php foreach ($articles as $article) : 
                    $categories = get_the_terms($article->ID, 'categoria_ajuda');
                    $category = $categories && !is_wp_error($categories) ? $categories[0]->name : 'Geral';
                ?>
                    <a href="<?php echo get_permalink($article->ID); ?>" class="cdap-featured-item">
                        <span class="cdap-featured-category"><?php echo esc_html($category); ?></span>
                        <h3 class="cdap-featured-title"><?php echo esc_html($article->post_title); ?></h3>
                        <p class="cdap-featured-excerpt"><?php echo wp_trim_words($article->post_content, 15); ?></p>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
    }
}