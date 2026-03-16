<nav class="menu-wrap-off nav-container nav menu-ofcn ">       
    <div class="inner-offcan">
        <div class="nav-link-container">  
            <a class="nav-menu-link close-button" id="close-button2">             
                 <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M10.5859 12L2.79297 4.20706L4.20718 2.79285L12.0001 10.5857L19.793 2.79285L21.2072 4.20706L13.4143 12L21.2072 19.7928L19.793 21.2071L12.0001 13.4142L4.20718 21.2071L2.79297 19.7928L10.5859 12Z"></path></svg>
            </a> 
        </div> 
        <div class="sidenav">
            <div id="mobile_menu" class="menu-area-addon-offcan">
                <nav class="nav navbar">
                    <?php
                        if ( has_nav_menu( 'menu-1' ) ):
                            ?>                                
                                <div class="widget widget_nav_menu mobile-menus">      
                                    <?php
                                        wp_nav_menu( array(
                                            'theme_location' => 'menu-1',
                                            'menu_id'        => 'primary-menu-single1',
                                        ) );
                                    ?>
                                </div>                                
                            <?php
                        endif;
                    ?>
                </nav>
            </div>                   
        </div>
    </div>
</nav>