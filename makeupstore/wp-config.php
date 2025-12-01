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
define( 'DB_NAME', 'bd_makeupstore' );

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
define( 'AUTH_KEY',         '=I@zksC=(]G1~fUK}:1:tGPK=6stSMdCSaQy-c`#K=;-Rw)r8:<@<#m9Ov3<saDd' );
define( 'SECURE_AUTH_KEY',  'R4y =QOs^EX~HM&Ot .5(@Roq*fEvMk.%(fyZ*x4jZ*-5vc-9U[W6VHT[paZ1<n1' );
define( 'LOGGED_IN_KEY',    '$]Dn_}uI% ~%mc{e.= i+yp[wm4DJ_L(6KXV{kik)K};AOW.Z RF?`W*q3Y;V#^}' );
define( 'NONCE_KEY',        'BdNVk%BxLC7+h{=LI<-,=&^5:W.;lfbv6n;g<Lsa%35)!#V/|+i4St,8W|W`ukC8' );
define( 'AUTH_SALT',        'ogT<6XUs>6`^! M/4|>lC0E<9m}bhmc&):k[,d,lICuyE6s=JraM<Ed3^ABT{W&-' );
define( 'SECURE_AUTH_SALT', 'C7,d8S+P7*qriOQ!2HnJKBM-R]UPmL=@)-d-.<qrkG.)FE[8jrU)VygP0<Jc+` _' );
define( 'LOGGED_IN_SALT',   'CqLgLWScMqC:A$yk]l^JG8r8l?#%+zCO~2Rp6>TIA|{:@8Cvmt0$u4B,xrcGRQ/L' );
define( 'NONCE_SALT',       '|.P]]EUIa5y]J@mxVVkkMb])RLLuAjHP7i)UZnjE~gL?KO)9%@@L!utRB$Vl>+5U' );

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
$table_prefix = 'makebd_';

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
