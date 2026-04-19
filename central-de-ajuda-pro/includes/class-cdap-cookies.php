<?php
/**
 * Gerenciamento de Cookies e Banner de Consentimento
 */

if (!defined('ABSPATH')) {
    exit;
}

class CDAP_Cookies {

    public function __construct() {
        add_action('wp_footer', array($this, 'render_cookie_banner'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_shortcode('cdap_cookie_settings', array($this, 'cookie_settings_shortcode'));
    }

    /**
     * Renderizar banner de cookies
     */
    public function render_cookie_banner() {
        // Verificar se já deu consentimento
        if (isset($_COOKIE['cdap_cookie_consent'])) {
            return;
        }

        $banner_text = get_option('cdap_cookie_banner_text', 'Usamos cookies para melhorar sua experiência. Consulte mais informações na nossa Central de privacidade.');
        $privacy_url = get_permalink(get_page_by_path('privacidade'));
        ?>
        <div id="cdap-cookie-banner" class="cdap-cookie-banner cdap-cookie-banner--<?php echo esc_attr(get_option('cdap_cookie_banner_position', 'bottom')); ?>">
            <div class="cdap-cookie-banner__content">
                <p class="cdap-cookie-banner__text">
                    <?php echo esc_html($banner_text); ?>
                    <a href="<?php echo esc_url($privacy_url); ?>" class="cdap-cookie-banner__link">Central de privacidade</a>
                </p>
                <div class="cdap-cookie-banner__actions">
                    <button class="cdap-cookie-banner__btn cdap-cookie-banner__btn--settings" onclick="cdapOpenCookieSettings()">
                        Configurar
                    </button>
                    <button class="cdap-cookie-banner__btn cdap-cookie-banner__btn--accept" onclick="cdapAcceptAllCookies()">
                        Aceitar todos
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal de configurações -->
        <div id="cdap-cookie-modal" class="cdap-cookie-modal">
            <div class="cdap-cookie-modal__overlay" onclick="cdapCloseCookieSettings()"></div>
            <div class="cdap-cookie-modal__content">
                <button class="cdap-cookie-modal__close" onclick="cdapCloseCookieSettings()">&times;</button>
                
                <h2 class="cdap-cookie-modal__title">Configurar cookies</h2>
                <p class="cdap-cookie-modal__subtitle">Você pode escolher quais cookies deseja aceitar. Os cookies necessários não podem ser desativados.</p>

                <div class="cdap-cookie-modal__options">
                    <!-- Necessários -->
                    <div class="cdap-cookie-option">
                        <div class="cdap-cookie-option__header">
                            <h3>Necessários</h3>
                            <label class="cdap-toggle">
                                <input type="checkbox" checked disabled>
                                <span class="cdap-toggle__slider"></span>
                            </label>
                        </div>
                        <p>Essenciais para o funcionamento do site. Não podem ser desativados.</p>
                    </div>

                    <!-- Analytics -->
                    <div class="cdap-cookie-option">
                        <div class="cdap-cookie-option__header">
                            <h3>Análise e desempenho</h3>
                            <label class="cdap-toggle">
                                <input type="checkbox" id="cdap-cookie-analytics">
                                <span class="cdap-toggle__slider"></span>
                            </label>
                        </div>
                        <p>Ajudam a entender como os visitantes interagem com o site.</p>
                    </div>

                    <!-- Marketing -->
                    <div class="cdap-cookie-option">
                        <div class="cdap-cookie-option__header">
                            <h3>Publicidade personalizada</h3>
                            <label class="cdap-toggle">
                                <input type="checkbox" id="cdap-cookie-marketing">
                                <span class="cdap-toggle__slider"></span>
                            </label>
                        </div>
                        <p>Utilizados para oferecer anúncios relevantes.</p>
                    </div>

                    <!-- Preferências -->
                    <div class="cdap-cookie-option">
                        <div class="cdap-cookie-option__header">
                            <h3>Facilite sua experiência</h3>
                            <label class="cdap-toggle">
                                <input type="checkbox" id="cdap-cookie-preferences">
                                <span class="cdap-toggle__slider"></span>
                            </label>
                        </div>
                        <p>Lembram suas preferências e dados de login.</p>
                    </div>
                </div>

                <div class="cdap-cookie-modal__actions">
                    <button class="cdap-cookie-banner__btn cdap-cookie-banner__btn--settings" onclick="cdapSaveCookiePreferences()">
                        Salvar preferências
                    </button>
                    <button class="cdap-cookie-banner__btn cdap-cookie-banner__btn--accept" onclick="cdapAcceptAllCookies()">
                        Aceitar todos
                    </button>
                </div>
            </div>
        </div>
        <?php
    }

    /**
     * Shortcode para página de configurações de cookies
     */
    public function cookie_settings_shortcode() {
        ob_start();
        ?>
        <div class="cdap-privacy-settings">
            <h2>Gerenciar preferências de cookies</h2>
            <p>Você pode alterar suas preferências a qualquer momento.</p>
            
            <div class="cdap-cookie-modal__options" style="margin-top: 30px;">
                <div class="cdap-cookie-option">
                    <div class="cdap-cookie-option__header">
                        <h3>Cookies necessários</h3>
                        <span class="cdap-badge cdap-badge--active">Sempre ativo</span>
                    </div>
                    <p>Essenciais para o funcionamento básico do site.</p>
                </div>
                
                <div class="cdap-cookie-option">
                    <div class="cdap-cookie-option__header">
                        <h3>Análise e desempenho</h3>
                        <button class="cdap-btn-toggle" id="cdap-toggle-analytics" onclick="cdapToggleCookie('analytics')">
                            Ativar
                        </button>
                    </div>
                </div>
                
                <div class="cdap-cookie-option">
                    <div class="cdap-cookie-option__header">
                        <h3>Publicidade personalizada</h3>
                        <button class="cdap-btn-toggle" id="cdap-toggle-marketing" onclick="cdapToggleCookie('marketing')">
                            Ativar
                        </button>
                    </div>
                </div>
            </div>
            
            <button class="cdap-cookie-banner__btn cdap-cookie-banner__btn--accept" onclick="cdapSavePreferencesFromPage()" style="margin-top: 20px;">
                Salvar alterações
            </button>
        </div>
        <?php
        return ob_get_clean();
    }

    public function enqueue_scripts() {
        wp_localize_script('cdap-public', 'cdap_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('cdap_nonce'),
        ));
    }
}