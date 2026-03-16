<?php
/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function logixpress_body_classes( $classes ) {
  // Adds a class of hfeed to non-singular pages.
  if ( ! is_singular() ) {
    $classes[] = 'hfeed';
  }

  return $classes;
}
add_filter( 'body_class', 'logixpress_body_classes' );


add_action( 'wp_head', 'logixpress_custom_favicon' );
function logixpress_custom_favicon() {
    $favicon_url = get_theme_mod( 'site_favicon' );

    if ( ! empty( $favicon_url ) ) {
        echo sprintf(
            '<link rel="icon" href="%s" type="%s" sizes="32x32" />' . "\n",
            esc_url( $favicon_url ),
            esc_attr( 'image/png' )
        );
    }
}


function logixpress_custom_logo_setup() {
  add_theme_support( 'custom-logo', array(
    'height'      => 100,
    'width'       => 300,
    'flex-height' => true,
    'flex-width'  => true,
    'header-text' => array( 'site-title', 'logixpress' ),
  ) );
}
add_action( 'after_setup_theme', 'logixpress_custom_logo_setup' );


/**
 * Add a pingback url auto-discovery header for singularly identifiable articles.
 */
function logixpress_pingback_header() {
  if ( is_singular() && pings_open() ) {
    echo '<link rel="pingback" href="', esc_url( get_bloginfo( 'pingback_url' ) ), '">';
  }
}
add_action( 'wp_head', 'logixpress_pingback_header' );
/**  kses_allowed_html */
function logixpress_prefix_kses_allowed_html($tags, $context) {
  switch($context) {
    case 'logixpress': 
      $tags = array( 
        'a' => array('href' => array()),
        'b' => array()
      );
      return $tags;
    default: 
      return $tags;
  }
}
add_filter( 'wp_kses_allowed_html', 'logixpress_prefix_kses_allowed_html', 10, 2);

//Demo content file include here

function logixpress_import_files() {
    return array(
		array(
            'import_file_name'           => 'Logisitic Multipage',
            'import_file_url'            => trailingslashit( get_template_directory_uri() ) . 'inc/demo-data/logixpress.xml',
            'import_customizer_file_url'     => trailingslashit( get_template_directory_uri() ) . 'inc/demo-data/logixpress.txt',  
            'import_preview_image_url'   => 'https://reactheme.com/products/wordpress/landing/logixpress/demo/preview/homepage-1.webp',    
            'preview_url'                => 'https://reactheme.com/products/wordpress/logixpress/',
            'import_notice'              => esc_html__( 'Note: For making demo site just click "Import Demo Data" button. During demo data installation please do not refresh the page.', 'logixpress' ),  
            'default_home' => 'Logistic Home',  
        ),

		array(
            'import_file_name'           => 'Logisitic Onepage',
            'import_file_url'            => trailingslashit( get_template_directory_uri() ) . 'inc/demo-data/logixpress.xml',
            'import_customizer_file_url'     => trailingslashit( get_template_directory_uri() ) . 'inc/demo-data/logixpress.txt',  
            'import_preview_image_url'   => 'https://reactheme.com/products/wordpress/landing/logixpress/demo/preview/homepage-1.webp',    
            'preview_url'                => 'https://reactheme.com/products/wordpress/logixpress/logistic-home-onepage/',
            'import_notice'              => esc_html__( 'Note: For making demo site just click "Import Demo Data" button. During demo data installation please do not refresh the page.', 'logixpress' ),  
            'default_home' => 'Logistic Home Onepage',  
        ),


		array(
            'import_file_name'           => 'Ship freight Multipage',
            'import_file_url'            => trailingslashit( get_template_directory_uri() ) . 'inc/demo-data/logixpress.xml',
            'import_customizer_file_url'     => trailingslashit( get_template_directory_uri() ) . 'inc/demo-data/logixpress.txt',  
            'import_preview_image_url'   => 'https://reactheme.com/products/wordpress/landing/logixpress/demo/preview/homepage-2.webp',    
            'preview_url'                => 'https://reactheme.com/products/wordpress/logixpress/ship-freight/',
            'import_notice'              => esc_html__( 'Note: For making demo site just click "Import Demo Data" button. During demo data installation please do not refresh the page.', 'logixpress' ),  
            'default_home' => 'Ship freight Home',  
        ),

		array(
            'import_file_name'           => 'Ship freight Onepage',
            'import_file_url'            => trailingslashit( get_template_directory_uri() ) . 'inc/demo-data/logixpress.xml',
            'import_customizer_file_url'     => trailingslashit( get_template_directory_uri() ) . 'inc/demo-data/logixpress.txt',  
            'import_preview_image_url'   => 'https://reactheme.com/products/wordpress/landing/logixpress/demo/preview/homepage-2.webp',    
            'preview_url'                => 'https://reactheme.com/products/wordpress/logixpress/ship-freight-home-onepage/',
            'import_notice'              => esc_html__( 'Note: For making demo site just click "Import Demo Data" button. During demo data installation please do not refresh the page.', 'logixpress' ),  
            'default_home' => 'Ship freight Home Onepage',  
        ),


		array(
            'import_file_name'           => 'Air Freight Multipage',
            'import_file_url'            => trailingslashit( get_template_directory_uri() ) . 'inc/demo-data/logixpress.xml',
            'import_customizer_file_url'     => trailingslashit( get_template_directory_uri() ) . 'inc/demo-data/logixpress.txt',  
            'import_preview_image_url'   => 'https://reactheme.com/products/wordpress/landing/logixpress/demo/preview/homepage-3.webp',    
            'preview_url'                => 'https://reactheme.com/products/wordpress/logixpress/air-freight/',
            'import_notice'              => esc_html__( 'Note: For making demo site just click "Import Demo Data" button. During demo data installation please do not refresh the page.', 'logixpress' ),  
            'default_home' => 'Air Freight Home',  
        ),

		array(
            'import_file_name'           => 'Air Freight Onepage',
            'import_file_url'            => trailingslashit( get_template_directory_uri() ) . 'inc/demo-data/logixpress.xml',
            'import_customizer_file_url'     => trailingslashit( get_template_directory_uri() ) . 'inc/demo-data/logixpress.txt',  
            'import_preview_image_url'   => 'https://reactheme.com/products/wordpress/landing/logixpress/demo/preview/homepage-3.webp',    
            'preview_url'                => 'https://reactheme.com/products/wordpress/logixpress/air-freight-home-onepage/',
            'import_notice'              => esc_html__( 'Note: For making demo site just click "Import Demo Data" button. During demo data installation please do not refresh the page.', 'logixpress' ),  
            'default_home' => 'Air Freight Home Onepage',  
        ),


		array(
            'import_file_name'           => 'Truck Freight Multipage',
            'import_file_url'            => trailingslashit( get_template_directory_uri() ) . 'inc/demo-data/logixpress.xml',
            'import_customizer_file_url'     => trailingslashit( get_template_directory_uri() ) . 'inc/demo-data/logixpress.txt',  
            'import_preview_image_url'   => 'https://reactheme.com/products/wordpress/landing/logixpress/demo/preview/homepage-4.webp',    
            'preview_url'                => 'https://reactheme.com/products/wordpress/logixpress/truck-freight/',
            'import_notice'              => esc_html__( 'Note: For making demo site just click "Import Demo Data" button. During demo data installation please do not refresh the page.', 'logixpress' ),  
            'default_home' => 'Truck Freight Home',  
        ),

		array(
            'import_file_name'           => 'Truck Freight Onepage',
            'import_file_url'            => trailingslashit( get_template_directory_uri() ) . 'inc/demo-data/logixpress.xml',
            'import_customizer_file_url'     => trailingslashit( get_template_directory_uri() ) . 'inc/demo-data/logixpress.txt',  
            'import_preview_image_url'   => 'https://reactheme.com/products/wordpress/landing/logixpress/demo/preview/homepage-4.webp',    
            'preview_url'                => 'https://reactheme.com/products/wordpress/logixpress/truck-freight-home-one/',
            'import_notice'              => esc_html__( 'Note: For making demo site just click "Import Demo Data" button. During demo data installation please do not refresh the page.', 'logixpress' ),  
            'default_home' => 'Truck Freight Home One',  
        ),


		array(
            'import_file_name'           => 'Warehousing Multipage',
            'import_file_url'            => trailingslashit( get_template_directory_uri() ) . 'inc/demo-data/logixpress.xml',
            'import_customizer_file_url'     => trailingslashit( get_template_directory_uri() ) . 'inc/demo-data/logixpress.txt',  
            'import_preview_image_url'   => 'https://reactheme.com/products/wordpress/landing/logixpress/demo/preview/homepage-5.webp',    
            'preview_url'                => 'https://reactheme.com/products/wordpress/logixpress/warehousing/',
            'import_notice'              => esc_html__( 'Note: For making demo site just click "Import Demo Data" button. During demo data installation please do not refresh the page.', 'logixpress' ),  
            'default_home' => 'Warehousing Home',  
        ),

      
      

		array(
            'import_file_name'           => 'Warehousing Onepage',
            'import_file_url'            => trailingslashit( get_template_directory_uri() ) . 'inc/demo-data/logixpress.xml',
            'import_customizer_file_url'     => trailingslashit( get_template_directory_uri() ) . 'inc/demo-data/logixpress.txt',  
            'import_preview_image_url'   => 'https://reactheme.com/products/wordpress/landing/logixpress/demo/preview/homepage-5.webp',    
            'preview_url'                => 'https://reactheme.com/products/wordpress/logixpress/warehousing-home-onepage/',
            'import_notice'              => esc_html__( 'Note: For making demo site just click "Import Demo Data" button. During demo data installation please do not refresh the page.', 'logixpress' ),  
            'default_home' => 'Warehousing Home Onepage',  
        ),

      
        array(
          'import_file_name'           => 'Moving Multipage',
          'import_file_url'            => trailingslashit( get_template_directory_uri() ) . 'inc/demo-data/logixpress.xml',
          'import_customizer_file_url'     => trailingslashit( get_template_directory_uri() ) . 'inc/demo-data/logixpress.txt',  
          'import_preview_image_url'   => 'https://madebydesignesia.com/themes/logixpress/demo/preview/homepage-6.webp',    
          'preview_url'                => 'https://reactheme.com/products/wordpress/logixpress/moving-service/',
          'import_notice'              => esc_html__( 'Note: For making demo site just click "Import Demo Data" button. During demo data installation please do not refresh the page.', 'logixpress' ),  
          'default_home' => 'Moving Service',  
      ),

      array(
        'import_file_name'           => 'Moving Onepage',
        'import_file_url'            => trailingslashit( get_template_directory_uri() ) . 'inc/demo-data/logixpress.xml',
        'import_customizer_file_url'     => trailingslashit( get_template_directory_uri() ) . 'inc/demo-data/logixpress.txt',  
        'import_preview_image_url'   => 'https://madebydesignesia.com/themes/logixpress/demo/preview/homepage-6.webp',    
        'preview_url'                => 'https://reactheme.com/products/wordpress/logixpress/moving-service-onepage/',
        'import_notice'              => esc_html__( 'Note: For making demo site just click "Import Demo Data" button. During demo data installation please do not refresh the page.', 'logixpress' ),  
        'default_home' => 'Moving Service Onepage ',  
    ),

        
    );
}


add_filter( 'pt-ocdi/import_files', 'logixpress_import_files' );

function logixpress_copy_fonts_to_uploads( $source_dir, $target_dir, $target_url, $overwrite = true ) {
    if ( ! file_exists( $source_dir ) ) {
        error_log( "Source fonts dir not found: {$source_dir}" );
        return false;
    }
    if ( ! file_exists( $target_dir ) ) {
        wp_mkdir_p( $target_dir );
    }
    $fonts = get_option( 'easyel_uploaded_fonts', [] );
    // allowed extensions
    $allowed_ext = [ 'ttf', 'woff', 'woff2', 'otf', 'eot' ];
    $files = glob( $source_dir . '*.{ttf,woff,woff2,otf,eot}', GLOB_BRACE );
    foreach ( $files as $file ) {
        $basename   = basename( $file );
        $name_only  = pathinfo( $basename, PATHINFO_FILENAME );
        $ext        = strtolower( pathinfo( $basename, PATHINFO_EXTENSION ) );
        if ( ! in_array( $ext, $allowed_ext, true ) ) {
            continue;
        }
        // same safe naming as plugin upload
        $safe_name     = sanitize_title( $name_only ) . '-' . time();
        $new_file_name = $safe_name . '.' . $ext;
        $destination   = $target_dir . $new_file_name;
        if ( ! file_exists( $destination ) || $overwrite ) {
            copy( $file, $destination );
        }
        // build file URL
        $new_file_url = trailingslashit( $target_url ) . $new_file_name;
        // update fonts option
        $fonts[ $name_only ] = [
            'url' => $new_file_url,
            'ext' => $ext,
        ];
    }
    update_option( 'easyel_uploaded_fonts', $fonts );
    return true;
}


function logixpress_after_import_setup($selected_import) {
  // Assign menus to their locations.
  $main_menu     = get_term_by( 'name', 'Primary Menu', 'nav_menu' );  
  set_theme_mod( 'nav_menu_locations', array(
    'menu-1' => $main_menu->term_id,          
    )
  );
  $homepage_title = $selected_import ['default_home'];
  $front_page_id = get_page_by_title( $homepage_title );
  $blog_page_id  = get_page_by_title( 'Blog' );

  
  // Elementor Kit
  $cdx_kit_zip = 'https://themewant.com/products/plugins/logixpress/elementor-kit.zip';
  // Check if Elementor is active and import kit
  if ( class_exists( '\Elementor\Plugin' ) ) {
    try {
      // Download the kit file first
      $temp_file = download_url( $cdx_kit_zip, 300 );
      if ( ! is_wp_error( $temp_file ) ) {
        // Import the downloaded file
        $import_export_module = \Elementor\Plugin::$instance->app->get_component( 'import-export' );
        if ( $import_export_module ) {
          $import_settings = array(
            'referrer' => 'remote',
            'force' => true
          );
          $import_export_module->import_kit( $temp_file, $import_settings );
        }
        // Clean up temp file
        unlink( $temp_file );
      } else {
        // If download fails, try direct import
        $import_export_module = \Elementor\Plugin::$instance->app->get_component( 'import-export' );
        if ( $import_export_module ) {
          $import_settings = array(
            'referrer' => 'remote',
            'force' => true
          );
          $import_export_module->import_kit( $cdx_kit_zip, $import_settings );
        }
      }
    } catch ( Exception $e ) {
      // Log error but don't break the import process
      error_log( 'Elementor kit import failed: ' . $e->getMessage() );
    }
  }

  update_option( 'show_on_front', 'page' );
  update_option( 'page_on_front', $front_page_id->ID );
  update_option( 'page_for_posts', $blog_page_id->ID );  

  // copy fonts to wp uploads
  $source_dir = trailingslashit( get_template_directory() ) . 'assets/fonts/';
  $upload_dir = wp_upload_dir();
  $font_dir   = trailingslashit( $upload_dir['basedir'] ) . 'custom-fonts/';
  $font_url   = trailingslashit( $upload_dir['baseurl'] ) . 'custom-fonts/';

  logixpress_copy_fonts_to_uploads( $source_dir, $font_dir, $font_url, true );
  
}
add_action( 'pt-ocdi/after_import', 'logixpress_after_import_setup' );

// Disable Elementor Default Colors & Fonts automatically
update_option( 'elementor_disable_color_schemes', 'yes' );
update_option( 'elementor_disable_typography_schemes', 'yes' );

function logixpress_theme_support() {
  remove_theme_support( 'widgets-block-editor' );
}
add_action( 'after_setup_theme', 'logixpress_theme_support' );