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
define( 'DB_NAME', 'iezwjgxm_wp321' );

/** Database username */
define( 'DB_USER', 'iezwjgxm_wp321' );

/** Database password */
define( 'DB_PASSWORD', 'SMp9[]246y' );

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
define( 'AUTH_KEY',         'hhoozggcysd2ev9xhdwtrj2pwfqmgim5zyjeffoywmnxmg7gdgagn9ppw7yzqgyu' );
define( 'SECURE_AUTH_KEY',  'yymtvn6q0deo9srdtxlclosu9hck9y1h1abukawogzawyf0cmqxvcdzai9nvgiu6' );
define( 'LOGGED_IN_KEY',    'wnfqoxs42vmsk7afvdtgfabbhkclufcjj5ulhgmvghndq2bzua7z3vxj57i0mjkf' );
define( 'NONCE_KEY',        '3l4vznyq0rhppehzbfo02k38w0goqexuamodzv2k6vymo7ggpomii9ynno0n1zol' );
define( 'AUTH_SALT',        'hjk9nem3076dcenkj3j7l6gzdkdhi72xfd3nu2cg6kfvwwtyou3ispsmnahoflh1' );
define( 'SECURE_AUTH_SALT', 'ooozfuqtjaekokoisjqxhrsd5sqvei8m9btx6lqmoh7ahigv9krtsfjd7dj9xmmv' );
define( 'LOGGED_IN_SALT',   'edxj9whh7bsqwolrws4zpv3tnfmlkcwjepvis4mnm0bgj7xb3ztobpqc5ihengfa' );
define( 'NONCE_SALT',       '7redioqxzrj8tnz09jzrtoilbgu3x9zamgkj3ggch3y4vmwdpyachzswo7twvnkv' );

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
$table_prefix = 'wplw_';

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
