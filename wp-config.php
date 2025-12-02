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
define( 'DB_NAME', 'edencharmdb' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',         'K8yzjkD1ZmSom@=FtgN5d7^vSu! m%Js`hk;kF:~op$g[f3waE-R*//K1o6;6f &' );
define( 'SECURE_AUTH_KEY',  '[4wM@m6VnOQb;jA=1z7oU@~bfj2r=&s:w?6QD`;qMA=Oz#!fx_N16.J|nx4.e[YB' );
define( 'LOGGED_IN_KEY',    'vcOkG@SwjhMKo/4gf<L6#;a95Q,Z64|Y;2/*8(_kY(,&G8_rR]YHj|d3VMU>@c0*' );
define( 'NONCE_KEY',        'T[5YWTV=KGw>`m=aza>T0x>_,?RwY4)}(>BuK*V+a]QKG<}dalnR1tfSm6o.x9FH' );
define( 'AUTH_SALT',        'toK~*kPBbk^KkkgQ|<}ZA55P+(q8wm|!&OH}Ruq73Cv{{`u%2bGA-:TgtI#F:ox*' );
define( 'SECURE_AUTH_SALT', 'iz1(6zxJEDtC/Nmc-2~l%=aOi/W`-kzDh36RSznHT[6F:Q}_cM7+{L]tMF1g/rn5' );
define( 'LOGGED_IN_SALT',   '+P#&`~GkQt%O>gHRG18+.V$W;#bbl3HRWb2|`R-`-.>,;3h9sgmvVTM?sG2QP<.6' );
define( 'NONCE_SALT',       'N;^Y](#^tOctV1F(xev%L=<{8[zbFEA3#;(Q# Nr!xyTp|&{k)/julb*{jkyy@ub' );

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
