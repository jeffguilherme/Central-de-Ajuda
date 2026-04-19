<?php
/**
 * Custom Post Types e Taxonomias
 */

if (!defined('ABSPATH')) {
    exit;
}

class CDAP_Post_Types {

    public function __construct() {
        add_action('init', array($this, 'register_post_types'));
        add_action('init', array($this, 'register_taxonomies'));
        add_action('add_meta_boxes', array($this, 'add_meta_boxes'));
        add_action('save_post', array($this, 'save_meta_boxes'));
        
        // Adicionar campo ao formulário de categoria
        add_action('categoria_ajuda_add_form_fields', array($this, 'add_category_icon_field'));
        add_action('categoria_ajuda_edit_form_fields', array($this, 'edit_category_icon_field'));
        add_action('created_categoria_ajuda', array($this, 'save_category_icon'));
        add_action('edited_categoria_ajuda', array($this, 'save_category_icon'));
    }

    public function register_post_types() {
        // Post Type: Artigos de Ajuda
        $labels = array(
            'name'                  => 'Artigos de Ajuda',
            'singular_name'         => 'Artigo de Ajuda',
            'menu_name'             => 'Central de Ajuda',
            'add_new'               => 'Adicionar Novo',
            'add_new_item'          => 'Adicionar Novo Artigo',
            'edit_item'             => 'Editar Artigo',
            'new_item'              => 'Novo Artigo',
            'view_item'             => 'Ver Artigo',
            'search_items'          => 'Buscar Artigos',
            'not_found'             => 'Nenhum artigo encontrado',
            'not_found_in_trash'    => 'Nenhum artigo encontrado na lixeira',
        );

        $args = array(
            'labels'                => $labels,
            'public'                => true,
            'publicly_queryable'    => true,
            'show_ui'               => true,
            'show_in_menu'          => true,
            'menu_position'         => 25,
            'menu_icon'             => 'dashicons-sos',
            'query_var'             => true,
            'rewrite'               => array('slug' => 'ajuda'),
            'capability_type'       => 'post',
            'has_archive'           => true,
            'hierarchical'          => false,
            'supports'              => array('title', 'editor', 'author', 'thumbnail', 'excerpt', 'comments', 'revisions'),
            'show_in_rest'          => true,
        );

        register_post_type('ajuda', $args);

        // Post Type: Documentos Legais (Políticas)
        $labels_policies = array(
            'name'                  => 'Documentos Legais',
            'singular_name'         => 'Documento Legal',
            'menu_name'             => 'Documentos Legais',
            'add_new'               => 'Adicionar Novo',
            'add_new_item'          => 'Adicionar Novo Documento',
            'edit_item'             => 'Editar Documento',
            'new_item'              => 'Novo Documento',
        );

        $args_policies = array(
            'labels'                => $labels_policies,
            'public'                => true,
            'publicly_queryable'    => true,
            'show_ui'               => true,
            'show_in_menu'          => 'edit.php?post_type=ajuda',
            'rewrite'               => array('slug' => 'documentos'),
            'capability_type'       => 'post',
            'has_archive'           => false,
            'hierarchical'          => false,
            'supports'              => array('title', 'editor', 'revisions'),
            'show_in_rest'          => true,
        );

        register_post_type('documentos_legais', $args_policies);

        // Post Type: FAQs (Dúvidas Frequentes)
        $labels_faq = array(
            'name'                  => 'FAQs',
            'singular_name'         => 'FAQ',
            'menu_name'             => 'Dúvidas Frequentes',
            'add_new'               => 'Adicionar Nova',
            'add_new_item'          => 'Adicionar Nova Dúvida',
            'edit_item'             => 'Editar Dúvida',
        );

        $args_faq = array(
            'labels'                => $labels_faq,
            'public'                => true,
            'show_ui'               => true,
            'show_in_menu'          => 'edit.php?post_type=ajuda',
            'rewrite'               => array('slug' => 'faq'),
            'capability_type'       => 'post',
            'has_archive'           => false,
            'hierarchical'          => false,
            'supports'              => array('title', 'editor'),
            'show_in_rest'          => true,
        );

        register_post_type('faq', $args_faq);
    }

    public function register_taxonomies() {
        // Taxonomia: Categorias de Ajuda
        $labels = array(
            'name'                       => 'Categorias',
            'singular_name'              => 'Categoria',
            'search_items'               => 'Buscar Categorias',
            'all_items'                  => 'Todas as Categorias',
            'parent_item'                => 'Categoria Pai',
            'parent_item_colon'          => 'Categoria Pai:',
            'edit_item'                  => 'Editar Categoria',
            'update_item'                => 'Atualizar Categoria',
            'add_new_item'               => 'Adicionar Nova Categoria',
            'new_item_name'              => 'Nova Categoria',
            'menu_name'                  => 'Categorias',
        );

        $args = array(
            'hierarchical'          => true,
            'labels'                => $labels,
            'show_ui'               => true,
            'show_admin_column'     => true,
            'query_var'             => true,
            'rewrite'               => array('slug' => 'categoria-ajuda'),
            'show_in_rest'          => true,
        );

        register_taxonomy('categoria_ajuda', array('ajuda', 'faq'), $args);

        // Taxonomia: Tags de Ajuda
        $labels_tags = array(
            'name'                       => 'Tags',
            'singular_name'              => 'Tag',
            'search_items'               => 'Buscar Tags',
            'popular_items'              => 'Tags Populares',
            'all_items'                  => 'Todas as Tags',
            'edit_item'                  => 'Editar Tag',
            'update_item'                => 'Atualizar Tag',
            'add_new_item'               => 'Adicionar Nova Tag',
            'new_item_name'              => 'Nova Tag',
            'separate_items_with_commas' => 'Separe as tags com vírgulas',
            'add_or_remove_items'        => 'Adicionar ou remover tags',
            'choose_from_most_used'      => 'Escolher entre as mais usadas',
            'menu_name'                  => 'Tags',
        );

        $args_tags = array(
            'hierarchical'          => false,
            'labels'                => $labels_tags,
            'show_ui'               => true,
            'show_admin_column'     => true,
            'query_var'             => true,
            'rewrite'               => array('slug' => 'tag-ajuda'),
            'show_in_rest'          => true,
        );

        register_taxonomy('tag_ajuda', array('ajuda', 'faq'), $args_tags);

        // Taxonomia: Tipo de Documento Legal
        $labels_doc_type = array(
            'name'                       => 'Tipo de Documento',
            'singular_name'              => 'Tipo de Documento',
            'menu_name'                  => 'Tipos',
        );

        $args_doc_type = array(
            'hierarchical'          => true,
            'labels'                => $labels_doc_type,
            'show_ui'               => true,
            'show_admin_column'     => true,
            'query_var'             => true,
            'rewrite'               => array('slug' => 'tipo-documento'),
        );

        register_taxonomy('tipo_documento', array('documentos_legais'), $args_doc_type);
    }

    public function add_meta_boxes() {
        // Meta box para artigos relacionados
        add_meta_box(
            'cdap_related_articles',
            'Artigos Relacionados',
            array($this, 'render_related_meta_box'),
            'ajuda',
            'side',
            'default'
        );

        // Meta box para destaque na home
        add_meta_box(
            'cdap_featured',
            'Destaque',
            array($this, 'render_featured_meta_box'),
            'ajuda',
            'side',
            'default'
        );
    }

    public function render_related_meta_box($post) {
        wp_nonce_field('cdap_save_meta', 'cdap_meta_nonce');
        
        $related = get_post_meta($post->ID, '_cdap_related_articles', true);
        $related = $related ? $related : array();
        
        $articles = get_posts(array(
            'post_type' => 'ajuda',
            'posts_per_page' => -1,
            'exclude' => array($post->ID),
            'post_status' => 'publish'
        ));
        ?>
        <select name="cdap_related_articles[]" multiple style="width: 100%; height: 100px;">
            <?php foreach ($articles as $article) : ?>
                <option value="<?php echo $article->ID; ?>" <?php selected(in_array($article->ID, $related)); ?>>
                    <?php echo esc_html($article->post_title); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <p class="description">Segure Ctrl/Cmd para selecionar múltiplos</p>
        <?php
    }

    public function render_featured_meta_box($post) {
        $featured = get_post_meta($post->ID, '_cdap_featured', true);
        ?>
        <label>
            <input type="checkbox" name="cdap_featured" value="1" <?php checked($featured, 1); ?>>
            Destacar este artigo na página inicial da Central de Ajuda
        </label>
        <?php
    }

    public function save_meta_boxes($post_id) {
        if (!isset($_POST['cdap_meta_nonce']) || !wp_verify_nonce($_POST['cdap_meta_nonce'], 'cdap_save_meta')) {
            return;
        }

        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        // Salvar artigos relacionados
        if (isset($_POST['cdap_related_articles'])) {
            update_post_meta($post_id, '_cdap_related_articles', array_map('intval', $_POST['cdap_related_articles']));
        } else {
            delete_post_meta($post_id, '_cdap_related_articles');
        }

        // Salvar destaque
        $featured = isset($_POST['cdap_featured']) ? 1 : 0;
        update_post_meta($post_id, '_cdap_featured', $featured);
    }

    // Campos para categoria (ícone)
    public function add_category_icon_field($term) {
        ?>
        <div class="form-field">
            <label for="cdap_category_icon">Ícone da Categoria</label>
            <input type="text" name="cdap_category_icon" id="cdap_category_icon" value="" class="regular-text">
            <p class="description">Ex: dashicons-cart ou https://seusite.com/icone.svg</p>
        </div>
        <?php
    }

    public function edit_category_icon_field($term) {
        $icon = get_term_meta($term->term_id, 'cdap_category_icon', true);
        ?>
        <tr class="form-field">
            <th scope="row"><label for="cdap_category_icon">Ícone da Categoria</label></th>
            <td>
                <input type="text" name="cdap_category_icon" id="cdap_category_icon" value="<?php echo esc_attr($icon); ?>" class="regular-text">
                <p class="description">Ex: dashicons-cart ou https://seusite.com/icone.svg</p>
            </td>
        </tr>
        <?php
    }

    public function save_category_icon($term_id) {
        if (isset($_POST['cdap_category_icon'])) {
            update_term_meta($term_id, 'cdap_category_icon', sanitize_text_field($_POST['cdap_category_icon']));
        }
    }
}