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
define( 'DB_NAME', 'testdb_wp' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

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
define( 'AUTH_KEY',         '?|ZTYVIP2jyzY_9%Nuve@PEcx95Z8 _St%DAM,HHJ@+4T5z|DkxSZE/,a8O<a`D2' );
define( 'SECURE_AUTH_KEY',  'Y%TyT4fs>w3/|*L!Ur{L7tW(}_)qg>1y[|$<&qQ5,|q5kbH+p~FrN# b.?zaB$(r' );
define( 'LOGGED_IN_KEY',    'an&!.xoIIjD[:j%=zg`4d>!q[_C6R>f<DJcrU;;M_IY`lA;qJ;N&_FYrfW-)@&ox' );
define( 'NONCE_KEY',        '35fG!>:Q:l!6k)ap;gdaZCOvA}f}8Pe)1K`TH,^~3<(J}^6Y{Ia{IC$*x#imrW:h' );
define( 'AUTH_SALT',        '{u3rn&Nc^3?6Hf%cBBlg$%l%Vz+GgQ86^t7jMc*:O)2fKGs(RCMQlp_i0s ^A;uc' );
define( 'SECURE_AUTH_SALT', 'W7lBy]1cF~oT/.)=/h#&GCo9=vjP)zsCd($^reR)+RZIq]Y]gsA3b.DFl2-=vo,M' );
define( 'LOGGED_IN_SALT',   '}1v.>fg-XU@=+2__(<`$A#Abd(rY$sMPblOxy59]e)GGH4N$2 >+,;*Y}2g8;izQ' );
define( 'NONCE_SALT',       'K?BQ:nH0b;{3a|j3Q7AfQNGNd8]abfH@`tMCo(ew%#`QJYfSo?^e-J@n6w6I_ed`' );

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
