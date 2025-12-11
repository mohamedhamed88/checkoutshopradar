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
define( 'DB_NAME', "admin_chekout" );

/** Database username */
define( 'DB_USER', "aicha" );

/** Database password */
define( 'DB_PASSWORD', "1u!v1c6Q4" );

/** Database hostname */
define( 'DB_HOST', "localhost" );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb3' );

define( 'DB_COLLATE', '' );
define('WP_DEBUG', true);

define('WP_DEBUG_LOG', true);

define('WP_DEBUG_DISPLAY', false);

define('SCRIPT_DEBUG', true);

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
define('AUTH_KEY', 'n6!f0a]TC7B2;7];5z6al9/PD2XXE3353ji57lrN1JI-_9*;!Rl3-u/MkE90k[SG');
define('SECURE_AUTH_KEY', '3KWCe;|VBX-yo]_)w7Ah8/lc*t(k#J(W8Mmafl]2_LKg07(ztL)#u0y7T4O-66x2');
define('LOGGED_IN_KEY', '9(6x@b_k4Yqs3e~:&b7Ar72_wP/8*77A5:29aHFRgkgGf;C&vXrKQ!r1GA6r+!Q0');
define('NONCE_KEY', 'O9~XYcvTk5I84|IBG06lR2p6QLLOA78]E6E)qx+%KTJZk-+[Sz/07kk!k4uU8s61');
define('AUTH_SALT', 'uT5zaV2TZu%fGL2[3Zb|+@25dus%_98ns#m46dR&sI;YH9(7NT6&41*rhn3Y*2m1');
define('SECURE_AUTH_SALT', 'd047E+dVFow04c4;Pg0087SeR78HZkpk~m9m@5Q8z3@t+RgI*X(Mg!Z-4!Zw53Ul');
define('LOGGED_IN_SALT', 'H1(u~0Zdu8kh2Ho-96#z807@UD8l4[-Bvvv1Y7a6SvW_R0c4a]H%[65O@!1jJJ|0');
define('NONCE_SALT', '-6b2Ob!(6C4klYEqdD2P7]+([P2s!3c-7Q0&08Q]_eiwX0LF*(c4t6uF(lPAM&r;');


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = '4wThlGx_';


/* Add any custom values between this line and the "stop editing" line. */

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
	define( 'WP_DEBUG', true );
}
define( 'WP_DEBUG', false );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', dirname(__FILE__) . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
