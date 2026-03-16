<?php 
/**
 * Added all post types conditionally
 */
class RT_Elements_Post_Type {
    public function __construct() {
        $this->load_post_type();
    }

    public function load_post_type() {  
        require plugin_dir_path( __FILE__ ). '/tracking/tracking.php';
    } 
}
new RT_Elements_Post_Type();
