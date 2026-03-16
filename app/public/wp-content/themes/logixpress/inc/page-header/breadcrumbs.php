<div class="reactheme-breadcrumbs">
    <div class="container">                
        <h1 class="page-title">
            <?php 
            if (is_home()) {
                echo esc_html('Blog','logixpress');
            } elseif (is_search() && !have_posts()) {
            	echo esc_html('Nothing Found', 'logixpress');
            } else {
                the_title();
            }
            ?>
        </h1>       
    </div>
</div>
