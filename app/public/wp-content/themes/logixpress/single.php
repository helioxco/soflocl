<?php
    get_header();
    $post_id      = get_the_id();
    $author_id    = get_post_field ('post_author', $post_id);
    $display_name = get_the_author_meta( 'display_name' , $author_id );    
    $blog_layout     = get_theme_mod('single_layout', 'full');

    if ( is_singular('elementor_library') ) {
        $blog_layout = 'full';
    }

    $layout = 'full-layout-right';
    $col = '8';

    if (
        $blog_layout === 'full' || !is_active_sidebar('sidebar-1') || (isset($_GET['layout']) && $_GET['layout'] === 'layout-full')
    ) {
        $layout = 'full-layout';
        $col = '12';
    } elseif ($blog_layout === '2left' || (isset($_GET['layout']) && $_GET['layout'] === 'layout-ls')) {
        $layout = 'full-layout-left';
    } elseif ($blog_layout === '2right' || (isset($_GET['layout']) && $_GET['layout'] === 'layout-rs')) {
        $layout = 'full-layout-right';
    }
    $not_kirki = !class_exists( '\Elementor\Plugin' ) ? '' : 'col-lg-' . esc_attr($col);
    ?>
    <div class="reactheme-blog-details pt-70 pb-70">
        <div class="row padding-<?php echo esc_attr($layout); ?>">
            <div class="contents-sticky col-md-12 <?php echo esc_attr($not_kirki); ?> <?php echo esc_attr($layout); ?>">
                <div class="news-details-inner">
                    <?php while ( have_posts() ) : the_post();?>             
                        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>> 
                            <?php
                                get_template_part( 'template-parts/post/content', get_post_format() );         
                            ?>
                            <div class="clear-fix"></div>      
                        </article> 
                        <?php if(get_theme_mod('single_blog_author_meta') == 'show'): ?>
                            <div class="author-block">
                                <div class="author-img"> <?php echo get_avatar(get_the_author_meta( 'ID' ), 200); ?> </div>
                                <div class="author-desc">
                                    <h3 class="author-title">
                                        <?php the_author();?>
                                    </h3>
                                    <p>
                                        <?php   
                                            echo wpautop( get_the_author_meta( 'description' ) );
                                        ?>
                                    </p>
                                    <!-- Author Socila Info  -->
                                    <?php
                                            if (is_single()) {
                                                $author_ID = get_the_author_meta('ID');
                                                $twitter_url = get_the_author_meta('twitter_url', $author_ID);
                                                $instagram_url = get_the_author_meta('instagram_url', $author_ID);
                                                $pinterest_url = get_the_author_meta('pinterest_url', $author_ID);
                                                $signature_image = get_the_author_meta('user_signature_image', $author_ID);
                                            }
                                        ?>
                                        <div class="rts-author-social-area">
                                            <ul>
                                                <?php
                                                if ($twitter_url || $instagram_url || $pinterest_url) {
                                                    if ($twitter_url) {
                                                        echo '<li><a href="' . esc_url($twitter_url) . '" target="_blank" class="t"><i class="fab fa-twitter"></i></a></li>';
                                                    }
                                                    if ($instagram_url) {
                                                        echo '<li><a href="' . esc_url($instagram_url) . '" target="_blank" class="in"><i class="fab fa-instagram"></i></a></li>';
                                                    }
                                                    if ($pinterest_url) {
                                                        echo '<li><a href="' . esc_url($pinterest_url) . '" target="_blank" class="p"><i class="fab fa-pinterest"></i></a></li>';
                                                    }
                                                }
                                                ?>
                                            </ul>
                                            <div class="author_signature">
                                                <?php 
                                                    if ($signature_image) {
                                                        echo esc_url($signature_image) ? '<img src="' . esc_url($signature_image) . '" alt="signature_image"></img>' : '';  
                                                    }          
                                                ?>
                                            </div>
                                        </div>
                                </div>
                            </div>
                        <!-- .author-block -->
                        <?php endif; ?>                           
                        <?php 
                        get_template_part( 'pagination' );   
                        if(get_theme_mod('single_blog_comment') == 'show'){
                            // If comments are open or we have at least one comment, load up the comment template.
                            if ( comments_open() || get_comments_number() ) :
                                add_filter('comment_form_default_fields', function ($fields) {
                                    unset($fields['url']); 
                                    unset($fields['cookies']);
                                    return $fields;
                                });
                                comments_template();
                            endif;
                        }
                    endwhile;?>
                </div>
            </div>
            <?php   
            $blog_layout =  get_theme_mod('single_layout','full');            
            if ( isset($blog_layout) && $blog_layout !== 'full' && class_exists( '\Elementor\Plugin' ) && !is_singular('elementor_library') ) {    
                get_sidebar('single');
            }            
            ?>    
        </div>
    </div>      
<?php
get_footer();