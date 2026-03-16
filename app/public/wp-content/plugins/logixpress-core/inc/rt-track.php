<?php 
  /* Template Name: Tracking Result Template Page */
  get_header(); 
    // tracking action url from function.php
    $tracking_action_url = get_tracking_page_action_url();
?>
<?php 
 // Check if the form is submitted
 if (isset($_POST['track_post_id']) && !empty($_POST['track_post_id'])) {
    // Retrieve the Tracking ID from the form
    $track_post_id = isset($_POST['track_post_id']) ? sanitize_text_field($_POST['track_post_id']) : '';
    $tracking_data = ''; 
?>
    <div class="rt_tracking_wrapper">
        <div class="container">
            <div id="content">
                <?php
                    if ($track_post_id) {
                        ?>
                        <div class="row justify-content-center">
                            <div class="col-lg-8">
                                <?php
                                    $args = array(
                                        'post_type'      => 'eel-tracking',
                                        'posts_per_page' => 1,
                                        'title'          => $track_post_id,
                                    );
                                    $post_query = new WP_Query($args);

                                    // Loop through the posts to check if the provided ID exists
                                    if ($post_query->have_posts()) {
                                        while ($post_query->have_posts()) : $post_query->the_post();
                                                ?>
                                                <div class="text-center">
                                                    <h3 class="track-id-title"><?php echo esc_html('Progress for order ID #'.$track_post_id,'theme-core')?></h3>
                                                </div>
                                                <?php
                                                $entries = get_post_meta(get_the_ID(), '_rt_tracking_repeater', true);
                                                
                                                if (is_array($entries) && !empty($entries)) {
                                                    foreach ($entries as $entry) {
                                                        // Checkbox field
                                                        $is_checked = isset($entry['checked']) && $entry['checked'] == '1' ? true : false;
                                                        $iconActive = $is_checked ? 'active' : '';
                                                        // Title field
                                                        $title = isset($entry['rt_track_title']) && !empty($entry['rt_track_title']) ? $entry['rt_track_title'] : '';
                                                        // Subtitle field
                                                        $subTitle = isset($entry['rt_track_subtitle']) && !empty($entry['rt_track_subtitle']) ? $entry['rt_track_subtitle'] : '';
                                                        // Date field
                                                        $date = isset($entry['rt_track_date']) && !empty($entry['rt_track_date']) ? $entry['rt_track_date'] : 'TBA';
                                                        if ($date != 'TBA') {
                                                            $date_obj = DateTime::createFromFormat('Y-m-d', $date);
                                                            if ($date_obj) {
                                                                $date = $date_obj->format('d M Y');
                                                            }
                                                        }
                                                        ?>
                                                        <div class="rt_tracking_item d-flex justify-content-between <?php echo esc_attr($iconActive); ?>">
                                                            <div class="track-text-area pl-40 w-80">
                                                                <div class="track-icon"> ✔ </div>
                                                                <h5 class="track-title"><?php echo esc_html($title); ?></h5>
                                                                <span class="track-subtitle"><?php echo esc_html($subTitle); ?></span>
                                                            </div>
                                                            <div class="track-date"><?php echo esc_html($date); ?></div>
                                                        </div>
                                                        <?php
                                                    }
                                                }
                                        endwhile;
                                    }
                                    else {
                                        $tracking_data = 'Invalid Tracking ID.';
                                    }
                                    wp_reset_query();
                                ?>
                            </div>
                        </div>
                    <?php
                    } 
                    else {
                        $tracking_data = 'Please enter a valid Tracking ID.';
                    }
                ?>
                 <!-- HTML for tracking error results -->
                <h5 class="text-danger text-center">
                    <?php 
                        if (isset($tracking_data)) {
                            echo esc_html($tracking_data,'theme-core');
                        }
                    ?>
                </h5>
            </div>
        </div>
    </div>
<?php
}
get_footer();
?>
</div>