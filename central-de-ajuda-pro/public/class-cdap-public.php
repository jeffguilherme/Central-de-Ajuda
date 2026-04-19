<?php
/**
 * Frontend do plugin
 */

if (!defined('ABSPATH')) {
    exit;
}

class CDAP_Public {

    public function __construct() {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
        add_shortcode('cdap_help_center', array($this, 'help_center_shortcode'));
        add_shortcode('cdap_privacy_center', array($this, 'privacy_center_shortcode'));
        add_shortcode('cdap_feedback_buttons', array($this, 'feedback_buttons_shortcode'));
        add_filter('template_include', array($this, 'custom_templates'));
    }

    public function enqueue_assets() {
        // CSS
        wp_enqueue_style(
            'cdap-public',
            CDAP_PLUGIN_URL . 'public/css/public.css',
            array(),
            CDAP_VERSION
        );

        // JS
        wp_enqueue_script(
            'cdap-public',
            CDAP_PLUGIN_URL . 'public/js/public.js',
            array('jquery'),
            CDAP_VERSION,
            true
        );

        wp_localize_script('cdap-public', 'cdap_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('cdap_nonce'),
            'strings' => array(
                'useful' => 'Sim, foi útil',
                'not_useful' => 'Não, não foi útil',
                'thanks' => 'Obrigado pelo feedback!',
                'error' => 'Ocorreu um erro. Tente novamente.',
                'already_voted' => 'Você já avaliou este artigo.',
            ),
        ));
    }

    /**
     * Shortcode da Central de Ajuda completa
     */
    public function help_center_shortcode($atts) {
        ob_start();
        
        $atts = shortcode_atts(array(
            'search' => 'yes',
            'categories' => 'yes',
            'featured' => 'yes',
        ), $atts);
        ?>
        <div class="cdap-help-center">
            <?php if ($atts['search'] === 'yes') : ?>
                <div class="cdap-hero-section">
                    <h1>Como podemos te ajudar?</h1>
                    <div class="cdap-search-container cdap-search-container--large">
                        <div class="cdap-search-box">
                            <input type="text" 
                                   id="cdap-search-input" 
                                   class="cdap-search-input" 
                                   placeholder="Buscar na Central de Ajuda..."
                                   autocomplete="off">
                            <button class="cdap-search-btn">
                                <span class="dashicons dashicons-search"></span>
                            </button>
                        </div>
                        <div id="cdap-search-suggestions" class="cdap-search-suggestions"></div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($atts['categories'] === 'yes') : 
                $categories = get_terms(array(
                    'taxonomy' => 'categoria_ajuda',
                    'hide_empty' => false,
                ));
                if ($categories && !is_wp_error($categories)) : ?>
                <div class="cdap-categories-section">
                    <h2>Categorias</h2>
                    <div class="cdap-categories-grid cdap-categories-grid--4-cols">
                        <?php foreach ($categories as $category) : 
                            $icon = get_term_meta($category->term_id, 'cdap_category_icon', true);
                            $icon = $icon ? $icon : 'dashicons-category';
                        ?>
                            <a href="<?php echo get_term_link($category); ?>" class="cdap-category-card">
                                <div class="cdap-category-icon">
                                    <span class="dashicons <?php echo esc_attr($icon); ?>"></span>
                                </div>
                                <h3><?php echo esc_html($category->name); ?></h3>
                                <p><?php echo intval($category->count); ?> artigos</p>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            <?php endif; ?>

            <?php if ($atts['featured'] === 'yes') : 
                $faqs = get_posts(array(
                    'post_type' => 'faq',
                    'posts_per_page' => 5,
                    'post_status' => 'publish',
                ));
                if ($faqs) : ?>
                <div class="cdap-faq-section">
                    <h2>Dúvidas Frequentes</h2>
                    <div class="cdap-faq-list">
                        <?php foreach ($faqs as $faq) : ?>
                            <div class="cdap-faq-item">
                                <button class="cdap-faq-question" onclick="cdapToggleFaq(this)">
                                    <?php echo esc_html($faq->post_title); ?>
                                    <span class="cdap-faq-icon dashicons dashicons-arrow-down-alt2"></span>
                                </button>
                                <div class="cdap-faq-answer">
                                    <?php echo apply_filters('the_content', $faq->post_content); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        <?php
        
        return ob_get_clean();
    }

    /**
     * Shortcode da Central de Privacidade
     */
    public function privacy_center_shortcode() {
        ob_start();
        
        $documents = get_posts(array(
            'post_type' => 'documentos_legais',
            'posts_per_page' => -1,
            'post_status' => 'publish',
            'tax_query' => array(
                array(
                    'taxonomy' => 'tipo_documento',
                    'field' => 'slug',
                    'terms' => 'privacidade',
                ),
            ),
        ));
        ?>
        <div class="cdap-privacy-center">
            <div class="cdap-privacy-hero">
                <h1>Centro de Privacidade</h1>
                <p>Saiba como usamos e protegemos seus dados pessoais para melhorar nossos serviços.</p>
            </div>

            <div class="cdap-privacy-grid">
                <div class="cdap-privacy-card">
                    <div class="cdap-privacy-icon">
                        <span class="dashicons dashicons-admin-users"></span>
                    </div>
                    <h3>Gerencie seus dados pessoais</h3>
                    <p>Você pode acessar, consultar, atualizar e corrigir seus dados pessoais.</p>
                    <a href="#dados" class="cdap-privacy-link">Saiba mais</a>
                </div>

                <div class="cdap-privacy-card">
                    <div class="cdap-privacy-icon">
                        <span class="dashicons dashicons-shield"></span>
                    </div>
                    <h3>Configure suas preferências</h3>
                    <p>Controle sua experiência ao configurar as permissões de privacidade.</p>
                    <a href="<?php echo get_permalink(get_page_by_path('privacidade')); ?>#cookies" class="cdap-privacy-link">Configurar</a>
                </div>

                <div class="cdap-privacy-card">
                    <div class="cdap-privacy-icon">
                        <span class="dashicons dashicons-lock"></span>
                    </div>
                    <h3>Como usamos os cookies</h3>
                    <p>Entenda para que servem os cookies e como eles melhoram sua experiência.</p>
                    <a href="#cookies" class="cdap-privacy-link">Ver detalhes</a>
                </div>
            </div>

            <div id="cookies" class="cdap-cookies-section">
                <h2>Como usamos os cookies</h2>
                <p>Os cookies nos permitem entender a forma como você navega pelas nossas páginas.</p>
                
                <div class="cdap-cookie-types">
                    <div class="cdap-cookie-type">
                        <span class="dashicons dashicons-chart-line"></span>
                        <h4>Publicidade personalizada</h4>
                        <p>Melhoramos nossas ofertas e te mostramos anúncios que podem te interessar.</p>
                    </div>
                    
                    <div class="cdap-cookie-type">
                        <span class="dashicons dashicons-admin-generic"></span>
                        <h4>Facilite sua experiência</h4>
                        <p>Lembramos seus dados para que você possa iniciar sessão mais facilmente.</p>
                    </div>
                    
                    <div class="cdap-cookie-type">
                        <span class="dashicons dashicons-shield-alt"></span>
                        <h4>Mais segurança</h4>
                        <p>Reforçam a segurança do site e protegem sua conta contra ataques.</p>
                    </div>
                </div>
            </div>

            <?php if ($documents) : ?>
            <div class="cdap-documents-section">
                <h2>Documentos de Privacidade</h2>
                <div class="cdap-documents-list">
                    <?php foreach ($documents as $doc) : ?>
                        <a href="<?php echo get_permalink($doc->ID); ?>" class="cdap-document-item">
                            <span class="dashicons dashicons-media-document"></span>
                            <span class="cdap-document-title"><?php echo esc_html($doc->post_title); ?></span>
                            <span class="dashicons dashicons-arrow-right-alt2"></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <?php
        
        return ob_get_clean();
    }

    /**
     * Shortcode dos botões de feedback
     */
    public function feedback_buttons_shortcode($atts) {
        global $post;
        
        if (!$post || !in_array($post->post_type, array('ajuda', 'faq', 'documentos_legais'))) {
            return '';
        }

        $stats = $this->get_article_stats($post->ID);
        
        ob_start();
        ?>
        <div class="cdap-feedback-section" data-post-id="<?php echo $post->ID; ?>">
            <p class="cdap-feedback-question">Essas informações foram úteis?</p>
            <div class="cdap-feedback-buttons">
                <button class="cdap-feedback-btn cdap-feedback-btn--yes" onclick="cdapVote('useful', <?php echo $post->ID; ?>)">
                    <span class="dashicons dashicons-thumbs-up"></span>
                    Sim
                </button>
                <button class="cdap-feedback-btn cdap-feedback-btn--no" onclick="cdapVote('not_useful', <?php echo $post->ID; ?>)">
                    <span class="dashicons dashicons-thumbs-down"></span>
                    Não
                </button>
            </div>
            <div class="cdap-feedback-stats" id="cdap-feedback-stats-<?php echo $post->ID; ?>" style="display: none;">
                <span class="cdap-feedback-message">Obrigado pelo feedback!</span>
                <div class="cdap-feedback-bar">
                    <div class="cdap-feedback-bar__fill" style="width: <?php echo esc_attr($stats['percentage']); ?>%"></div>
                </div>
                <span class="cdap-feedback-percentage"><?php echo intval($stats['percentage']); ?>% acharam útil</span>
            </div>
        </div>
        <?php
        
        return ob_get_clean();
    }

    /**
     * Templates customizados
     */
    public function custom_templates($template) {
        if (is_singular('ajuda')) {
            $custom_template = CDAP_PLUGIN_DIR . 'templates/single-ajuda.php';
            if (file_exists($custom_template)) {
                return $custom_template;
            }
        }
        
        if (is_post_type_archive('ajuda') || is_tax('categoria_ajuda')) {
            $custom_template = CDAP_PLUGIN_DIR . 'templates/archive-ajuda.php';
            if (file_exists($custom_template)) {
                return $custom_template;
            }
        }
        
        return $template;
    }

    /**
     * Pegar estatísticas do artigo
     */
    private function get_article_stats($post_id) {
        global $wpdb;
        $table = $wpdb->prefix . 'cdap_analytics';

        $useful = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE post_id = %d AND vote_type = 'useful'",
            $post_id
        ));

        $not_useful = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE post_id = %d AND vote_type = 'not_useful'",
            $post_id
        ));

        $total = $useful + $not_useful;

        return array(
            'useful' => intval($useful),
            'not_useful' => intval($not_useful),
            'total' => $total,
            'percentage' => $total > 0 ? round(($useful / $total) * 100) : 0
        );
    }
}