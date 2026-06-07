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
define( 'DB_NAME', 'medlearn' );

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
define( 'AUTH_KEY',         'Qe25J>;@dg_j3r8Trrf2Wz?+@l8^|!~Zk)@#exu[W2;Bhf=/w?%#%F3Fr}`H})w ' );
define( 'SECURE_AUTH_KEY',  '(%-2)#~Lx|koiNi=G+_ip}=GPfgi0b.<TP?MR/hEeNdi*kG?#|~Vyn#V:0M0w_i/' );
define( 'LOGGED_IN_KEY',    'z2z7jn5?&n+{IqQ#$cx5-v,KSHu;DFil%h_F!rg]T-o%ds4?+zQ5?d]u=mKBd*>2' );
define( 'NONCE_KEY',        '>%?qcc]]8b>bp?=<+P-$yTS0W*U!~Acc,xg5  ]S;rFI0ii_AW|$u0y&L*Jk{ Y{' );
define( 'AUTH_SALT',        'L!4N^C /*HpAxWX}_]c{-p57bW<3f{C)!v1V~l3thDQKPO{Lhs@=?A-lcxN3=buh' );
define( 'SECURE_AUTH_SALT', 'aN5#hc2F1aOH} 1A}4$XARt,A5:aU5#7AE;/o<02Vm<P%[o|#gOY=Y&*YQJ+*O]~' );
define( 'LOGGED_IN_SALT',   'f4_CXip(nyN=!p*R>w,0E+e$wD-,#`#Z=&NeHs`1^>#UR? ::(T}KZ,=:M(mXjx!' );
define( 'NONCE_SALT',       'wM,faA%+2>ONh?9Q*B_?#}_8IX`Tdp`;*%5/p5dER??io-Y,SzS+uETq)Gg><EpQ' );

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
