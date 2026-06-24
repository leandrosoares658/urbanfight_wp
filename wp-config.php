<?php
define( 'WP_CACHE', true );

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
define( 'DB_NAME', 'wp_urbanfight' );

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
define( 'AUTH_KEY',         '1!G`eel:dt.3,;$-vJ6?|TzySW078~j;`>*:^.#YUQ)X*x.KYV !/ #E[&BFdcr`' );
define( 'SECURE_AUTH_KEY',  'Eanz}i<%f)cTS7c&._AAGVp<qM-!8(f<GH/YU$8;yQQMPAlJQeEBcUe|#D@v+:m2' );
define( 'LOGGED_IN_KEY',    '#Elc-/>vW^|o/A{i<mOMs9,`t7kc5lK?<+@+sL{2|VYgS5I8JR>gEb,(~PYt;lcz' );
define( 'NONCE_KEY',        'Fc#aR4s>fUD&~w1ME#QduJnoNUJe ,^OjW!c$Jog4ulHv/ivZ&),NUY,P_?Ml.TP' );
define( 'AUTH_SALT',        'eB&|NB-glK5z2Ox>EK^y~+J$0dz-j>vhd(-%(l4hcw_=I$HBGanFQc>LEX>-nkeV' );
define( 'SECURE_AUTH_SALT', 'D!<henl^CgUR|m+v!!@L>!DfbrhlE6%%&Kp[X&BT{-C+j4TZ,N)d@K@,jZU! K4l' );
define( 'LOGGED_IN_SALT',   '=ffA%s8$Qj!gY~uX*}Kn.>!J{q*p3duLLr2pLQTTt{D_HKfrylJj)b(xA(#d?]uU' );
define( 'NONCE_SALT',       '&uY?AGNt@*m;[GUX9ZB!::E~.>.kAZq= #gqsaY2gfV)P[JBKR:6TI#moy/w|koS' );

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
