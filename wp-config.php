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
define( 'DB_NAME', 'commerce' );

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
define( 'AUTH_KEY',         'xS&P^96=P~g,j[sctLDJ@;GR*BH,%%2eb:`Po=AMQBqtUW+?&/aKAr.|]4sTh|*/' );
define( 'SECURE_AUTH_KEY',  '{0kPh=EEj%PUh%c<Y[;Or)N(Lp}AhtY@W!(i9{fetlu=-sodiq(.AqWm$`!qQeC=' );
define( 'LOGGED_IN_KEY',    '{gm:Q)QYAZnW))iKM$a6SRm|^;FyKV,4HfVZ/2tgfo,j18UZT1YeHwx3?>ID70nx' );
define( 'NONCE_KEY',        'Z.hV,s/GS>87$DHH7EuC~::kyK0FE^Fl^9=v,d?dQJv2.A==s%}clgP-H`?WyZ^4' );
define( 'AUTH_SALT',        '|>M2wC55zziVs54/BTDXx--KJd.`83=mU]h5|Kh:EcycDp*<pq3q<m0(1m{E?UYN' );
define( 'SECURE_AUTH_SALT', 'BBPYXez1YlHl+0~q19u,{&/wHX[kxwz*mPQ7/3QM]y}dFsFn*7xCBgTOMdy``#8x' );
define( 'LOGGED_IN_SALT',   'KI}29*&xhKBYfx5n&y<-/ZxVv(yjsR9zs6[(cuP6g8QwN%QjJ4d{i f&GoR<RL]A' );
define( 'NONCE_SALT',       '2sTL(EhyEDL*2WF(A]7T ~6CU;%P/sX@4okD{qgeA0!F1VO#LJ=+&[BA*g-,&p6D' );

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
