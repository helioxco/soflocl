<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>  
    <header class="entry-header">
        <?php the_title(
            sprintf(
                '<h3 class="entry-title"><a href="%s" rel="bookmark">',
                esc_url( get_permalink() )
            ),
            '</a></h3>'
        ); ?>
    </header>
    <!-- .entry-header -->
    
    <div class="entry-summary">
        <p>
            <?php echo esc_html( wp_trim_words( get_the_excerpt(), 30, '...' ) ); ?>
        </p>
    </div>
    <!-- .entry-summary -->
</article>
