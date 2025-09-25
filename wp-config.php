<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'www_tuandui_com' );

/** Database username */
define( 'DB_USER', 'www_tuandui_com' );

/** Database password */
define( 'DB_PASSWORD', 'sCmPwRzHNb' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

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
define( 'AUTH_KEY',         'OBO[E>Dpz(2~dV6|[XbA,6H2HSItNkM?G7e[5w,#j/Fw[]P4q=KkD&II,kE[O.)~' );
define( 'SECURE_AUTH_KEY',  'E/#^a#~aM$0IJ#qXfr-Bj^Sx/|p  <A`]uq,!5%C5:g,5I8^3TZ(bcI/X^%;=Sd$' );
define( 'LOGGED_IN_KEY',    'k_y9jn:c#,M;WXs/?%3!I4j9!+I@@@tJI8j!6Vucrl5D!;2hAya|3*>5sVJ5hO X' );
define( 'NONCE_KEY',        'JTD`_QHpIQ-j$R: fAy9bCq2wSPh=rbKbW$_$8<u+UB1S&0._s0hc]-L WH}BK<b' );
define( 'AUTH_SALT',        ' }bRF*RLFCUtt)xP:tHnOpJ{Wq}L>sN!64@9=Cy;EST)i7.$WqU9*%H>{[W?#(C_' );
define( 'SECURE_AUTH_SALT', '~>.h;z>i$L[KH4&Xa4: ~>_E6|3P2C[Xl:IO!b62~,i|GzP+nWB!@Ab)sEAuj`;c' );
define( 'LOGGED_IN_SALT',   'X?fy&ya@[(sk,1f#{Jn?qeUIK**>@V!h<s=}(W,|q:7qc:~F}u6);9fhFMuOdykI' );
define( 'NONCE_SALT',       '#lS[$&]6<*%WRR6H<E[V>S.+P.TYq[$BHRia;MRu0_Jdl(+(dplsQDd^(mdD2+_X' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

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
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
