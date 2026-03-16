<?php
// Add Video Link Metabox
function case_prefix_add_video_link_metabox() {
    add_meta_box(
        'case_prefix_video_link',
        __( 'Video Link', 'entro' ),
        'case_prefix_video_link_metabox_callback',
        'rt-case-studies',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'case_prefix_add_video_link_metabox' );

// Metabox 
function case_prefix_video_link_metabox_callback( $post ) {
    // Nonce field for security
    wp_nonce_field( 'case_prefix_save_video_link', 'case_prefix_video_link_nonce' );

    $value = get_post_meta( $post->ID, '_case_prefix_video_link', true );

    echo '<label for="case_prefix_video_link_field">' . __( 'Enter YouTube or Vimeo Link:', 'entro' ) . '</label>';
    echo '<input type="text" id="case_prefix_video_link_field" name="case_prefix_video_link_field" value="' . esc_attr( $value ) . '" style="width:100%;" />';
}

function case_prefix_save_video_link( $post_id ) {
    // Nonce check
    if ( ! isset( $_POST['case_prefix_video_link_nonce'] ) ||
         ! wp_verify_nonce( $_POST['case_prefix_video_link_nonce'], 'case_prefix_save_video_link' ) ) {
        return;
    }

    // Auto-save check
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;

    // Permission check
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    // Save data
    if ( isset( $_POST['case_prefix_video_link_field'] ) ) {
        update_post_meta( $post_id, '_case_prefix_video_link', esc_url_raw( $_POST['case_prefix_video_link_field'] ) );
    }
}
add_action( 'save_post', 'case_prefix_save_video_link' );



// Add Description & Custom Link Metabox
function case_prefix_add_custom_metabox() {
    add_meta_box(
        'case_prefix_custom_metabox',
        __( 'Description & Custom Link', 'entro' ),
        'case_prefix_custom_metabox_callback',
        'rt-case-studies',  
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'case_prefix_add_custom_metabox' );

// Metabox Callback (Description + Custom Link)
function case_prefix_custom_metabox_callback( $post ) {
    wp_nonce_field( 'case_prefix_save_custom_fields', 'case_prefix_custom_nonce' );

    $description = get_post_meta( $post->ID, '_case_prefix_description', true );
    $description2 = get_post_meta( $post->ID, '_case_prefix_description_2', true );
    $custom_link = get_post_meta( $post->ID, '_case_prefix_custom_link', true );
    ?>
    <p>
        <label for="case_prefix_description_field"><?php _e( 'Description:', 'entro' ); ?></label><br />
        <textarea id="case_prefix_description_field" name="case_prefix_description_field" rows="5" style="width:100%;"><?php echo esc_textarea( $description ); ?></textarea>
    </p>
    <p>
        <label for="case_prefix_description_2_field"><?php _e( 'Full Description:', 'entro' ); ?></label><br />
        <textarea id="case_prefix_description_2_field" name="case_prefix_description_2_field" rows="10" style="width:100%;"><?php echo esc_textarea( $description2 ); ?></textarea>
    </p>
    <p>
        <label for="case_prefix_custom_link_field"><?php _e( 'Custom Link (URL):', 'entro' ); ?></label><br />
        <input type="url" id="case_prefix_custom_link_field" name="case_prefix_custom_link_field" value="<?php echo esc_url( $custom_link ); ?>" style="width:100%;" />
    </p>
    <?php
}

// Save Metabox Data
function case_prefix_save_custom_fields( $post_id ) {
    if ( ! isset( $_POST['case_prefix_custom_nonce'] ) ||
         ! wp_verify_nonce( $_POST['case_prefix_custom_nonce'], 'case_prefix_save_custom_fields' ) ) {
        return;
    }

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;

    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    if ( isset( $_POST['case_prefix_description_field'] ) ) {
        update_post_meta( $post_id, '_case_prefix_description', sanitize_textarea_field( $_POST['case_prefix_description_field'] ) );
    }
    if ( isset( $_POST['case_prefix_description_2_field'] ) ) {
        update_post_meta( $post_id, '_case_prefix_description_2', sanitize_textarea_field( $_POST['case_prefix_description_2_field'] ) );
    }
    if ( isset( $_POST['case_prefix_custom_link_field'] ) ) {
        update_post_meta( $post_id, '_case_prefix_custom_link', esc_url_raw( $_POST['case_prefix_custom_link_field'] ) );
    }
}
add_action( 'save_post', 'case_prefix_save_custom_fields' );



// Tracking Post Fields
add_action( 'add_meta_boxes', 'rt_add_tracking_metabox' );

function rt_add_tracking_metabox() {
	add_meta_box(
		'rt_tracking_metabox',
		__( 'Tracking Items Field', 'theme-core' ),
		'rt_render_tracking_metabox',
		'eel-tracking',
		'normal',
		'default'
	);
}
// Render Metabox
function rt_render_tracking_metabox( $post ) {
	wp_nonce_field( basename( __FILE__ ), 'rt_tracking_nonce' );

	// Get saved data
	$trackings = get_post_meta( $post->ID, '_rt_tracking_repeater', true );
	if ( ! is_array( $trackings ) ) {
		$trackings = [];
	}
	?>
	<div id="rt-tracking-wrapper">
    <?php foreach ( $trackings as $index => $item ) : 
    ?>
		<div class="rt-tracking-item <?php echo $index === 0 ? ' active' : ''; ?>">
				 <div class="rt-tracking-header">
					<strong><?php echo 'Item ' . ( $index + 1 ); ?></strong>
					<i class="rt-tracking-header-icon">▲</i>
				</div>
				<div class="rt-tracking-body"<?php echo $index === 0 ? '' : ' style="display:none;"'; ?>>
					<p>
						<label>
							<input type="checkbox" name="rt_tracking[<?php echo esc_attr( $index ); ?>][checked]" <?php checked( ! empty( $item['checked'] ), 1 ); ?> value="1" />
							<?php _e( 'Active Item', 'theme-core' ); ?>
						</label>
					</p>
					<p>
						<label><?php _e( 'Title', 'theme-core' ); ?></label><br>
						<input type="text" name="rt_tracking[<?php echo esc_attr( $index ); ?>][rt_track_title]" value="<?php echo esc_attr( $item['rt_track_title'] ?? '' ); ?>" />
					</p>
					<p>
						<label><?php _e( 'Subtitle', 'theme-core' ); ?></label><br>
						<input type="text" name="rt_tracking[<?php echo esc_attr( $index ); ?>][rt_track_subtitle]" value="<?php echo esc_attr( $item['rt_track_subtitle'] ?? '' ); ?>" />
					</p>
					<p>
						<label><?php _e( 'Date', 'theme-core' ); ?></label><br>
						<input type="date" name="rt_tracking[<?php echo esc_attr( $index ); ?>][rt_track_date]" value="<?php echo esc_attr( $item['rt_track_date'] ?? '' ); ?>" />
					</p>
					<button type="button" class="button rt-remove-item"><?php _e( 'Remove Item', 'theme-core' ); ?></button>
				</div>
			</div>
		<?php endforeach; ?>
	</div>

	<button type="button" class="button button-primary" id="rt-add-tracking">
		<?php _e( 'Add Tracking Item', 'theme-core' ); ?>
	</button>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const wrapper = document.getElementById('rt-tracking-wrapper');
    const addBtn = document.getElementById('rt-add-tracking');

    const updateLabels = () => {
        wrapper.querySelectorAll('.rt-tracking-item strong').forEach((el, i) => el.textContent = 'Item ' + (i + 1));
    };

    wrapper.addEventListener('click', e => {
        const header = e.target.closest('.rt-tracking-header');
        if (header) {
            const body = header.nextElementSibling;
            const icon = header.querySelector('.rt-tracking-header-icon');
            const isOpen = window.getComputedStyle(body).display === 'block';
            body.style.display = isOpen ? 'none' : 'block';
            if (icon) icon.textContent = isOpen ? '▼' : '▲';
        }

        if (e.target.classList.contains('rt-remove-item')) {
            e.target.closest('.rt-tracking-item').remove();
            updateLabels();
        }
    });

    addBtn.addEventListener('click', () => {
        const index = wrapper.children.length;
        wrapper.insertAdjacentHTML('beforeend', `
            <div class="rt-tracking-item">
                <div class="rt-tracking-header">
                    <strong>Item ${index + 1}</strong>
                    <i class="rt-tracking-header-icon">▲</i>
                </div>
                <div class="rt-tracking-body" style="display:block;">
                    <p><label><input type="checkbox" name="rt_tracking[${index}][checked]" value="1"> Active Item</label></p>
                    <p><label>Title</label><br><input type="text" name="rt_tracking[${index}][rt_track_title]" /></p>
                    <p><label>Subtitle</label><br><input type="text" name="rt_tracking[${index}][rt_track_subtitle]" /></p>
                    <p><label>Date</label><br><input type="date" name="rt_tracking[${index}][rt_track_date]" /></p>
                    <button type="button" class="button rt-remove-item">Remove Item</button>
                </div>
            </div>`);
        updateLabels();
    });
});
</script>
	
	<style>
.rt-tracking-item {
    border: 1px solid #ddd;
    border-radius: 6px;
    margin-bottom: 10px;
    background: #f9f9f9;
}
.rt-tracking-header {
    background: #eee;
    padding: 8px 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
}
.rt-tracking-header i {
    font-size: 16px;
    transition: transform 0.2s;
}
.rt-tracking-item.active .rt-tracking-header i {
    transform: rotate(180deg);
}
.rt-tracking-body {
    padding: 10px;
}
		.rt-tracking-item input[type="text"] { width: 100%; }
	</style>
	<?php
}

add_action( 'save_post', 'rt_save_tracking_metabox' );
function rt_save_tracking_metabox( $post_id ) {
	if ( ! isset( $_POST['rt_tracking_nonce'] ) || ! wp_verify_nonce( $_POST['rt_tracking_nonce'], basename( __FILE__ ) ) ) {
		return $post_id;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return $post_id;
	if ( ! current_user_can( 'edit_post', $post_id ) ) return $post_id;
	if ( isset( $_POST['rt_tracking'] ) && is_array( $_POST['rt_tracking'] ) ) {
		$data = array_values( array_filter( $_POST['rt_tracking'], function( $item ) {
			return ! empty( $item['rt_track_title'] ) || ! empty( $item['rt_track_subtitle'] ) || ! empty( $item['rt_track_date'] );
		} ) );
		update_post_meta( $post_id, '_rt_tracking_repeater', $data );
	} else {
		delete_post_meta( $post_id, '_rt_tracking_repeater' );
	}
}
