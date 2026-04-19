<?php
/**
 * Analytics e relatórios de utilidade
 */

if (!defined('ABSPATH')) {
    exit;
}

class CDAP_Analytics {

    public function __construct() {
        add_action('add_meta_boxes', array($this, 'add_analytics_meta_box'));
        add_action('admin_menu', array($this, 'add_analytics_menu'));
    }

    /**
     * Meta box com estatísticas no post
     */
    public function add_analytics_meta_box() {
        add_meta_box(
            'cdap_analytics',
            'Estatísticas de Utilidade',
            array($this, 'render_analytics_meta_box'),
            'ajuda',
            'side',
            'high'
        );
    }

    public function render_analytics_meta_box($post) {
        $stats = $this->get_stats($post->ID);
        ?>
        <div class="cdap-stats-box">
            <div class="cdap-stat-item">
                <span class="cdap-stat-number cdap-stat-number--positive"><?php echo intval($stats['useful']); ?></span>
                <span class="cdap-stat-label">Útil</span>
            </div>
            <div class="cdap-stat-item">
                <span class="cdap-stat-number cdap-stat-number--negative"><?php echo intval($stats['not_useful']); ?></span>
                <span class="cdap-stat-label">Não útil</span>
            </div>
            <div class="cdap-stat-item cdap-stat-item--total">
                <span class="cdap-stat-number"><?php echo intval($stats['percentage']); ?>%</span>
                <span class="cdap-stat-label">Aprovação</span>
            </div>
        </div>
        <?php if ($stats['total'] > 0) : ?>
            <div class="cdap-progress-bar">
                <div class="cdap-progress-bar__fill" style="width: <?php echo esc_attr($stats['percentage']); ?>%"></div>
            </div>
            <p class="cdap-stats-total">Total de avaliações: <?php echo intval($stats['total']); ?></p>
        <?php else : ?>
            <p class="cdap-no-data">Nenhuma avaliação ainda</p>
        <?php endif; ?>
        <?php
    }

    /**
     * Menu de relatórios no admin
     */
    public function add_analytics_menu() {
        add_submenu_page(
            'edit.php?post_type=ajuda',
            'Relatórios de Eficácia',
            'Relatórios',
            'manage_options',
            'cdap-reports',
            array($this, 'render_reports_page')
        );
    }

    public function render_reports_page() {
        global $wpdb;
        
        // Estatísticas gerais
        $table = $wpdb->prefix . 'cdap_analytics';
        $total_votes = $wpdb->get_var("SELECT COUNT(*) FROM $table");
        $useful_votes = $wpdb->get_var("SELECT COUNT(*) FROM $table WHERE vote_type = 'useful'");
        $overall_percentage = $total_votes > 0 ? round(($useful_votes / $total_votes) * 100) : 0;

        // Artigos mais úteis
        $most_useful = $wpdb->get_results(
            "SELECT post_id, COUNT(*) as useful_count 
            FROM $table 
            WHERE vote_type = 'useful' 
            GROUP BY post_id 
            ORDER BY useful_count DESC 
            LIMIT 10"
        );

        // Artigos menos úteis
        $least_useful = $wpdb->get_results(
            "SELECT post_id, COUNT(*) as not_useful_count 
            FROM $table 
            WHERE vote_type = 'not_useful' 
            GROUP BY post_id 
            ORDER BY not_useful_count DESC 
            LIMIT 10"
        );

        // Artigos sem avaliação
        $articles_without_votes = $wpdb->get_results(
            "SELECT p.ID, p.post_title 
            FROM {$wpdb->posts} p 
            LEFT JOIN $table a ON p.ID = a.post_id 
            WHERE p.post_type = 'ajuda' 
            AND p.post_status = 'publish' 
            AND a.id IS NULL 
            LIMIT 20"
        );
        ?>
        <div class="wrap">
            <h1>Relatórios de Eficácia da Central de Ajuda</h1>
            
            <div class="cdap-dashboard-stats">
                <div class="cdap-stat-card">
                    <h3>Taxa de Aprovação Geral</h3>
                    <div class="cdap-big-number"><?php echo $overall_percentage; ?>%</div>
                    <p>Baseado em <?php echo intval($total_votes); ?> avaliações</p>
                </div>
                
                <div class="cdap-stat-card">
                    <h3>Avaliações Positivas</h3>
                    <div class="cdap-big-number cdap-big-number--positive"><?php echo intval($useful_votes); ?></div>
                </div>
                
                <div class="cdap-stat-card">
                    <h3>Avaliações Negativas</h3>
                    <div class="cdap-big-number cdap-big-number--negative"><?php echo intval($total_votes - $useful_votes); ?></div>
                </div>
            </div>

            <div class="cdap-reports-grid">
                <div class="cdap-report-section">
                    <h2>Artigos Mais Úteis</h2>
                    <?php if ($most_useful) : ?>
                        <table class="wp-list-table widefat fixed striped">
                            <thead>
                                <tr>
                                    <th>Artigo</th>
                                    <th>Votos Úteis</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($most_useful as $item) : 
                                    $post = get_post($item->post_id);
                                    if ($post) : ?>
                                    <tr>
                                        <td><a href="<?php echo get_edit_post_link($post->ID); ?>"><?php echo esc_html($post->post_title); ?></a></td>
                                        <td><?php echo intval($item->useful_count); ?></td>
                                    </tr>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else : ?>
                        <p>Nenhum dado disponível</p>
                    <?php endif; ?>
                </div>

                <div class="cdap-report-section">
                    <h2>Artigos que Precisam de Atenção</h2>
                    <?php if ($least_useful) : ?>
                        <table class="wp-list-table widefat fixed striped">
                            <thead>
                                <tr>
                                    <th>Artigo</th>
                                    <th>Votos Negativos</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($least_useful as $item) : 
                                    $post = get_post($item->post_id);
                                    if ($post) : ?>
                                    <tr>
                                        <td><a href="<?php echo get_edit_post_link($post->ID); ?>"><?php echo esc_html($post->post_title); ?></a></td>
                                        <td><?php echo intval($item->not_useful_count); ?></td>
                                    </tr>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else : ?>
                        <p>Nenhum dado disponível</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="cdap-report-section" style="margin-top: 30px;">
                <h2>Artigos Sem Avaliação</h2>
                <?php if ($articles_without_votes) : ?>
                    <table class="wp-list-table widefat fixed striped">
                        <thead>
                            <tr>
                                <th>Artigo</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($articles_without_votes as $article) : ?>
                                <tr>
                                    <td><?php echo esc_html($article->post_title); ?></td>
                                    <td><a href="<?php echo get_edit_post_link($article->ID); ?>" class="button">Editar</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else : ?>
                    <p>Todos os artigos possuem avaliações!</p>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }

    private function get_stats($post_id) {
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