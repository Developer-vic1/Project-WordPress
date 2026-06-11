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
define( 'DB_NAME', 'Carne' );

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
define( 'AUTH_KEY',         'k_y8?F;6V>$P3v;>zJ7gQ..=k+Tv4{mO`M~$#m8rA>]0?!B$J8gTXstC_6^N4))u' );
define( 'SECURE_AUTH_KEY',  'Yf?K_ /gRxX_u!g<#J%:|%ci%&D[>,%Ij4V!bt&*w)yF/@@T;ZVpm:OgD;46(Z;x' );
define( 'LOGGED_IN_KEY',    'aF:;>DJnd/p| <0ls.{=:ttA+kiZbj@04h.&2L3=o^)_K/QK|.3L9c`@F/13HT^I' );
define( 'NONCE_KEY',        'JM-@(sia8Ym5,{,g#t@G>?:WU5zdAO/x<; pbLW-z6);~->*`ZSy$e6?NT^`+om,' );
define( 'AUTH_SALT',        '$96BbAJ:A>j(15kNx-J]/N{@SZbzfs59aioH!AW;Jll0femiG~(?VVf0b Q,/h?|' );
define( 'SECURE_AUTH_SALT', '^OLUe0?Qvag5Vqm}v?L{6r>(Ek.Lv3~8u({Fn.n~?&.wUDWNs_$/];[%S/o+zK)+' );
define( 'LOGGED_IN_SALT',   'TlD94J=H,Ldg}@NbCqMS5e4}cBvyHgPt81i5Jgj)Ja!@XCB[6e4FUAMqWB*pjdN4' );
define( 'NONCE_SALT',       'z3@4isS7^lvcVwR-V FD]F{#eU;&8No%iFc<@s/svmJrgClS,lHRZCd-;i!t+.j)' );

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
