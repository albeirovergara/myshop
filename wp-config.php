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
define( 'DB_NAME', 'myshop' );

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
define( 'AUTH_KEY',         ':q4d[~H%#i0[N,dJi@5yqA=ePCz[Q=LS(vIW^m6PunOi*6DwQv#/@N7(7@|/?J50' );
define( 'SECURE_AUTH_KEY',  'mQ~|O_>>|m$&h0{=pw:]a(.oJeJze$~[{pih5 4Zgq|7OUo]{NYy}EqtZ|m8gF*l' );
define( 'LOGGED_IN_KEY',    '&tyFt{CVT&y/W:ro3U^a_>o0$)5nwt1?uJr5E6OZw7@^n_sZMjnH1Z[v=?/s=7lK' );
define( 'NONCE_KEY',        'tDw6|b>0k,:97k2-oYARu<>xgDOJb~=F]lxq4evb;#FWUSP7=,F0,pFA_BR2gDg@' );
define( 'AUTH_SALT',        'wxu~:FuJr_@fOtZ}h4`;&$-;&)Ap!Xb0sJ>&IK+WZvW+|sIuC^h<yoL`C[5/>6#X' );
define( 'SECURE_AUTH_SALT', 'h%lQy`@ma2,8s94p7]zB+- 9^;$Nc*v`)K uSiXo<1+#k}ujO[k;o @o)`~!PR`j' );
define( 'LOGGED_IN_SALT',   '$)Z.NDEt}k:rz!faA{wkGqM5en<=41;C:*pJshF(-tS<Y3K`A2!.xCILL?E?#>n*' );
define( 'NONCE_SALT',       'kLGx>cKFRAqA?n=inw1;VU]Fyp/1<yh8w:<_}gt#iV0]9W_aHfH}bP!cj+nbgYqf' );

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
