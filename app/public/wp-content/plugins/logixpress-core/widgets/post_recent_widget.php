<?php
// Register the widget
function wpb_load_widget() {
    register_widget( 'rctheme_core_recent_widget' );
}
add_action( 'widgets_init', 'wpb_load_widget' );

class rctheme_core_recent_widget extends WP_Widget {

    public function __construct() {
        parent::__construct(
            'wpb_widget',
            __( 'RT Recent Post Widget', 'rctheme' ),
            array( 'description' => __( 'Recent post widget with different options', 'rctheme' ) )
        );
    }

    // Front-end display
    public function widget( $args, $instance ) {
        if ( ! isset( $args['widget_id'] ) ) {
            $args['widget_id'] = $this->id;
        }

        $title               = apply_filters( 'widget_title', $instance['title'] ?? __( 'Recent Posts', 'rctheme' ), $instance, $this->id_base );
        $number              = ! empty( $instance['number'] ) ? absint( $instance['number'] ) : 5;
        $show_date           = ! empty( $instance['show_date'] );
        $show_featured_image = ! empty( $instance['show_featured_image'] );
        $orderby             = in_array( $instance['orderby'] ?? '', array( 'date', 'title', 'rand' ) ) ? $instance['orderby'] : 'date';
        $order               = in_array( $instance['order'] ?? '', array( 'ASC', 'DESC' ) ) ? $instance['order'] : 'DESC';

        $query = new WP_Query( apply_filters( 'widget_posts_args', array(
            'posts_per_page'      => $number,
            'no_found_rows'       => true,
            'post_status'         => 'publish',
            'ignore_sticky_posts' => true,
            'orderby'             => $orderby,
            'order'               => $order
        ) ) );

        if ( $query->have_posts() ) :
            echo '<div class="theme-core-recent-post-widget">';
            if ( $title ) {
                echo wp_kses_post( $args['before_title'] . $title . $args['after_title'] );
            }
            echo '<div class="recent-post-widget clearfix">';
            while ( $query->have_posts() ) : $query->the_post();
                ?>
                <div class="post-item<?php echo $show_featured_image ? ' show-featured clearfix' : ''; ?>">
                    <?php if ( $show_featured_image && has_post_thumbnail() ) : ?>
                        <div class="post-img">
                            <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('entro-blog-sideabr'); ?></a>
                        </div>
                    <?php endif; ?>
                    <div class="post-desc">
                        <a href="<?php the_permalink(); ?>"><?php echo esc_html( wp_trim_words( get_the_title(), 7, '' ) ); ?></a>
                        <?php if ( $show_date ) : ?>
                            <span class="date-post">
                            <i class="unicon-calendar"></i> <?php echo esc_html( get_the_date() ); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php
            endwhile;
            echo '</div></div>';
            wp_reset_postdata();
        endif;
    }

    // Save widget options
    public function update( $new_instance, $old_instance ) {
        return array(
            'title'               => sanitize_text_field( $new_instance['title'] ),
            'number'              => (int) $new_instance['number'],
            'show_date'           => ! empty( $new_instance['show_date'] ),
            'show_featured_image' => ! empty( $new_instance['show_featured_image'] ),
            'orderby'             => in_array( $new_instance['orderby'], array( 'date', 'title', 'rand' ) ) ? $new_instance['orderby'] : 'date',
            'order'               => in_array( $new_instance['order'], array( 'ASC', 'DESC' ) ) ? $new_instance['order'] : 'DESC'
        );
    }

    // Backend form
    public function form( $instance ) {
        $title               = esc_attr( $instance['title'] ?? '' );
        $number              = absint( $instance['number'] ?? 5 );
        $show_date           = ! empty( $instance['show_date'] );
        $show_featured_image = ! empty( $instance['show_featured_image'] );
        $orderby             = $instance['orderby'] ?? 'date';
        $order               = $instance['order'] ?? 'DESC';
        ?>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'rctheme' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"
                   name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text"
                   value="<?php echo esc_attr( $title ); ?>"/>
        </p>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>"><?php esc_html_e( 'Number of posts to show:', 'rctheme' ); ?></label>
            <input class="tiny-text" id="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>"
                   name="<?php echo esc_attr( $this->get_field_name( 'number' ) ); ?>" type="number" step="1" min="1"
                   value="<?php echo esc_attr( $number ); ?>" size="3"/>
        </p>
        <p>
            <input class="checkbox" type="checkbox" <?php checked( $show_date ); ?>
                   id="<?php echo esc_attr( $this->get_field_id( 'show_date' ) ); ?>"
                   name="<?php echo esc_attr( $this->get_field_name( 'show_date' ) ); ?>"/>
            <label for="<?php echo esc_attr( $this->get_field_id( 'show_date' ) ); ?>"><?php esc_html_e( 'Display post date?', 'rctheme' ); ?></label>
        </p>
        <p>
            <input class="checkbox" type="checkbox" <?php checked( $show_featured_image ); ?>
                   id="<?php echo esc_attr( $this->get_field_id( 'show_featured_image' ) ); ?>"
                   name="<?php echo esc_attr( $this->get_field_name( 'show_featured_image' ) ); ?>"/>
            <label for="<?php echo esc_attr( $this->get_field_id( 'show_featured_image' ) ); ?>"><?php esc_html_e( 'Display featured image?', 'rctheme' ); ?></label>
        </p>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'orderby' ) ); ?>"><?php esc_html_e( 'Order By:', 'rctheme' ); ?></label>
            <select id="<?php echo esc_attr( $this->get_field_id( 'orderby' ) ); ?>"
                    name="<?php echo esc_attr( $this->get_field_name( 'orderby' ) ); ?>" class="widefat">
                <option value="date" <?php selected( $orderby, 'date' ); ?>><?php esc_html_e( 'Date', 'rctheme' ); ?></option>
                <option value="title" <?php selected( $orderby, 'title' ); ?>><?php esc_html_e( 'Title', 'rctheme' ); ?></option>
                <option value="rand" <?php selected( $orderby, 'rand' ); ?>><?php esc_html_e( 'Random', 'rctheme' ); ?></option>
            </select>
        </p>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'order' ) ); ?>"><?php esc_html_e( 'Order:', 'rctheme' ); ?></label>
            <select id="<?php echo esc_attr( $this->get_field_id( 'order' ) ); ?>"
                    name="<?php echo esc_attr( $this->get_field_name( 'order' ) ); ?>" class="widefat">
                <option value="DESC" <?php selected( $order, 'DESC' ); ?>><?php esc_html_e( 'Descending', 'rctheme' ); ?></option>
                <option value="ASC" <?php selected( $order, 'ASC' ); ?>><?php esc_html_e( 'Ascending', 'rctheme' ); ?></option>
            </select>
        </p>
        <?php
    }
}
