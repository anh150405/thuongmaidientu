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
define( 'DB_NAME', 'thuongmaidientu1' );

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
define( 'AUTH_KEY',         'xch=)my,XIdNHFA}J*XWcjv*inU;]/85UP!-FaDZ,xz(U,<(JE<Cpx3aW7%kbE.q' );
define( 'SECURE_AUTH_KEY',  'W%Q^qC|(I{Qs6-G,d2k3LBc~)FS>QWN]d&GP=f}F0vyYEKR!L{&Zo9s`([Gen4;v' );
define( 'LOGGED_IN_KEY',    '}`b9#{ KA4F{OBT<!f.9Qxn !Ea_9ze=+J,yESEd^Zt/g$5Ju^W$O87=`2eoh#Yn' );
define( 'NONCE_KEY',        '4TDa q&]nM>V.?{/#5dqc5MEJ}/kX.n`u9[__{19 _=`qb<*Ra&AVCUod`;+S7K ' );
define( 'AUTH_SALT',        'o{dbe Gq5ZZUG$VdK(K%7a_A<-IF+W{|k-Y`IfvKXah14ZyMfyk(2aP9s+n]X7PD' );
define( 'SECURE_AUTH_SALT', 'uld&@huhq6@R)<6F7M?n^!.+j1x?()k~;#uI_F$:[wzf5&0T7:8.4xj<J{7NF9^]' );
define( 'LOGGED_IN_SALT',   'c32dvy8:?k!$6=LZU7#-A9OOP~+uU_O`.h}nnulM]WE3zuzt>]N<i5#gG!a2ldKG' );
define( 'NONCE_SALT',       '}mR_$Z)<W[VaG,ssT~&d+uk)A{!2$0q%>frRdGKx`SD>ID]36HS)U$ntE+1,7a4N' );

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
