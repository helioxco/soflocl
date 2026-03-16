<?php
get_header();  
?>

<div id="reactheme-blog" class="reactheme-blog search-page">
    <div class="row">
        <section id="primary" class="content-area col-lg-12 col-sm-12">
            <main id="main" class="site-main">
                <?php if ( !have_posts() ): ?>
                    <h2 class="page-title"><?php esc_html_e( 'Nothing Found', 'logixpress' ); ?></h2>
                <?php endif; ?>

                <?php if ( have_posts() ) :
                        /* Start the Loop */
                        while ( have_posts() ) : the_post();
                            /**
                             * Run the loop for the search to output the results.
                             * If you want to overload this in a child theme then include a file
                             * called content-search.php and that will be used instead.
                             */
                            get_template_part( 'template-parts/content', 'search' );
                        endwhile;?>         
                        <div class="pagination-area">
                            <?php the_posts_pagination();?>
                        </div>
                        <?php else :
                            get_template_part( 'template-parts/content', 'none' );
                    endif;?>
            </main><!-- #main -->
        </section><!-- #primary -->
        <div class="clearfix"></div>
    </div>
</div>
<?php
get_footer();