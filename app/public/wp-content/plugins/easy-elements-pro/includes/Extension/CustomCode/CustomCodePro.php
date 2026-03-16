<?php
namespace EasyElements_Elementor\Pro\Extension\CustomCode;
use EasyElements_Elementor\Pro\TraitSingleton\Singleton;
/**
 * Easy Theme Builder - Custom Post Type Registration (Singleton)
 */

class CustomCodePro {

    use Singleton;

    const EASYEL_CODE_CPT    = 'easy_custom_code';
    const EASY_TAB_BASE      = 'edit.php?post_type=easy_custom_code';


    /**
     * Constructor is private to force singleton
     */
    private function __construct() {

        add_action( 'init', array( $this, 'easyel_custom_code_post_type' ) );
        add_action( 'admin_menu', array( $this,  'easyel_custom_code_menu' ), 20 ) ;
        
        add_action( 'admin_enqueue_scripts', [ $this, 'easy_custom_code_assets' ] );

        add_filter( 'manage_easy_custom_code_posts_columns', [ $this, "easy_custom_code_posts_columns" ] );
        add_filter( 'manage_edit-easy_custom_code_sortable_columns', [ $this, "easy_custom_code_sortable_columns"] );
        add_action( 'manage_easy_custom_code_posts_custom_column', [ $this, "easy_custom_code_posts_custom_column"], 10, 2 );

        add_action( 'add_meta_boxes', [ $this, "easy_custom_code_metabox" ] );
        add_action( 'save_post_easy_custom_code', [ $this, "easy_save_code_custom_meta" ] );

        add_filter( 'use_block_editor_for_post_type', function( $use_block_editor, $post_type ) {
            if ( 'easy_custom_code' === $post_type ) {
                return false; // 
            }
            return $use_block_editor;
        }, 10, 2 );

        // archive 
        add_action('wp_ajax_easyel_custom_code_get_archives', [ $this, "easyel_custom_code_get_archives_func" ] ); 
        add_action('wp_ajax_easyel_custom_code_get_singulars', [ $this, "easyel_custom_code_get_singulars_func" ] ); 

        add_action( 'wp', [ $this, 'easyel_inject_custom_code'] );

        add_action('wp_ajax_easyel_custom_code_get_child_sub_options',[ $this, 'easyel_get_child_sub_options'] );
        add_action('admin_head', [ $this, "easyel_custom_code_column_width"] );

    }

    public function easyel_custom_code_column_width() {
        $screen = get_current_screen();
        
        if ( $screen && $screen->post_type === 'easy_custom_code' ) {
            echo '<style>

                .type-easy_custom_code .page-title {

                    width: 10% !important;
                }
               
                .column-display_conditions {
                    width: 35% !important;
                }

                .column-easy_custom_code_priority {
                    width: 80px !important;
                }
                
                .column-easy_custom_code_location {
                    width: 120px !important;
                }

                .column-date {
                    width: 300px !important;
                }
            </style>';
        }
    }

    function easyel_get_child_sub_options() {

        check_ajax_referer( 'easyel_ajax_nonce', 'nonce' );

        $type   = isset($_POST['type']) ? sanitize_text_field( wp_unslash($_POST['type']) ) : '';
        $search = isset($_POST['search']) ? sanitize_text_field( wp_unslash($_POST['search']) ) : '';

        $builder_class = '\Easyel\EasyElements\Theme_Builder\Easyel_Theme_Builder_CPT';

        $items = [];

        $child_options = easyel_theme_builder_child_options();
        $no_child_sub  = $child_options['no_child_sub'] ?? [];

        // Early exit if no child needed
        if ( in_array( $type, $no_child_sub, true ) ) {
            wp_send_json( [ 'results' => [] ] );
        }

        /* ---------------------------------------
        * Dynamic *_by_author 
        * --------------------------------------- */
        if ( str_ends_with( $type, '_by_author' ) || $type === 'author' || $type === 'by_author' ) {

            $authors = get_users([
                'search'         => '*' . esc_attr( $search ) . '*',
                'search_columns' => [ 'display_name', 'user_login' ],
            ]);

            foreach ( $authors as $author ) {
                $items[] = [
                    'id'   => $author->ID,
                    'text' => $author->display_name,
                ];
            }

            wp_send_json( [ 'results' => $items ] );
        }

        /* -------------------------------------------------
        * Category based (post categories)
        * ------------------------------------------------- */
        if ( in_array( $type, ['category','child_of_category','any_child_of_category','in_category','in_category_children'], true ) ) {

            $terms = get_terms([
                'taxonomy'   => 'category',
                'hide_empty' => false,
                'search'     => $search,
            ]);

            if ( ! is_wp_error($terms) ) {

                foreach ( $terms as $term ) {

                    if ( class_exists( $builder_class ) ) {
                        $label = $builder_class::get_instance()
                            ->easyel_get_term_hierarchy_label( $term, 'category' );
                    } else {
                        $label = $term->name;
                    }


                    $items[] = [
                        'id'   => $term->term_id,
                        'text' =>  $label,
                    ];
                }
            }
        }

        /* -------------------------------------------------
        * Dynamic CPT taxonomies (archive rules)
        * ------------------------------------------------- */
        $archive_taxonomies = easyel_get_hierarchical_taxonomies_by_post_type();

        foreach ( $archive_taxonomies as $tax_slug => $data ) {

            if (
                $type === $tax_slug ||
                $type === 'child_of_' . $tax_slug ||
                $type === 'any_child_of_' . $tax_slug
            ) {

                $terms = get_terms([
                    'taxonomy'   => $tax_slug,
                    'hide_empty' => false,
                    'search'     => $search,
                ]);

                if ( ! is_wp_error($terms) ) {
                    foreach ( $terms as $term ) {

                        if ( class_exists( $builder_class ) ) {
                            $label = $builder_class::get_instance()
                                ->easyel_get_term_hierarchy_label( $term, $tax_slug );
                        } else {
                            $label = $term->name;
                        }

                        $items[] = [
                            'id'   => $term->term_id,
                            'text' =>  $label,
                        ];
                    }
                }

                wp_send_json( [ 'results' => $items ] );
            }
        }

        /* -------------------------------------------------
        * Pages
        * ------------------------------------------------- */
        if ( in_array( $type, ['page','child_of','any_child_of'], true ) ) {

            $pages = get_pages([
                'search' => $search,
            ]);

            foreach ( $pages as $page ) {
                $items[] = [
                    'id'   => $page->ID,
                    'text' => $page->post_title,
                ];
            }
        }

        /* ---------------------------------------
        * Dynamic post_type handler (ONE PLACE)
        * --------------------------------------- */
        if ( post_type_exists( $type ) ) {

            $posts = get_posts([
                'post_type'      => $type,
                'posts_per_page' => 20,
                's'              => $search,
            ]);

            foreach ( $posts as $post ) {
                $items[] = [
                    'id'   => $post->ID,
                    'text' => $post->post_title,
                ];
            }

            wp_send_json( [ 'results' => $items ] );
        }

        /* -------------------------------------------------
        * Products & Product taxonomies
        * ------------------------------------------------- */
        if ( in_array( $type, ['product','product_cat','product_tag','product_brand','in_post_tag','post_tag'], true ) ) {

            // Products
            $taxonomy = $type;
            if ( in_array( $type, ['in_post_tag','post_tag'], true ) ) {
                $taxonomy = 'post_tag';
            }

            if ( taxonomy_exists( $taxonomy ) ) {

                $terms = get_terms([
                    'taxonomy'   => $taxonomy,
                    'hide_empty' => false,
                    'search'     => $search,
                ]);

                if ( ! is_wp_error($terms) ) {
                    foreach ( $terms as $term ) {

                        if ( class_exists( $builder_class ) ) {
                            $label = $builder_class::get_instance()
                                ->easyel_get_term_hierarchy_label( $term, $taxonomy );
                        } else {
                            $label = $term->name;
                        }


                        $items[] = [
                            'id'   => $term->term_id,
                            'text' =>  $label,
                        ];
                    }
                }
            }
        }

        /* -------------------------------------------------
        * Dynamic CPT taxonomies (singular in_ rules)
        * ------------------------------------------------- */

        foreach ( $archive_taxonomies as $tax_slug => $data ) {

            if (
                $type === 'in_' . $tax_slug ||
                $type === 'in_' . $tax_slug . '_children'
            ) {

                if ( taxonomy_exists( $tax_slug ) ) {

                    $terms = get_terms([
                        'taxonomy'   => $tax_slug,
                        'hide_empty' => false,
                        'search'     => $search,
                    ]);

                    if ( ! is_wp_error( $terms ) ) {
                        foreach ( $terms as $term ) {

                            if ( class_exists( $builder_class ) ) {
                                $label = $builder_class::get_instance()
                                    ->easyel_get_term_hierarchy_label( $term, $tax_slug );
                            } else {
                                $label = $term->name;
                            }


                            $items[] = [
                                'id'   => $term->term_id,
                                'text' => $label,
                            ];
                        }
                    }
                }

                wp_send_json([
                    'results' => $items,
                ]);
            }
        }

        /* -------------------------------------------------
        * Final response for Select2
        * ------------------------------------------------- */
        wp_send_json([
            'results' => $items,
        ]);
    }

    /**
     * Inject custom JS code based on Easy Custom Code conditions
     */
    function easyel_inject_custom_code() {

        $templates = get_posts([
            'post_type'   => 'easy_custom_code',
            'post_status' => 'publish',
            'numberposts' => -1,
        ]);

        if ( empty($templates) ) return;

        foreach ($templates as $tmpl) {

            $conditions = get_post_meta($tmpl->ID, '_easyel_custom_conditions', true);
            $conditions = is_array($conditions) ? $conditions : [];

            $position    = get_post_meta($tmpl->ID, '_easyel_script_position', true) ?: 'header';
            $priority    = get_post_meta($tmpl->ID, '_easyel_script_priority', true) ?: 10;
            $custom_code = get_post_meta($tmpl->ID, '_easyel_custom_code', true) ?: '';

            if ( empty( $custom_code ) ) continue;

            // Check page match

            $instance = \EasyElements_Elementor\Pro\ThemeBuilder\ThemeBuilderPro::get_instance();

            $match_single  = $instance->check_conditions_pro( 'single', $conditions );
            $match_archive = $instance->check_conditions_pro( 'archive', $conditions );
            $entersite = $instance->check_conditions_pro( 'entire-site', $conditions );

            if ( $match_single || $match_archive ||  $entersite ) {

                // Determine hook
                switch ( $position ) {
                    case 'header':
                        add_action('wp_head', function() use ($custom_code) {
                            echo $custom_code;
                        }, $priority);
                        break;

                    case 'body_start':
                        add_action('wp_body_open', function() use ($custom_code) {
                            echo $custom_code;
                        }, $priority);
                        break;

                    case 'body_end':
                        add_action('wp_footer', function() use ($custom_code) {
                            echo $custom_code;
                        }, $priority);
                        break;
                }
            }
        }
    }

    public function easyel_custom_code_get_archives_func() {

       /**
         * --------------------------------------------------
         * Base archive structure
         * --------------------------------------------------
         */
        $archives = [
            'core'             => [],
            'posts_archive'    => [],
            'products_archive' => [],
            'dynamic'          => [], 
        ];

        /**
         * --------------------------------------------------
         * Core Archives
         * --------------------------------------------------
         */
        $archives['core'][] = [
            'value' => 'index',
            'label' => __('All Archives', 'easy-elements'),
            'pro'   => false,
            'group' => 'Core'
        ];

        $archives['core'][] = [
            'value' => 'author',
            'label' => __('Author Archive [Pro]', 'easy-elements'),
            'pro'   => true,
            'group' => 'Core'
        ];

        $archives['core'][] = [
            'value' => 'search',
            'label' => __('Search Results [Pro]', 'easy-elements'),
            'pro'   => true,
            'group' => 'Core'
        ];

        $archives['core'][] = [
            'value' => 'date',
            'label' => __('Date Archive [Pro]', 'easy-elements'),
            'pro'   => true,
            'group' => 'Core'
        ];

        /**
         * --------------------------------------------------
         * Default Posts Archive (Handled separately)
         * --------------------------------------------------
         */
        $archives['posts_archive'][] = [
            'value' => 'post_archive',
            'label' => __('Posts Archive [Pro]', 'easy-elements'),
            'pro'   => true,
            'group' => 'Posts'
        ];

        $archives['posts_archive'][] = [
            'value' => 'category',
            'label' => __('Categories [Pro]', 'easy-elements'),
            'pro'   => true,
            'group' => 'Posts'
        ];

        $archives['posts_archive'][] = [
            'value' => 'child_of_category',
            'label' => __('Direct Child Category of [Pro]', 'easy-elements'),
            'pro'   => true,
            'group' => 'Posts'
        ];

        $archives['posts_archive'][] = [
            'value' => 'any_child_of_category',
            'label' => __('Any Child Category of [Pro]', 'easy-elements'),
            'pro'   => true,
            'group' => 'Posts'
        ];

        // Post Tags (only if tags exist)
        $tags = get_terms([
            'taxonomy'   => 'post_tag',
            'hide_empty' => false
        ]);

        if ( ! empty( $tags ) && ! is_wp_error( $tags ) ) {
            $archives['posts_archive'][] = [
                'value' => 'post_tag',
                'label' => __('Tags [Pro]', 'easy-elements'),
                'pro'   => true,
                'group' => 'Posts'
            ];
        }

        /**
         * --------------------------------------------------
         * Dynamic Custom Post Types & Taxonomies
         * --------------------------------------------------
         */

        $post_types = easyel_get_valid_archive_post_types();

        unset( $post_types['attachment'], $post_types['post'], $post_types['product'] );

        foreach ( $post_types as $post_type => $pt ) {

            $group_label = sprintf( '%s Archive', $pt->label );

            if ( ! isset( $archives['dynamic'][ $group_label ] ) ) {
                $archives['dynamic'][ $group_label ] = [];
            }

            /**
             * Post Type Archive
             */
            if ( $pt->has_archive ) {
                $archives['dynamic'][ $group_label ][] = [
                    'value' => $post_type."_archive",
                    // translators: %s will be replaced with the post type label (e.g., 'Portfolio')
                    'label' => sprintf( '%s Archive [Pro]', $pt->label ),
                    'pro'   => true,
                ];
            }

            /**
             * Taxonomy Archives
             */
            $taxonomies = get_object_taxonomies( $post_type, 'objects' );
            $taxonomies = wp_filter_object_list(
                $taxonomies,
                [
                    'public'            => true,
                    'show_in_nav_menus' => true,
                ]
            );

            foreach ( $taxonomies as $tax ) {

                if ( $tax->name === 'post_format' ) {
                    continue;
                }

                // Normal taxonomy
                $archives['dynamic'][ $group_label ][] = [
                    'value' => $tax->name,
                    // translators: %s will be replaced with the taxonomy label (e.g., 'Category')
                    'label' => sprintf( '%s [Pro]', $tax->label ),
                    'pro'   => true,
                ];

                // Hierarchical taxonomy rules
                if ( is_taxonomy_hierarchical( $tax->name ) ) {

                    $archives['dynamic'][ $group_label ][] = [
                        'value' => 'child_of_' . $tax->name,
                        // translators: %s will be replaced with the taxonomy label (e.g., 'Category')
                        'label' => sprintf('Direct child %s  [Pro]',$tax->label),
                        'pro' => true,
                    ];

                    $archives['dynamic'][ $group_label ][] = [
                        'value' => 'any_child_of_' . $tax->name,
                        // translators: %s will be replaced with the taxonomy label (e.g., 'Category')
                        'label' => sprintf('Any child %s [Pro]',$tax->label),
                        'pro' => true,
                    ];
                }
            }
        }

        /**
         * --------------------------------------------------
         * WooCommerce Product Archives
         * --------------------------------------------------
         */
        if ( class_exists( 'WooCommerce' ) ) {

            $archives['products_archive'][] = [
                'value' => 'all_product_archive',
                'label' => __('All Product Archives [Pro]', 'easy-elements'),
                'pro'   => true,
                'group' => 'Products'
            ];

            $woo_taxonomies = [
                'shop_page',
                'product_search',
                'product_brand',
                'product_cat',
                'product_tag'
            ];

            foreach ( $woo_taxonomies as $tax ) {

                switch ( $tax ) {
                    case 'shop_page':
                        $label = __('Shop Page [Pro]', 'easy-elements');
                        break;

                    case 'product_search':
                        $label = __('Search Results [Pro]', 'easy-elements');
                        break;

                    default:
                        $taxonomy_obj = get_taxonomy( $tax );
                        $label = $taxonomy_obj
                            ? 'Product ' . $taxonomy_obj->labels->singular_name . ' [Pro]'
                            : '';
                }

                if ( $label ) {
                    $archives['products_archive'][] = [
                        'value' => $tax,
                        'label' => $label,
                        'pro'   => true,
                        'group' => 'Products'
                    ];
                }
            }
        }

        /**
         * --------------------------------------------------
         * Final Filter & Response
         * --------------------------------------------------
         */
        $archives = apply_filters( 'easyel_archives_data', $archives );

        wp_send_json_success( $archives );
    }

    public function easyel_custom_code_get_singulars_func() {

        $singulars = [];

        $singulars[] = [
            'value' => 'all',
            'label' => __('All Singular','easy-elements'),
            'pro'   => false,
            'group' => null
        ];

        $singulars[] = [
            'value' => 'front_page',
            'label' => __('Front Page [Pro]','easy-elements'),
            'pro'   => true,
            'group' => null
        ];

        $post_items = [
            ['value'=>'post','label'=>__('Posts [Pro]','easy-elements'),'pro'=>true],
            ['value'=>'in_category','label'=>__('In Category [Pro]','easy-elements'),'pro'=>true],
            ['value'=>'in_category_children','label'=>__('In child Categories [Pro]','easy-elements'),'pro'=>true],
            ['value'=>'in_post_tag','label'=>__('In Tag [Pro]','easy-elements'),'pro'=>true],
            ['value'=>'post_by_author','label'=>__('Posts By Author [Pro]','easy-elements'),'pro'=>true],
        ];

        foreach( $post_items as $item ){
            $item['group'] = 'Posts';
            $singulars[] = $item;
        }

        // --------------------
        // CUSTOM POST TYPES (DYNAMIC)
        // --------------------
        $singular_post_types = easyel_get_valid_archive_post_types();

        $excluded = ['post', 'page', 'attachment'];

        foreach ( $singular_post_types as $post_type => $obj ) {

            if ( in_array( $post_type, $excluded, true ) ) {
                continue;
            }

            $label = $obj->labels->singular_name;

            // Main singular
            $singulars[] = [
                'value' => $post_type,
                // translators: %s will be replaced with the placeholder text 'All Singular'
                'label' => sprintf( __( '%s [Pro]', 'easy-elements' ), $label ),
                'group' => $label,
                'pro'   => true,
            ];

            // ---------- TAXONOMY CONDITIONS ----------
            $taxonomies = get_object_taxonomies( $post_type, 'objects' );

            foreach ( $taxonomies as $tax_slug => $tax ) {

                if (
                    ! $tax->public ||
                    ! $tax->show_ui ||
                    ! $tax->query_var
                ) {
                    continue;
                }

                // In taxonomy
                $singulars[] = [
                    'value' => 'in_' . $tax_slug,
                    'label' => sprintf(
                        // translators: %s will be replaced with the singular name of the taxonomy (e.g., 'Category')
                        __( 'In %s [Pro]', 'easy-elements' ),
                        $tax->labels->singular_name
                    ),
                    'group' => $label,
                    'pro'   => true,
                ];

                // In taxonomy children (only if hierarchical)
                if ( $tax->hierarchical ) {
                    $singulars[] = [
                        'value' => 'in_' . $tax_slug . '_children',
                        'label' => sprintf(
                            // translators: %s will be replaced with the plural name of the taxonomy (e.g., 'Categories')
                            __( 'In child %s [Pro]', 'easy-elements' ),
                            $tax->labels->name
                        ),
                        'group' => $label,
                        'pro'   => true,
                    ];
                }
            }
        
            // By author
            $singulars[] = [
                'value' => $post_type . '_by_author',
                // translators: %s will be replaced with the singular label of the post type (e.g., 'Post')
                'label' => sprintf( __( '%s By Author [Pro]', 'easy-elements' ), $label ),
                'group' => $label,
                'pro'   => true,
            ];

        }

        $page_items = [
            ['value'=>'page','label'=>__('Pages [Pro]','easy-elements'),'pro'=>true],
            ['value'=>'page_by_author','label'=>__('Pages By Author [Pro]','easy-elements'),'pro'=>true],
        ];

        foreach( $page_items as $item ){
            $item['group'] = 'Page';
            $singulars[] = $item;
        }

        $others = [
            ['value'=>'child_of','label'=>__('Direct Child Of [Pro]','easy-elements'),'pro'=>true],
            ['value'=>'any_child_of','label'=>__('Any Child Of [Pro]','easy-elements'),'pro'=>true],
            ['value'=>'by_author','label'=>__('By Author [Pro]','easy-elements'),'pro'=>true],
            ['value'=>'not_found404','label'=>__('404 Page [Pro]','easy-elements'),'pro'=>true ],
        ];

        foreach( $others as $item ){
            $item['group'] = null;
            $singulars[] = $item;
        }

        /**
         * Filter: easyel_singulars_data
         * Allows modification of singulars array (e.g., to make Pro items free)
         *
         * @param array $singulars Array of singulars
         */
        $singulars = apply_filters( 'easyel_singulars_data', $singulars );

        wp_send_json_success( $singulars );
    }



    public function easy_custom_code_metabox() {
        add_meta_box(
            'easyel_custom_code_settings',
            __( 'Custom Code Settings', 'easy-elements-pro' ),
            array( $this, 'easyel_render_custom_code_metabox'),
            'easy_custom_code',
            'normal',
            'default'
        );
    }

    /**
     * Render Meta Box Content
     */
    function easyel_render_custom_code_metabox( $post ) {

        $script_position = get_post_meta( $post->ID, '_easyel_script_position', true );
        $priority        = get_post_meta( $post->ID, '_easyel_script_priority', true );
        $custom_code     = get_post_meta( $post->ID, '_easyel_custom_code', true );
        $conditions      = get_post_meta( $post->ID, '_easyel_custom_conditions', true ); 
        $editor_theme      = get_post_meta( $post->ID, '_easyel_code_theme', true ); 

        wp_nonce_field( 'easyel_custom_code_meta_save', 'easyel_custom_code_meta_nonce' );

        $themes = [
            'default' => 'Default',
            'monokai' => 'Monokai',
            'dracula' => 'Dracula',
            'ayu-dark' => 'Ayu Dark',
            'material-darker' => 'Material Darker',
            'twilight' => 'Twilight',
            'yonce' => 'Yonce',
            'tomorrow-night-eighties' => 'Tomorrow Night Eighties',
            'blackboard' => 'Blackboard',
        ];

        ?>
        <div class="easyel-meta-row">
            <label for="easyel_script_position"><?php esc_html_e( 'Code Position', 'easy-elements-pro' ); ?></label>
            <select name="easyel_script_position" id="easyel_script_position" style="width:200px;">
                <option value="header" <?php selected( $script_position, 'header' ); ?>><?php esc_html_e( 'Header', 'easy-elements-pro' ); ?></option>
                <option value="body_start" <?php selected( $script_position, 'body_start' ); ?>><?php esc_html_e( 'Body Start', 'easy-elements-pro' ); ?></option>
                <option value="body_end" <?php selected( $script_position, 'body_end' ); ?>><?php esc_html_e( 'Body End', 'easy-elements-pro' ); ?></option>
            </select>
        </div>

        <div class="easyel-meta-row">
            <label for="easyel_script_priority"><?php esc_html_e( 'Code Priority', 'easy-elements-pro' ); ?></label>
            <select name="easyel_script_priority" id="easyel_script_priority" style="width:100px;">
                <?php for ( $i = 1; $i <= 99; $i++ ) : ?>
                    <option value="<?php echo esc_attr( $i ); ?>" <?php selected( $priority, $i ); ?>><?php echo esc_html( $i ); ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="easyel-meta-row">
            <label for="easyel_code_theme"><?php esc_html_e( 'Editor Theme', 'easy-elements-pro' ); ?></label>
            <select id="easyel_code_theme" name="easyel_code_theme">
                <?php foreach ( $themes as $value => $label ) : ?>
                    <option value="<?php echo esc_attr($value); ?>" <?php selected( $editor_theme, $value ); ?>>
                        <?php echo esc_html($label); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="easyel-meta-row">
            <label for="easyel_custom_code"><?php esc_html_e( 'Add Your Custom Code', 'easy-elements-pro' ); ?></label>
            <textarea id="easyel_custom_code" name="easyel_custom_code" rows="10" style="opacity:0; height:0; position:absolute;"><?php echo esc_textarea( $custom_code ); ?></textarea>
            <div id="easyel_custom_code_editor"></div>
            <div class="easyel-custom-code-hint">
                <div class="hint-header">
                    <span class="dashicons dashicons-info"></span>
                    <strong><?php esc_html_e( 'Important Note:', 'easy-elements-pro' ); ?></strong>
                </div>
                <p>
                    <?php esc_html_e( 'JavaScript code must be wrapped in', 'easy-elements-pro' ); ?> 
                    <code>&lt;script&gt;...&lt;/script&gt;</code> 
                    <?php esc_html_e( 'and CSS styles must be wrapped in', 'easy-elements-pro' ); ?> 
                    <code>&lt;style&gt;...&lt;/style&gt;</code> 
                    <?php esc_html_e( 'tags.', 'easy-elements-pro' ); ?>
                </p>
            </div>
        </div>

        <h3><?php esc_html_e( 'Display Conditions', 'easy-elements-pro' ); ?></h3>
        <p><?php esc_html_e( 'Choose where to apply this code on your site.', 'easy-elements-pro' ); ?></p>

        <div id="easyel-custom-code-conditions-wrapper">
            <?php
            if ( ! empty( $conditions ) && is_array( $conditions ) ) :
                foreach ( $conditions as $cond ) :

                    error_log( print_r( $cond, true ) );
                    $include = esc_attr( $cond['include'] ?? 'include' );
                    $main    = esc_attr( $cond['main'] ?? 'entire-site' );
                    $sub     = esc_attr( $cond['sub'] ?? 'all' );
                    $child_sub     = esc_attr( $cond['child_sub'] ?? 'all' );
                    ?>
                    <div class="easyel-custom-code-condition-row">
                        <select name="easyel_conditions[include][]" class="easyel-custom-code-include-type">
                            <option value="include" <?php selected( $include, 'include' ); ?>>Include</option>
                            <option value="exclude" <?php selected( $include, 'exclude' ); ?>>Exclude</option>
                        </select>

                        <select name="easyel_conditions[main][]" class="easyel-custom-code-condition-main">
                            <option value="entire-site" <?php selected( $main, 'entire-site' ); ?>>Entire Site</option>
                            <option value="archives" <?php selected( $main, 'archives' ); ?>>Archives</option>
                            <option value="singular" <?php selected( $main, 'singular' ); ?>>Singular</option>
                        </select>

                        <select 
                            name="easyel_conditions[sub][]" 
                            class="easyel-custom-code-condition-sub" 
                            data-selected-sub="<?php echo esc_attr( $sub ); ?>"
                            >
                            <option value="all" <?php selected( $sub, 'all' ); ?>>All</option>
                        </select>
                        <select class="easyel-custom-code-condition-child-sub" style="width:200px;"></select>
                        <input type="hidden" class="easyel-child-sub-hidden" name="easyel_conditions[child_sub][]" value="<?php echo esc_attr($child_sub); ?>">



                        <span class="easyel-custom-code-remove-row">&times;</span>
                    </div>
                    <?php
                endforeach;
            else :
                ?>
                <div class="easyel-custom-code-condition-row">
                    <select name="easyel_conditions[include][]" class="easyel-custom-code-include-type">
                        <option value="include">Include</option>
                        <option value="exclude">Exclude</option>
                    </select>

                    <select name="easyel_conditions[main][]" class="easyel-custom-code-condition-main">
                        <option value="entire-site">Entire Site</option>
                        <option value="archives">Archives</option>
                        <option value="singular">Singular</option>
                    </select>

                    <select name="easyel_conditions[sub][]" class="easyel-custom-code-condition-sub">
                        <option value="all">All</option>
                    </select>
                    <select class="easyel-custom-code-condition-child-sub" name="easyel_conditions[child_sub][]" style="display: none;">
                        <option value="sub_all">All</option>
                    </select>

                    <span class="easyel-custom-code-remove-row">&times;</span>
                </div>
            <?php endif; ?>
        </div>

        <button type="button" id="easyel-custom-code-condition-add" class="button">+ Add Condition</button>
        <?php
    }

    /**
     * Save Meta Values
     */
    public function easy_save_code_custom_meta( $post_id ) {

        if ( ! isset( $_POST['easyel_custom_code_meta_nonce'] ) ||
            ! wp_verify_nonce( $_POST['easyel_custom_code_meta_nonce'], 'easyel_custom_code_meta_save' ) ) {
            return;
        }

        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }

        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        $position   = sanitize_text_field( $_POST['easyel_script_position'] ?? 'header' );
        $priority   = intval( $_POST['easyel_script_priority'] ?? 10 );
        $code       =  $_POST['easyel_custom_code'] ?? '' ;
        $conditions = [];

        if ( ! empty( $_POST['easyel_conditions']['include'] ) ) {
            $includes = $_POST['easyel_conditions']['include'];
            $mains    = $_POST['easyel_conditions']['main'];
            $subs     = $_POST['easyel_conditions']['sub'];
            $child_subs     = $_POST['easyel_conditions']['child_sub'];

            foreach ( $includes as $i => $val ) {
                $conditions[] = [
                    'include' => sanitize_text_field( $val ),
                    'main'    => sanitize_text_field( $mains[ $i ] ?? '' ),
                    'sub'     => sanitize_text_field( $subs[ $i ] ?? '' ),
                    'child_sub'     => sanitize_text_field( $child_subs[ $i ] ?? '' ),
                ];
            }
        }

        update_post_meta( $post_id, '_easyel_script_position', $position );
        update_post_meta( $post_id, '_easyel_script_priority', $priority );
        update_post_meta( $post_id, '_easyel_custom_code', $code );
        update_post_meta( $post_id, '_easyel_custom_conditions', $conditions ); 

        $editor_theme = isset($_POST['easyel_code_theme']) ? sanitize_text_field($_POST['easyel_code_theme']) : 'default';
        update_post_meta($post_id, '_easyel_code_theme', $editor_theme);


        $child_subs = $_POST['easyel_conditions']['child_sub'] ?? [];
        foreach ($child_subs as $i => $val) {
            $conditions[$i]['child_sub'] = sanitize_text_field($val);
        }
        update_post_meta($post_id, '_easyel_custom_conditions', $conditions);

    }

    /**
     * Enqueue admin scripts and styles.
     *
     * @param string $hook The current admin page.
     */
    public function easy_custom_code_assets( $hook ) {

        if ( $hook !== 'easy-elements-dashboard_page_easy-custom-code' && 
            $hook !== 'post.php' && 
            $hook !== 'post-new.php' ) {
            return;
        }

        wp_enqueue_code_editor( [ 'type' => 'text/html' ] );
        wp_enqueue_script( 'wp-theme-plugin-editor' );
        wp_enqueue_style( 'wp-codemirror' );
        wp_enqueue_style('codemirror');


        wp_enqueue_style(
            'easy-custom-code-css',
            EASYELEMENTS_PRO_URL . 'includes/Extension/CustomCode/assets/css/easy-custom-code.css',
            [],
            EASYELEMENTS_PRO_VER
        );

        wp_enqueue_style(
            'easy-custom-ayu-dark-css',
            EASYELEMENTS_PRO_URL . 'includes/Extension/CustomCode/assets/css/ayu-dark.css',
            [],
            EASYELEMENTS_PRO_VER
        );

        wp_enqueue_style(
            'easy-custom-monokai-css',
            EASYELEMENTS_PRO_URL . 'includes/Extension/CustomCode/assets/css/monokai.css',
            [],
            EASYELEMENTS_PRO_VER
        );

        wp_enqueue_style(
            'easy-material-darker-css',
            EASYELEMENTS_PRO_URL . 'includes/Extension/CustomCode/assets/css/material-darker.css',
            [],
            EASYELEMENTS_PRO_VER
        );

        wp_enqueue_style(
            'easy-twilight-css',
            EASYELEMENTS_PRO_URL . 'includes/Extension/CustomCode/assets/css/twilight.css',
            [],
            EASYELEMENTS_PRO_VER
        );

        wp_enqueue_style(
            'easy-dracula-css',
            EASYELEMENTS_PRO_URL . 'includes/Extension/CustomCode/assets/css/dracula.css',
            [],
            EASYELEMENTS_PRO_VER
        );

        wp_enqueue_style(
            'easy-yonce-css',
            EASYELEMENTS_PRO_URL . 'includes/Extension/CustomCode/assets/css/yonce.css',
            [],
            EASYELEMENTS_PRO_VER
        );

        wp_enqueue_style(
            'easy-tomorrow-night-eighties-css',
            EASYELEMENTS_PRO_URL . 'includes/Extension/CustomCode/assets/css/tomorrow-night-eighties.css',
            [],
            EASYELEMENTS_PRO_VER
        );
        wp_enqueue_style(
            'easy-blackboard-css',
            EASYELEMENTS_PRO_URL . 'includes/Extension/CustomCode/assets/css/blackboard.css',
            [],
            EASYELEMENTS_PRO_VER
        );

        wp_enqueue_script(
            'easyel-custom-code-script',
            EASYELEMENTS_PRO_URL . 'includes/Extension/CustomCode/assets/js/custom-code.js',
            [ 'jquery' ],
            EASYELEMENTS_PRO_VER,
            true
        );

        $editor_theme = get_post_meta( get_the_ID(), '_easyel_code_theme', true ) ?: 'default';

        $child_options = function_exists('easyel_theme_builder_child_options') 
        ? easyel_theme_builder_child_options() 
        : ['needs_child_sub' => [], 'no_child_sub' => []]; 

        

        wp_localize_script(
            'easyel-custom-code-script',
            'easyel_custom_code_obj',
            [
                'ajax_url' => admin_url( 'admin-ajax.php' ),
                'nonce'    => wp_create_nonce( 'easyel_ajax_nonce' ),
                'admin_url' => admin_url(),
                'theme' => $editor_theme,
                'needs_child_sub' => $child_options['needs_child_sub'] ?? [],
                'no_child_sub'   => $child_options['no_child_sub'] ?? [], 
            ]
        );

    }

    function easyel_custom_code_menu() {
        // Archive Templates
        add_submenu_page(
            'easy-elements-dashboard',
            __('Custom Code', 'easy-elements-pro'),
            __('Custom Code', 'easy-elements-pro'),
            'manage_options',
            'edit.php?post_type=easy_custom_code'
        );
    }
    /**
     * Register Custom Post Type
     */
    public function easyel_custom_code_post_type() {

        $labels = array(
            'name'                  => _x( 'Custom Codes', 'Post Type General Name', 'easy-elements-pro' ),
            'singular_name'         => _x( 'Custom Code', 'Post Type Singular Name', 'easy-elements-pro' ),
            'menu_name'             => __( 'Easy Custom Code', 'easy-elements-pro' ),
            'name_admin_bar'        => __( 'Custom Code', 'easy-elements-pro' ),
            'add_new'               => __( 'Add New', 'easy-elements-pro' ),
            'add_new_item'          => __( 'Add New Custom Code', 'easy-elements-pro' ),
            'edit_item'             => __( 'Edit Custom Code', 'easy-elements-pro' ),
            'new_item'              => __( 'New Custom Code', 'easy-elements-pro' ),
            'view_item'             => __( 'View Custom Code', 'easy-elements-pro' ),
            'all_items'             => __( 'All Custom Codes', 'easy-elements-pro' ),
            'search_items'          => __( 'Search Custom Codes', 'easy-elements-pro' ),
            'not_found'             => __( 'No custom codes found.', 'easy-elements-pro' ),
            'not_found_in_trash'    => __( 'No custom codes found in Trash.', 'easy-elements-pro' ),
        );

        $args = array(
            'label'                 => __( 'Custom Code', 'easy-elements-pro' ),
            'description'           => __( 'Create and manage custom code snippets.', 'easy-elements-pro' ),
            'labels'                => $labels,
            'supports'              => array( 'title' ),
            'hierarchical'          => false,
            'public'                => true,
            'show_ui'               => true,
            'show_in_menu'          => false,
            'menu_position'         => 5,
            'menu_icon'             => 'dashicons-editor-code',
            'show_in_admin_bar'     => true,
            'show_in_nav_menus'     => false,
            'can_export'            => true,
            'has_archive'           => false,
            'exclude_from_search'   => true,
            'publicly_queryable'    => false,
            'show_in_rest'          => false,
            'supports_elementor'    => false,
        );

        register_post_type( self::EASYEL_CODE_CPT, $args );
    }

    public function easy_custom_code_posts_columns( $columns ) {
        $new_columns = [];

        foreach ( $columns as $key => $value ) {
            if ( 'title' === $key ) {
                $new_columns[ $key ] = $value;
                $new_columns['easy_custom_code_location'] = __( 'Location', 'easy-elements-pro' );
                $new_columns['easy_custom_code_priority'] = __( 'Priority', 'easy-elements-pro' );
                $new_columns['display_conditions'] = __( 'Display Conditions', 'easy-elements-pro' );
            } elseif ( 'date' === $key ) {
                continue;
            } else {
                $new_columns[ $key ] = $value;
            }
        }

        $new_columns['date'] = __( 'Date', 'easy-elements-pro' );

        return $new_columns;
    }

    public function easy_custom_code_posts_custom_column( $column, $post_id ) {
        switch ( $column ) {
            case 'easy_custom_code_location':
                $position = get_post_meta( $post_id, '_easyel_script_position', true );
                if ( ! $position ) $position = 'header';
                echo '<span>' . esc_html( ucfirst( str_replace( '_', ' ', $position ) ) ) . '</span>';
                break;

            case 'easy_custom_code_priority':
                $priority = get_post_meta( $post_id, '_easyel_script_priority', true );
                echo esc_html( $priority ? $priority : '—' );
                break;

            case 'display_conditions':
                $conditions = get_post_meta( $post_id, '_easyel_custom_conditions', true );

                if ( is_array( $conditions ) && ! empty( $conditions ) ) {
                    echo '<ul style="margin:0; padding-left:18px; list-style-type: disc;">';
                    foreach ( $conditions as $cond ) {
                        if ( ! is_array( $cond ) ) continue;

                        $include   = ucfirst( $cond['include'] ?? 'Include' );
                        $main      = ucfirst( str_replace( '-', ' ', $cond['main'] ?? '—' ) );
                        $sub       = ucfirst( str_replace( '_', ' ', $cond['sub'] ?? '—' ) );
                        $child_sub = $cond['child_sub'] ?? '';

                        $label = '';
                        if ( ! empty( $child_sub ) ) {
                            if ( is_numeric( $child_sub ) ) {
                                $post_title = get_the_title( $child_sub );
                                if ( $post_title ) {
                                    $label = ' → <span style="color:#2271b1;">' . esc_html( $post_title ) . '</span>';
                                } else {
                                   
                                    $term = get_term( $child_sub );
                                    if ( ! is_wp_error( $term ) && $term ) {
                                        $label = ' → <span style="color:#2271b1;">' . esc_html( $term->name ) . '</span>';
                                    }
                                }
                            } elseif ( $child_sub === 'child_all' ) {
                                $label = ' → <span style="font-style:italic; color:#666;">(All Children)</span>';
                            }
                        }

                        $color = ( strtolower( $include ) === 'exclude' ) ? '#d63638' : '#00a32a';

                        echo '<li style="margin-bottom: 4px;">';
                        echo '<strong style="color:' . $color . ';">' . esc_html( $include ) . '</strong>: ';
                        echo esc_html( $main ) . ' ➔ ' . esc_html( $sub ) . $label;
                        echo '</li>';
                    }
                    echo '</ul>';
                } else {
                    echo '<span style="color:#666;"><em>' . esc_html__( 'No conditions set', 'easy-elements-pro' ) . '</em></span>';
                }
                break;
            }
    }

    public function easy_custom_code_sortable_columns ( $columns ) {
        $columns['easy_custom_code_location'] = 'easy_custom_code_location';
        return $columns;
    }
}