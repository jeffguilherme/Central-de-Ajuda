<?php
/**
 * Template para artigos individuais de ajuda
 */

get_header(); ?>

<div class="cdap-article-header">
    <div class="cdap-article-meta">
        <?php 
        $categories = get_the_terms(get_the_ID(), 'categoria_ajuda');
        if ($categories && !is_wp_error($categories)) : ?>
            <a href="<?php echo get_term_link($categories[0]); ?>" class="cdap-article-category">
                <?php echo esc_html($categories[0]->name); ?>
            </a>
        <?php endif; ?>
        
        <h1 class="cdap-article-title"><?php the_title(); ?></h1>
        
        <div class="cdap-article-info">
            <span>Atualizado em <?php echo get_the_modified_date('d/m/Y'); ?></span>
        </div>
    </div>
</div>

<article class="cdap-article-content">
    <?php the_content(); ?>
    
    <?php echo do_shortcode('[cdap_feedback_buttons]'); ?>
</article>

<?php 
// Artigos relacionados
$related = get_post_meta(get_the_ID(), '_cdap_related_articles', true);
if ($related && get_option('cdap_show_related_articles', true)) : ?>
<div class="cdap-related-articles">
    <h3>Artigos relacionados</h3>
    <div class="cdap-related-list">
        <?php foreach ($related as $post_id) : 
            $post = get_post($post_id);
            if ($post) : ?>
            <a href="<?php echo get_permalink($post->ID); ?>" class="cdap-related-item">
                <span class="dashicons dashicons-media-document"></span>
                <span><?php echo esc_html($post->post_title); ?></span>
            </a>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<?php get_footer(); ?>