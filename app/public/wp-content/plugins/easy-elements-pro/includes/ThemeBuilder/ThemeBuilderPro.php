<?php
namespace EasyElements_Elementor\Pro\ThemeBuilder;
use EasyElements_Elementor\Pro\TraitSingleton\Singleton;
if ( ! defined( 'ABSPATH' ) ) {
    exit; // direct access disallow
}

class ThemeBuilderPro {

    use Singleton;

    /**
     * Constructor
     */
    private function __construct() {
        // Register hooks
        add_filter( 'easyel_singulars_data', [ $this, 'easyel_builder_singular_data_func' ] );
        add_filter('easyel_archives_data', [ $this, 'easyel_builder_archive_data_func'] );
    }

    public function easyel_builder_singular_data_func( $singulars ) {

        foreach ( $singulars as &$item ) {
            if ( isset( $item['pro'] ) && $item['pro'] === true ) {
                $item['pro'] = false;
                $item['label'] = str_replace( ' [Pro]', '', $item['label'] );
            }
        }
        return $singulars;
    }

    public function easyel_builder_archive_data_func( $archives ) {

        foreach ( $archives as $group_key => &$group ) {

            if ( isset( $group[0] ) ) {
                foreach ( $group as &$item ) {
                    $this->easyel_remove_pro_flag( $item );
                }
            } else {
                foreach ( $group as &$sub_group ) {
                    foreach ( $sub_group as &$item ) {
                        $this->easyel_remove_pro_flag( $item );
                    }
                }
            }
        }

        return $archives;
    }

    /**
     * Remove pro flag & [Pro] label
     */
    private function easyel_remove_pro_flag( &$item ) {

        if ( isset( $item['pro'] ) && $item['pro'] === true ) {
            $item['pro'] = false;
            $item['label'] = str_replace( ' [Pro]', '', $item['label'] );
        }
    }


    private function easyel_is_child_of_category( $mode, $specific_child = false ) {

        if ( ! is_category() ) {
            return false;
        }

        $term = get_queried_object();
        if ( ! $term ) {
            return false;
        }

        $ancestors = get_ancestors( $term->term_id, 'category' );

        if ( $mode === 'child_of_category' ) {

            if ( ! $specific_child || $specific_child === 'child_all' ) {
                return count( $ancestors ) === 1;
            }

            return (int) $term->parent === (int) $specific_child;
        }

        
        if ( $mode === 'any_child_of_category' ) {

            if ( ! $specific_child || $specific_child === 'child_all' ) {
                return ! empty( $ancestors );
            }

            return in_array( (int) $specific_child, $ancestors, true );
        }

        return false;
    }

    private function easyel_match_dynamic_archive( $sub, $specific_child = false ) {

        if ( function_exists('easyel_get_hierarchical_taxonomies_by_post_type') ) {
            $archive_taxonomies = easyel_get_hierarchical_taxonomies_by_post_type();
        } else {
            $archive_taxonomies = [];
        }

        foreach ( $archive_taxonomies as $tax_slug => $data ) {

            if ( $sub === $tax_slug || $sub === 'child_of_' . $tax_slug || $sub === 'any_child_of_' . $tax_slug ) {

                $term = get_queried_object();
                if ( ! $term || ! taxonomy_exists($tax_slug) || ! is_tax($tax_slug) ) {
                    return false;
                }

                // ----------------- CHILD OF
                if ( $sub === 'child_of_' . $tax_slug ) {
                    if ( ! $specific_child || $specific_child === 'child_all' ) {
                        return $term->parent > 0; 
                    }
                    return (int) $term->parent === (int) $specific_child;
                }

                if ( $sub === 'any_child_of_' . $tax_slug ) {

                    // // check specific parent
                    $ancestors = get_ancestors( $term->term_id, $tax_slug );

                    if ( ! $specific_child || $specific_child === 'child_all' ) {
                        return ! empty( $ancestors );
                    }

                    return in_array( (int) $specific_child, $ancestors, true );

                }

            }
        }

        if ( taxonomy_exists( $sub ) && is_tax( $sub ) ) {
            $term = get_queried_object();
            if ( $specific_child ) {
                return $term && (int) $term->term_id === (int) $specific_child;
            }
            return true;
        }

        if ( substr($sub, -8) === '_archive' ) {
            $post_type = substr($sub, 0, -8); 
            if ( post_type_exists($post_type) && is_post_type_archive($post_type) ) {
                return true;
            }
        }

        if ( post_type_exists( $sub ) && is_post_type_archive( $sub ) ) {
            return true;
        }

        return false;
    }

    private function easyel_match_singular_dynamic_cpt( $sub, $specific_child = false ) {
        
        if ( ! is_singular() ) {
            return false;
        }

        $post_id   = get_the_ID();
        $post_type = get_post_type( $post_id );

        /**
         * --------------------------------
         * 1. Direct post type match
         * ex: portfolio
         * --------------------------------
         */
        if ( $sub === $post_type ) {
            return $specific_child
                ? ( (int) $post_id === (int) $specific_child )
                : true;
        }

        /**
         * --------------------------------
         * 2. By author
         * ex: portfolio_by_author
         * --------------------------------
         */
        if ( $sub === $post_type . '_by_author' ) {
            $author_id = (int) get_post_field( 'post_author', $post_id );

            return $specific_child
                ? ( $author_id === (int) $specific_child )
                : true;
        }

        /**
         * --------------------------------
         * 3. Taxonomy based
         * ex: in_project-cat
         *     in_project-cat_children
         * --------------------------------
         */
        if ( function_exists( 'easyel_get_hierarchical_taxonomies_by_post_type' ) ) {
            $taxonomies = easyel_get_hierarchical_taxonomies_by_post_type();
        } else {
            $taxonomies = [];
        }

        foreach ( $taxonomies as $tax_slug => $data ) {

            if ( empty( $data['post_type'] ) || $data['post_type'] !== $post_type ) {
                continue;
            }

            /**
             * In taxonomy
             */
            if ( $sub === 'in_' . $tax_slug ) {

                if ( ! $specific_child ) {
                    return has_term( '', $tax_slug, $post_id );
                }

                return has_term( (int) $specific_child, $tax_slug, $post_id );
            }

            /**
             * In taxonomy children
             */
            if ( $sub === 'in_' . $tax_slug . '_children' ) {

                $terms = wp_get_post_terms( $post_id, $tax_slug );

                if ( empty( $terms ) || is_wp_error( $terms ) ) {
                    return false;
                }

                foreach ( $terms as $term ) {

                    if ( $specific_child ) {
                        if ( term_is_ancestor_of( (int) $specific_child, $term->term_id, $tax_slug ) ) {
                            return true;
                        }
                    } elseif ( $term->parent > 0 ) {
                        return true;
                    }
                }
            }
        }

        return false;
    }

    public function easyel_singular_match_condition( $sub, $specific_child = 0 ) {

        $match = false;

        switch ( $sub ) {

            case 'all':
                $match = is_singular() || is_front_page() || is_404();
                break;

            case 'front_page':
                $match = is_front_page() && is_singular();
                break;

            case 'post':
                if ( is_singular( 'post' ) || is_singular( 'easy_theme_builder' ) ) {
                    $match = $specific_child
                        ? ( get_the_ID() === (int) $specific_child )
                        : true;
                }

                break;

            case 'in_category':
                if ( is_single() && get_post_type() === 'post' ) {
                    $match = $specific_child
                        ? has_category( (int) $specific_child )
                        : true;
                }
                break;

            case 'in_category_children':
                if ( is_single() && get_post_type() === 'post' ) {

                    $cats = get_the_category( get_the_ID() );

                    if ( ! empty( $cats ) && ! is_wp_error( $cats ) ) {
                        foreach ( $cats as $cat ) {

                            if ( $specific_child ) {
                                if ( cat_is_ancestor_of( (int) $specific_child, $cat->term_id ) ) {
                                    $match = true;
                                    break;
                                }
                            } elseif ( $cat->parent > 0 ) {
                                $match = true;
                                break;
                            }
                        }
                    }
                }
                break;

            case 'in_post_tag':
                if ( is_single() && get_post_type() === 'post' && $specific_child ) {
                    $tags = wp_get_post_terms(
                        get_the_ID(),
                        'post_tag',
                        [ 'fields' => 'ids' ]
                    );

                    $match = ! is_wp_error( $tags )
                        && in_array( (int) $specific_child, $tags, true );
                }
                break;
            case 'post_by_author':
                if ( is_single() && get_post_type() === 'post' ) {
                    $author_id = (int) get_post_field( 'post_author', get_the_ID() );

                    $match = $specific_child
                        ? ( $author_id === (int) $specific_child )
                        : true;
                }
                break;

            case 'child_of':
                if ( is_page() ) {
                    $parent_id = wp_get_post_parent_id( get_the_ID() );

                    $match = $specific_child
                        ? ( $parent_id === (int) $specific_child )
                        : ( $parent_id > 0 );
                }
                break;

            case 'any_child_of':
                if ( is_page() ) {
                    $ancestors = get_post_ancestors( get_the_ID() );

                    $match = $specific_child
                        ? in_array( (int) $specific_child, $ancestors, true )
                        : ! empty( $ancestors );
                }
                break;

            case 'page':
                
                if ( is_page() ) {
                    $match = $specific_child
                        ? ( get_the_ID() === (int) $specific_child )
                        : true;
                }
                break;
            case 'page_by_author':
                if ( is_page() ) {
                    $author_id = (int) get_post_field( 'post_author', get_the_ID() );

                    $match = $specific_child
                        ? ( $author_id === (int) $specific_child )
                        : true;
                }
                break;

            case 'by_author':
                if ( is_singular() ) {
                    $author_id = (int) get_post_field( 'post_author', get_the_ID() );

                    $match = $specific_child
                        ? ( $author_id === (int) $specific_child )
                        : true;
                }
                break;

            case 'not_found404':
                $match = is_404();
                break;
            default: 
                $match = $this->easyel_match_singular_dynamic_cpt( $sub, $specific_child );
                break;
        }

        return $match;
    }


    function easyel_match_archive_condition( $sub, $specific_child = 0 ) {

        $match = false;

        switch ( $sub ) {

            case 'index':
                $match = is_home() || is_archive() || is_search() || is_date() || is_author();
                break;

            case 'author':
                if ( is_author() ) {
                    $match = $specific_child
                        ? ( get_queried_object_id() == (int) $specific_child )
                        : true;
                }
                break;

            case 'search':
                $match = is_search();
                break;

            case 'date':
                $match = is_date();
                break;

            case 'post_archive':
                $posts_page_id = (int) get_option( 'page_for_posts' );
                $match = is_home() && get_queried_object_id() == $posts_page_id;
                break;

            case 'category':
                if ( is_category() ) {
                    $match = $specific_child
                        ? ( get_queried_object_id() == (int) $specific_child )
                        : true;
                }
                break;

            case 'child_of_category':
            case 'any_child_of_category':
                $match = easyel_is_child_of_category( $sub, $specific_child );
                break;

            case 'post_tag':
                if ( is_tag() ) {
                    $match = $specific_child
                        ? ( get_queried_object_id() == (int) $specific_child )
                        : true;
                }
                break;

            default:
                // Dynamic CPT archive / taxonomy
                $match = $this->easyel_match_dynamic_archive( $sub, $specific_child );
                break;
        }

        return $match;
    }

    function easyel_match_product_singular_condition( $sub, $specific_child = 0 ) {

        // Default
        $match = false;

        // Only for single product
        if ( ! is_singular( 'product' ) ) {
            return false;
        }

        switch ( $sub ) {

            case 'product':
                // Any single product
                $match = $specific_child
                    ? ( get_the_ID() === (int) $specific_child )
                    : true;
                break;

            case 'in_product_cat':
                $match = $specific_child
                    ? has_term( (int) $specific_child, 'product_cat', get_the_ID() )
                    : has_term( '', 'product_cat', get_the_ID() );
                break;

            case 'in_product_cat_children':

                $terms = get_the_terms( get_the_ID(), 'product_cat' );

                if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {

                    foreach ( $terms as $term ) {

                        if ( $specific_child ) {
                            if ( term_is_ancestor_of( (int) $specific_child, $term->term_id, 'product_cat' ) ) {
                                $match = true;
                                break;
                            }
                        } else {
                            if ( $term->parent > 0 ) {
                                $match = true;
                                break;
                            }
                        }
                    }
                }
                break;

            case 'in_product_tag':
                $match = $specific_child
                    ? has_term( (int) $specific_child, 'product_tag', get_the_ID() )
                    : has_term( '', 'product_tag', get_the_ID() );
                break;

            case 'in_product_brand':
                $match = $specific_child
                    ? has_term( (int) $specific_child, 'product_brand', get_the_ID() )
                    : has_term( '', 'product_brand', get_the_ID() );
                break;

            case 'in_product_brand_children':

                $terms = get_the_terms( get_the_ID(), 'product_brand' );

                if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {

                    foreach ( $terms as $term ) {

                        if ( $specific_child ) {
                            if ( term_is_ancestor_of( (int) $specific_child, $term->term_id, 'product_brand' ) ) {
                                $match = true;
                                break;
                            }
                        } else {
                            if ( $term->parent > 0 ) {
                                $match = true;
                                break;
                            }
                        }
                    }
                }
                break;

            case 'product_by_author':
                $post_author_id = (int) get_post_field( 'post_author', get_the_ID() );

                $match = $specific_child
                    ? ( $post_author_id === (int) $specific_child )
                    : true;
                break;
        }

        return $match;
    }

    /**
     * Match WooCommerce archive conditions
     *
     * @param string $sub
     * @param int    $specific_child
     * @return bool
     */
    function easyel_match_product_archive_condition( $sub, $specific_child = 0 ) {

        $match = false;

        switch ( $sub ) {

            case 'all_product_archive':
                $match = is_shop()
                    || ( is_search() && get_query_var( 'post_type' ) === 'product' )
                    || is_tax( 'product_cat' )
                    || is_tax( 'product_tag' )
                    || is_tax( 'product_brand' );
                break;

            case 'shop_page':
                $match = is_shop();
                break;

            case 'product_search':
                $match = is_search() && get_query_var( 'post_type' ) === 'product';
                break;

            case 'product_cat':
            case 'product_tag':
            case 'product_brand':

                $match = is_tax( $sub );

                if ( $match && $specific_child ) {
                    $term  = get_queried_object();
                    $match = ( $term && (int) $term->term_id === (int) $specific_child );
                }

                break;
        }

        return $match;
    }

    public function check_conditions_pro($type, $conditions) {

        $needs_child_sub = [];
        $no_child_sub = [];

        if ( function_exists('easyel_theme_builder_child_options') ) {
            $child_options = easyel_theme_builder_child_options();
            $needs_child_sub = $child_options['needs_child_sub'] ?? [];
            $no_child_sub = $child_options['no_child_sub'] ?? [];
        }

        $archive_taxonomies = array();

        if (  function_exists( 'easyel_get_valid_archive_post_types' ) ) {
            $archive_taxonomies = easyel_get_hierarchical_taxonomies_by_post_type();
        }

        if( is_array( $archive_taxonomies  ) || is_object( $archive_taxonomies  ) ) {
            foreach ($archive_taxonomies as $tax_slug => $data) {

                $needs_child_sub[] = $tax_slug; // e.g. 'project-cat'
                $needs_child_sub[] = 'child_of_' . $tax_slug;
                $needs_child_sub[] = 'any_child_of_' . $tax_slug;
                if ( !empty($data['post_type']) ) {
                    $no_child_sub[] = $data['post_type'].'_archive';
                }
            }
        }

        $include_match = false;

       // error_log( print_r(  $conditions , true ) );

        // ------------------- INCLUDE CHECK -------------------
        foreach ($conditions as $cond) {

            if (($cond['include'] ?? 'include') !== 'include') continue;

            $main = $cond['main'] ?? '';
            $sub = $cond['sub'] ?? '';
            $child_sub = $cond['child_sub'] ?? '';
            $id = $cond['id'] ?? 0;

            if (empty($sub)) {
                $sub = $main;
            }

            $match = false;

            // ---------------- CHILD SUB LOGIC ----------------
            $child_required = in_array($sub, $needs_child_sub) && !in_array($sub, $no_child_sub);

            if ($child_required) {
                if ($child_sub === 'child_all' || empty($child_sub)) {
                    $specific_child = false; // all match
                } else {
                    $specific_child = intval($child_sub); // numeric ID
                }
            } else {
                $specific_child = false;
            }

            if ($type === 'entire-site' && $main === 'entire-site') {
                $match = true;
            }

            /**
             *  Elementor preview / builder context
             */
            // ---------------- ARCHIVE ----------------
            else if ( $type === 'archive' && ( is_archive() || is_search() || is_home() || is_date() || is_author() ) ) {

                if (class_exists('WooCommerce') && (is_shop() || is_product_category() || is_product_tag() || is_product_taxonomy())) {

                    $match = $this->easyel_match_product_archive_condition( $sub, $specific_child );

                } else {
                   $match = $this->easyel_match_archive_condition( $sub, $specific_child );
                }
            }

            // ---------------- SINGLE ----------------
            elseif ($type === 'single' && ( is_singular() || is_front_page() || is_404() || is_singular( 'easy_theme_builder' ) )) {

                if (class_exists('WooCommerce') && (is_singular('product') )) {

                   $match = $this->easyel_match_product_singular_condition( $sub, $specific_child );

                } else {

                    $match = $this->easyel_singular_match_condition( $sub, $specific_child );
                }
            }

            if ($match) {
                $include_match = true;
                
                break;
            }
        }

        if (!$include_match) return false;

        $exclude_match = false;

        // ------------------- EXCLUDE CHECK -------------------
        foreach ($conditions as $cond) {
            if (( $cond['include'] ?? 'include') !== 'exclude') continue;

            $main = $cond['main'] ?? '';
            $sub = $cond['sub'] ?? $main;
            $child_sub = $cond['child_sub'] ?? '';
            
            $child_required = in_array($sub, $needs_child_sub) && !in_array($sub, $no_child_sub);
            $specific_child = $child_required ? ($child_sub === 'child_all' || empty($child_sub) ? false : intval($child_sub)) : false;

            $exclude_match = false;

            if ( is_archive() || is_search() || is_home() || is_date() || is_author() ) {
                if (class_exists('WooCommerce') && (is_shop() || is_product_category() || is_product_tag() || is_product_taxonomy())) {
                    $exclude_match = $this->easyel_match_product_archive_condition( $sub, $specific_child );
                } else {
                    $exclude_match = $this->easyel_match_archive_condition( $sub, $specific_child );
                }
            }
            elseif ( is_singular() || is_front_page() || is_404() || is_singular( 'easy_theme_builder' ) ) {
                if ( class_exists('WooCommerce') && is_singular('product') ) {
                    $exclude_match = $this->easyel_match_product_singular_condition( $sub, $specific_child );
                } else {
                    $exclude_match = $this->easyel_singular_match_condition( $sub, $specific_child );
                }
            }
          

            if ($exclude_match) {
                return false; 
            }
        }

        return true;
    }

    function easyel_get_term_hierarchy_label( $term, $taxonomy ) {

        if ( ! $term || is_wp_error( $term ) ) {
            return '';
        }

        if ( ! is_taxonomy_hierarchical( $taxonomy ) ) {
            return $term->name;
        }

        $ancestors = get_ancestors( $term->term_id, $taxonomy );
        $ancestors = array_reverse( $ancestors );

        $labels = [];

        foreach ( $ancestors as $ancestor_id ) {
            $ancestor = get_term( $ancestor_id, $taxonomy );
            if ( $ancestor && ! is_wp_error( $ancestor ) ) {
                $labels[] = $ancestor->name;
            }
        }

        $labels[] = $term->name;

        return implode( ' > ', $labels );
    }


    public function easyel_get_label_from_child_sub( $sub, $value ) {

        if ( empty( $value ) ) {
            return '';
        }

        $author_types = [ 'author', 'by_author' ];

        // Dynamic CPT author
        $archive_taxonomies = [];
        if ( function_exists( 'easyel_get_hierarchical_taxonomies_by_post_type' ) ) {
            $archive_taxonomies = easyel_get_hierarchical_taxonomies_by_post_type();
            if ( is_array( $archive_taxonomies ) ) {
                foreach ( $archive_taxonomies as $post_type => $data ) {
                    $author_types[] = $data['post_type'] . '_by_author';
                }
            }
        }

        $author_types = array_unique( $author_types );

        // Match author
        if ( in_array( $sub, $author_types, true ) ) {
            $user = get_user_by( 'id', (int) $value );
            return $user ? $user->display_name : (string) $value;
        }

        // Posts, pages, products
        if ( in_array( $sub, [ 'post', 'page', 'product' ], true ) ) {
            $post = get_post( (int) $value );
            return ( $post && ! is_wp_error( $post ) ) ? $post->post_title : (string) $value;
        }

        // Handle dynamic CPT taxonomies
        $original_sub = $sub;
        if ( str_starts_with( $sub, 'in_' ) ) {
            $original_sub = str_replace( ['in_', '_children'], '', $sub );
        } elseif ( str_starts_with( $sub, 'child_of_' ) ) {
            $original_sub = str_replace( 'child_of_', '', $sub );
        } elseif ( str_starts_with( $sub, 'any_child_of_' ) ) {
            $original_sub = str_replace( 'any_child_of_', '', $sub );
        }

        if ( ! empty( $archive_taxonomies ) && isset( $archive_taxonomies[ $original_sub ] ) ) {
            $term = get_term( (int) $value, $original_sub );
            if ( $term && ! is_wp_error( $term ) ) {
                return is_taxonomy_hierarchical( $original_sub )
                    ? $this->easyel_get_term_hierarchy_label( $term, $original_sub )
                    : $term->name;
            }
        }

        // Normal taxonomy fallback
        if ( taxonomy_exists( $original_sub ) ) {
            $term = get_term( (int) $value, $original_sub );
            if ( $term && ! is_wp_error( $term ) ) {
                return is_taxonomy_hierarchical( $original_sub )
                    ? $this->easyel_get_term_hierarchy_label( $term, $original_sub )
                    : $term->name;
            }
        }

        return (string) $value;
    }
}