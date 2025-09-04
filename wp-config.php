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
define( 'DB_NAME', 'sh_db' );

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
define( 'AUTH_KEY',         'yx2v9brdNqc1;]k-376Ff#/sEGkd`+I@IxZ<U>pd2gP_sy0/_3WEYB|gOMKCMw%4' );
define( 'SECURE_AUTH_KEY',  '5Fb=Fr<gFn[{Qg+h6WsncZxT9_!|b@Jl?4:cp`RLSm+4M46-/lamw*LGMDUm_6Pk' );
define( 'LOGGED_IN_KEY',    ')p(<]AK+Ady?}sFNz7=sNNAvPszEMg3OVuBGjD3|L*$!F3w$>)iq/I4d4!LN){aJ' );
define( 'NONCE_KEY',        'Gh[(#S~ZJ*S!QRyv8@=!.bN)2PnqUR;W>>5hh%IPcRo?tl:FIdUQYEg0Zv-_k1Fr' );
define( 'AUTH_SALT',        'n)jjCfRK[6w6DC7$D;Io>w!!lfbw!rH:OPrTDf_`1K^{1Z&4m~qhVhn}VosI*|z*' );
define( 'SECURE_AUTH_SALT', 'tK;9seDd+$U}9XY>6W4-3Jx>pJ$SbF5A?1SeOm]y9>T&@vQFQYA#8hD4=jF8NLAs' );
define( 'LOGGED_IN_SALT',   '=.fNf(m:aCp{hmk8GA8M*h^XH:NEnm9FNx% =gm1Psf4#yHE6[$Ee(`:rM7&65mV' );
define( 'NONCE_SALT',       '0nOa69(@jZB{li$RtC{!DKd9+^h.@#Yo|=>9Wj(IXl~Ox}`u<C,7O^se{VSvfTsK' );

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
