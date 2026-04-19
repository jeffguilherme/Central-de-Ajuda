<?php
/**
 * Painel Administrativo
 */

if (!defined('ABSPATH')) {
    exit;
}

class CDAP_Admin {

    public function __construct() {
        add_action('admin_enqueue_scripts', array($this, 'enqueue_assets'));
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
    }

    public function enqueue_assets($hook) {
        if (strpos($hook, 'cdap') === false && get_post_type() !== 'ajuda') {
            return;
        }

        wp_enqueue_style(
            'cdap-admin',
            CDAP_PLUGIN_URL . 'admin/css/admin.css',
            array(),
            CDAP_VERSION
        );

        wp_enqueue_script(
            'cdap-admin',
            CDAP_PLUGIN_URL . 'admin/js/admin.js',
            array('jquery'),
            CDAP_VERSION,
            true
        );
    }

    public function add_admin_menu() {
        add_submenu_page(
            'edit.php?post_type=ajuda',
            'Configurações',
            'Configurações',
            'manage_options',
            'cdap-settings',
            array($this, 'render_settings_page')
        );
    }

    public function register_settings() {
        register_setting('cdap_settings', 'cdap_primary_color');
        register_setting('cdap_settings', 'cdap_secondary_color');
        register_setting('cdap_settings', 'cdap_cookie_banner_text');
        register_setting('cdap_settings', 'cdap_cookie_banner_position');
        register_setting('cdap_settings', 'cdap_search_placeholder');
        register_setting('cdap_settings', 'cdap_show_related_articles');
        register_setting('cdap_settings', 'cdap_analytics_enabled');
    }

    public function render_settings_page() {
        ?>
        <div class="wrap">
            <h1>Configurações da Central de Ajuda</h1>
            
            <form method="post" action="options.php">
                <?php settings_fields('cdap_settings'); ?>
                <?php do_settings_sections('cdap_settings'); ?>
                
                <table class="form-table">
                    <tr>
                        <th scope="row">Cor Principal</th>
                        <td>
                            <input type="color" name="cdap_primary_color" value="<?php echo esc_attr(get_option('cdap_primary_color', '#3483fa')); ?>" class="cdap-color-picker">
                            <p class="description">Usada nos botões e links principais</p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">Cor Secundária</th>
                        <td>
                            <input type="color" name="cdap_secondary_color" value="<?php echo esc_attr(get_option('cdap_secondary_color', '#fff059')); ?>" class="cdap-color-picker">
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">Texto do Banner de Cookies</th>
                        <td>
                            <textarea name="cdap_cookie_banner_text" rows="3" class="large-text"><?php echo esc_textarea(get_option('cdap_cookie_banner_text', 'Usamos cookies para melhorar sua experiência...')); ?></textarea>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">Posição do Banner</th>
                        <td>
                            <select name="cdap_cookie_banner_position">
                                <option value="bottom" <?php selected(get_option('cdap_cookie_banner_position'), 'bottom'); ?>>Rodapé</option>
                                <option value="top" <?php selected(get_option('cdap_cookie_banner_position'), 'top'); ?>>Topo</option>
                            </select>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">Placeholder da Busca</th>
                        <td>
                            <input type="text" name="cdap_search_placeholder" value="<?php echo esc_attr(get_option('cdap_search_placeholder', 'Buscar na Central de Ajuda...')); ?>" class="regular-text">
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">Mostrar Artigos Relacionados</th>
                        <td>
                            <input type="checkbox" name="cdap_show_related_articles" value="1" <?php checked(get_option('cdap_show_related_articles'), 1); ?>>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">Habilitar Analytics</th>
                        <td>
                            <input type="checkbox" name="cdap_analytics_enabled" value="1" <?php checked(get_option('cdap_analytics_enabled'), 1); ?>>
                        </td>
                    </tr>
                </table>
                
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
}