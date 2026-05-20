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
define( 'DB_NAME', 'ecommerce' );
define( 'DB_USER', 'root' );
define( 'DB_PASSWORD', '' );
define( 'DB_HOST', 'localhost' );

define('WP_HOME','http://localhost/ecommerce/wordpress');
define('WP_SITEURL','http://localhost/ecommerce/wordpress');
define('RELOCATE', true);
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
define( 'AUTH_KEY',         'xt]`NlJPxh=|5_q2]Di)|XgyRP}YqVo_<<][;QUC1gl4)0J/Al6z3fz+,8TRTku^' );
define( 'SECURE_AUTH_KEY',  'fhfe2$OZ-W,%A9?*qVQ-@T2$t8p-VJ|ICD3LPPobqYm(rz/m~:~<w/N+8,@iY7|}' );
define( 'LOGGED_IN_KEY',    'p{dJKCk(&))!klq@mx>J*Bm~.WSDwT2d@%m~`(A,a&,,Qs~Q-j)5? 5HUCIj$Jfm' );
define( 'NONCE_KEY',        ',s{vwq-D tUeX~ X*/]MYOfqDVE[) uQLLuY8z)VB%gWT#v<m;s-pX{<N@@Ku8{@' );
define( 'AUTH_SALT',        '}]`Vvt<xG72`oFjEzH;$b>H7R!LM>PgWHmt0t>dX7MVNp?:`^{%oPZx>^s<eu.a&' );
define( 'SECURE_AUTH_SALT', 'k5+4V2N]&jQH_:dQr;:v 2eG(B0nvHoE2Y8;0m,UzU`GXugjg|T` ^Q[R[$BfO9(' );
define( 'LOGGED_IN_SALT',   '!_{t7|JckP$c1e><X6IY{7wH@z~h3zwh=C^Ec9>zHeaOUbk~S.WZg+?h6v>l,_,f' );
define( 'NONCE_SALT',       'HB(5b/@lia}*U?_*{-]izF%o!_q-Ex{-Z1d05ZL=4.,{-7~cB#O=1kX&GcP_My_i' );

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
