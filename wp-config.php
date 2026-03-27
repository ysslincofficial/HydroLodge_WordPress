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
define( 'DB_NAME', 'wordpress' );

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
define( 'AUTH_KEY',         'IyAMOW.%}?1.k.fj2nRcN?NXB(>f6P(8$MkY45]{w?Jg{?El/GNA_k;T,8wr|-MN' );
define( 'SECURE_AUTH_KEY',  'K<_}Wkq:Zq:t25gr7%>%|gE%-3Sq4opRV<lpCl]R4[80GSt~A`OViE>;dQL^>-y7' );
define( 'LOGGED_IN_KEY',    'Jb]=a_5/Jb?<M-((0i##%4U]jXaYY;g$bx?6m%JbShpN~.kdzlyvv&d7$mbM)Z~u' );
define( 'NONCE_KEY',        'AJgBX(cv:W+){{pO99#QjEf~b5jEH|{*?u&vb08*p[DJ7(5?vXRkV@.dI|I<=jLb' );
define( 'AUTH_SALT',        ',_mY-Q!~^$D=u5N%Z%l-64IlV823Vpz)(^tyB*9%O> U9N|2u_)4zpze+EC(KD3_' );
define( 'SECURE_AUTH_SALT', 'P5Or$1O^B`du*Esx.X)MMm>S+gz/ 7}3ctw#~J$#/vMYmR-*!6Tbbz.q{tD:G.Ji' );
define( 'LOGGED_IN_SALT',   'UM1X3QNPm?~3@6 *qZB5,*Cn|0pfjVuE}P}]P=aC5`&z)~G.6.(jL}BrO.2(Tj1I' );
define( 'NONCE_SALT',       '6}5d. w2yUA8]`a*L[4- (Z-r .a9m2;dY8]L&m#A^X(SjTdxrz~unS<X3kTzI]@' );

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
