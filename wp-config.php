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
define( 'DB_NAME', 'digit_lewebpourtout' );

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
define( 'AUTH_KEY',         'e3:Ia8wjd7Fd@0<`<M|kcue>qLTEkIt/jHcH8;^!R|<3@(Qo%,x!xL$h!M4FdW/V' );
define( 'SECURE_AUTH_KEY',  '^/;S=s}2yv-Y?{ounJ3+QB2Qb3!MK!W}5z(wG3EQI%koJ?L30<5qr6j9/lrjn#A*' );
define( 'LOGGED_IN_KEY',    'u Sd.c{+c?)vIbgL8@;s~xs/TCL[o9|?YK45UooAqe221u1S|_PVb`r,f(o+m&a(' );
define( 'NONCE_KEY',        'k*^+m:x*}9pr&OIU)miVr(Zek^ &l3WuOS7CeMu6:?n6^M$W|i)~(<;B73]@S+uw' );
define( 'AUTH_SALT',        '1-[K}HFa5;Z9?Av@)q1|0pHTTt{TULu<Kti:Fesd;Pjg]giy8Vew7=0qt)+:@Iq]' );
define( 'SECURE_AUTH_SALT', 'HkzV7_ ^DeQk5N?NBdfb_-)Pb+Q*.:3q|z[B=U>YQF]V^BWYwrC/:7B-V&pB+uJ<' );
define( 'LOGGED_IN_SALT',   '[2s}S]hlq<[Efq|mzm~<P(yXyUONoGnF&ptGOL+,h/n]?::J,BOl&2T(?$KG64C+' );
define( 'NONCE_SALT',       'k^))9l/x Gnn}UTA!tTXCs@zhXcdU@Dkea NGSO)el<]fG*!VS!$YY+hz`SCA)f6' );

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
