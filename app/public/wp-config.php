<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',          'YmP*.B)BxcF>]7OuTG>|T]3s@wldS6I)&:?COFJZ^CM(q^A07csYQJ>:i#%MV&h ' );
define( 'SECURE_AUTH_KEY',   'l$?WK&ihm,VvFgr&~:s*$=G @adXblMKpp%<3t7?f?0Rf5OJgP3+#^E|lPk+A,]!' );
define( 'LOGGED_IN_KEY',     'h]]8K47a{i^G@Z.w sghu;-*HlNO<o!9S6T?5vY(=j1#b66|<?lH,A=7}o#ZP|}f' );
define( 'NONCE_KEY',         '}%^kIjV.^qi|Av|>.B70,&9wVBkk.&j(?AkUU!U;JNMrM 5ZA]FM&E6b_Knf !o4' );
define( 'AUTH_SALT',         'weZ`JZa&%(Y s]7~R&sq[4%n]`i?&AF1)PH<5]jOUvqks3Vh+KBIm)aYe.Gd;v}v' );
define( 'SECURE_AUTH_SALT',  'U:1]P`H@:qkrsGG$T(j;hV4~FU(WoxA|qj7!3BUw~k%wYc3sq-[gb!;yDo=F_&na' );
define( 'LOGGED_IN_SALT',    '?3HAo$@ve<6H8&rYDL]D/J3]YNhJ4U*)6>e:fC:[zBV-7o)vzqCXuS>OfXK=r-4b' );
define( 'NONCE_SALT',        '9u5`FID6+m|*f]rhS3zCqek40ms;s7e?g.E>hZ6bx?8$41Y?r{?;+mXNea]^:Vzt' );
define( 'WP_CACHE_KEY_SALT', 'yb>?PF(D,1&JKvpm &)$$kbpK Se;r+79Y^aE27-f7u!PVnz$!<wl{w9e-xr~D:~' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */

// Temporary local import overrides to bypass Local router upload cap.
@ini_set( 'upload_max_filesize', '2048M' );
@ini_set( 'post_max_size', '2048M' );
@ini_set( 'memory_limit', '1024M' );
@ini_set( 'max_execution_time', '0' );
@ini_set( 'max_input_time', '0' );

if ( ! defined( 'WP_HOME' ) ) {
	define( 'WP_HOME', 'http://127.0.0.1:10003' );
}

if ( ! defined( 'WP_SITEURL' ) ) {
	define( 'WP_SITEURL', 'http://127.0.0.1:10003' );
}



/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
