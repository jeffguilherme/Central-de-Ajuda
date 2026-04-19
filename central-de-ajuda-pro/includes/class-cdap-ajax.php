<?php
/**
 * Handlers AJAX para busca e votação
 */

if (!defined('ABSPATH')) {
    exit;
}

class CDAP_AJAX {

    public function __construct() {
        add_action('wp_ajax_cdap_search', array($this, 'handle_search'));
        add_action('wp_ajax_nopriv_cdap_search', array($this, 'handle_search'));
        
        add_action('wp_ajax_cdap_vote', array($this, 'handle_vote'));
        add_action('wp_ajax_nopriv_cdap_vote', array($this, 'handle_vote'));
        
        add_action('wp_ajax_cdap_save_cookie_consent', array($this, 'save_cookie_consent'));
        add_action('wp_ajax_nopriv_cdap_save_cookie_consent', array($this, 'save_cookie_consent'));
        
        add_action('wp_ajax_cdap_get_suggestions', array($this, 'get_suggestions'));
        add_action('wp_ajax_nopriv_cdap_get_suggestions', array($this, 'get_suggestions'));
    }

    /**
     * Busca AJAX na Central de Ajuda
     */
    public function handle_search() {
        check_ajax_referer('cdap_nonce', 'nonce');
        
        $search_term = sanitize_text_field($_POST['search']);
        $category = isset($_POST['category']) ? sanitize_text_field($_POST['category']) : '';
        
        if (empty($search_term) && empty($category)) {
            wp_send_json_error('Termo de busca vazio');
        }

        $args = array(
            'post_type' => array('ajuda', 'faq'),
            'post_status' => 'publish',
            'posts_per_page' => 10,
            's' => $search_term,
        );

        if (!empty($category)) {
            $args['tax_query'] = array(
                array(
                    'taxonomy' => 'categoria_ajuda',
                    'field' => 'slug',
                    'terms' => $category,
                ),
            );
        }

        $query = new WP_Query($args);
        $results = array();

        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                
                $categories = get_the_terms(get_the_ID(), 'categoria_ajuda');
                $category_name = $categories && !is_wp_error($categories) ? $categories[0]->name : 'Geral';
                
                $results[] = array(
                    'id' => get_the_ID(),
                    'title' => get_the_title(),
                    'excerpt' => wp_trim_words(get_the_excerpt(), 20),
                    'url' => get_permalink(),
                    'category' => $category_name,
                    'type' => get_post_type() === 'faq' ? 'FAQ' : 'Artigo',
                );
            }
            wp_reset_postdata();
        }

        // Buscar também em documentos legais se termo tiver mais de 3 caracteres
        if (strlen($search_term) > 3) {
            $doc_args = array(
                'post_type' => 'documentos_legais',
                'post_status' => 'publish',
                'posts_per_page' => 5,
                's' => $search_term,
            );
            
            $doc_query = new WP_Query($doc_args);
            
            if ($doc_query->have_posts()) {
                while ($doc_query->have_posts()) {
                    $doc_query->the_post();
                    $results[] = array(
                        'id' => get_the_ID(),
                        'title' => get_the_title(),
                        'excerpt' => wp_trim_words(get_the_content(), 20),
                        'url' => get_permalink(),
                        'category' => 'Documentos Legais',
                        'type' => 'Documento',
                    );
                }
                wp_reset_postdata();
            }
        }

        wp_send_json_success($results);
    }

    /**
     * Votação útil/não útil
     */
    public function handle_vote() {
        check_ajax_referer('cdap_nonce', 'nonce');
        
        $post_id = intval($_POST['post_id']);
        $vote_type = sanitize_text_field($_POST['vote_type']); // 'useful' ou 'not_useful'
        $user_id = get_current_user_id();
        $user_ip = $this->get_client_ip();

        if (!$post_id || !in_array($vote_type, array('useful', 'not_useful'))) {
            wp_send_json_error('Dados inválidos');
        }

        global $wpdb;
        $table = $wpdb->prefix . 'cdap_analytics';

        // Verificar se já votou (por usuário logado ou IP)
        $existing = $wpdb->get_var($wpdb->prepare(
            "SELECT id FROM $table WHERE post_id = %d AND (user_id = %d OR user_ip = %s)",
            $post_id,
            $user_id ? $user_id : 0,
            $user_ip
        ));

        if ($existing) {
            wp_send_json_error('Você já avaliou este artigo');
        }

        // Inserir voto
        $wpdb->insert(
            $table,
            array(
                'post_id' => $post_id,
                'user_id' => $user_id ? $user_id : null,
                'user_ip' => $user_ip,
                'vote_type' => $vote_type,
            ),
            array('%d', '%d', '%s', '%s')
        );

        // Retornar estatísticas atualizadas
        $stats = $this->get_article_stats($post_id);
        
        wp_send_json_success(array(
            'message' => 'Obrigado pelo feedback!',
            'stats' => $stats
        ));
    }

    /**
     * Salvar consentimento de cookies
     */
    public function save_cookie_consent() {
        check_ajax_referer('cdap_nonce', 'nonce');
        
        $consent_data = array(
            'necessary' => true, // Sempre true
            'analytics' => isset($_POST['analytics']) ? true : false,
            'marketing' => isset($_POST['marketing']) ? true : false,
            'preferences' => isset($_POST['preferences']) ? true : false,
            'timestamp' => current_time('mysql'),
            'user_agent' => sanitize_text_field($_SERVER['HTTP_USER_AGENT']),
        );

        $user_id = get_current_user_id();
        $user_ip = $this->get_client_ip();

        global $wpdb;
        $table = $wpdb->prefix . 'cdap_cookie_consent';

        // Verificar se já existe consentimento
        $existing = $wpdb->get_var($wpdb->prepare(
            "SELECT id FROM $table WHERE (user_id = %d OR user_ip = %s) ORDER BY id DESC LIMIT 1",
            $user_id ? $user_id : 0,
            $user_ip
        ));

        if ($existing) {
            $wpdb->update(
                $table,
                array('consent_data' => json_encode($consent_data)),
                array('id' => $existing),
                array('%s'),
                array('%d')
            );
        } else {
            $wpdb->insert(
                $table,
                array(
                    'user_id' => $user_id ? $user_id : null,
                    'user_ip' => $user_ip,
                    'consent_data' => json_encode($consent_data),
                ),
                array('%d', '%s', '%s')
            );
        }

        // Setar cookie por 1 ano
        setcookie('cdap_cookie_consent', json_encode($consent_data), time() + 365 * DAY_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN);

        wp_send_json_success(array(
            'message' => 'Preferências salvas com sucesso!',
            'consent' => $consent_data
        ));
    }

    /**
     * Sugestões de busca (autocomplete)
     */
    public function get_suggestions() {
        check_ajax_referer('cdap_nonce', 'nonce');
        
        $term = sanitize_text_field($_POST['term']);
        
        if (strlen($term) < 2) {
            wp_send_json_success(array());
        }

        global $wpdb;
        
        // Buscar em títulos
        $results = $wpdb->get_results($wpdb->prepare(
            "SELECT ID, post_title, post_type FROM {$wpdb->posts} 
            WHERE post_type IN ('ajuda', 'faq') 
            AND post_status = 'publish' 
            AND post_title LIKE %s 
            LIMIT 5",
            '%' . $wpdb->esc_like($term) . '%'
        ));

        $suggestions = array();
        foreach ($results as $result) {
            $suggestions[] = array(
                'title' => $result->post_title,
                'url' => get_permalink($result->ID),
                'type' => $result->post_type === 'faq' ? 'FAQ' : 'Artigo'
            );
        }

        wp_send_json_success($suggestions);
    }

    /**
     * Estatísticas do artigo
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
            'total' => intval($total),
            'percentage' => $total > 0 ? round(($useful / $total) * 100) : 0
        );
    }

    /**
     * Pegar IP do cliente
     */
    private function get_client_ip() {
        $ip_keys = array('HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR');
        foreach ($ip_keys as $key) {
            if (!empty($_SERVER[$key])) {
                $ip = $_SERVER[$key];
                if (strpos($ip, ',') !== false) {
                    $ips = explode(',', $ip);
                    $ip = trim($ips[0]);
                }
                return sanitize_text_field($ip);
            }
        }
        return '0.0.0.0';
    }
}