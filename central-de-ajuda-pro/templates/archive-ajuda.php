<?php
/**
 * Template para listagem de artigos
 */

get_header(); ?>

<div class="cdap-hero-section" style="margin-bottom: 0; border-radius: 0;">
    <h1>Central de Ajuda</h1>
    <div class="cdap-search-container cdap-search-container--large">
        <div class="cdap-search-box">
            <input type="text" 
                   id="cdap-search-input" 
                   class="cdap-search-input" 
                   placeholder="Buscar em todos os artigos..."
                   autocomplete="off">
            <button class="cdap-search-btn">
                <span class="dashicons dashicons-search"></span>
            </button>
        </div>
        <div id="cdap-search-results" class="cdap-search-results"></div>
    </div>
</div>

<div style="max-width: 1200px; margin: 40px auto; padding: 0 20px;">
    <?php if (is_tax('categoria_ajuda')) : 
        $term = get_queried_object();
        ?>
        <h2 style="margin-bottom: 30px;"><?php echo esc_html($term->name); ?></h2>
        <?php if ($term->description) : ?>
            <p style="margin-bottom: 30px; color: #666;"><?php echo esc_html($term->description); ?></p>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (have_posts()) : ?>
        <div class="cdap-articles-list" style="display: grid; gap: 20px;">
            <?php while (have_posts()) : the_post(); ?>
                <a href="<?php the_permalink(); ?>" style="display: block; background: white; padding: 25px; border-radius: 8px; border: 1px solid #e6e6e6; text-decoration: none; color: inherit; transition: all 0.3s;">
                    <h3 style="margin: 0 0 10px 0; color: #333;"><?php the_title(); ?></h3>
                    <p style="margin: 0; color: #666; font-size: 0.95rem;"><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                </a>
            <?php endwhile; ?>
        </div>
        
        <div style="margin-top: 40px; text-align: center;">
            <?php 
            the_posts_pagination(array(
                'mid_size' => 2,
                'prev_text' => '← Anterior',
                'next_text' => 'Próximo →',
            )); 
            ?>
        </div>
    <?php else : ?>
        <p>Nenhum artigo encontrado.</p>
    <?php endif; ?>
</div>

<?php get_footer(); ?>