<?php
define('WP_CACHE', true);
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define('DB_NAME', 'u1599488_haba');

/** Database username */
define('DB_USER', 'root');

/** Database password */
define('DB_PASSWORD', '');

/** Database hostname */
define('DB_HOST', 'localhost');

/** Database charset to use in creating database tables. */
define('DB_CHARSET', 'utf8mb4');

/** The database collate type. Don't change this if in doubt. */
define('DB_COLLATE', '');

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
define('AUTH_KEY',         'map0p8feat5od0cupw2xi25t3bbbusf2mcatyft4x2rzdiymmd5hultvdgavarwi');
define('SECURE_AUTH_KEY',  '0wyftk5gfb2ein8gyqe49qahwvncxhqz8s33dsdwzybzsoeva5dristfj4mpldc9');
define('LOGGED_IN_KEY',    'msud1hsth7g5nqem1z6zrionvxornt4mufjgm8bcb7gyxmtu6yd9xkcjzvignccq');
define('NONCE_KEY',        'xtr7crqdqchorij1biqeozucoz3bxvbchmqbouh9rhp4molu089gff3usrqzh9v9');
define('AUTH_SALT',        'ui4kiunbugysjdn19rtrzghhrvpsjsqgnzmzrbbggcvuqucx60iwwnbamya2pmf6');
define('SECURE_AUTH_SALT', 'ijaszotul3klnqizq2bl66tgv9piuqobyt9le4iqljh6uxwhoolgaddlddpiosyn');
define('LOGGED_IN_SALT',   'mzk8yrgk9dvr0qnchkbwxasbnjgcrfuxa4iqtcr4gqeotoxre0x1emmwjlzwqrja');
define('NONCE_SALT',       'guldvtsoyzqplwavuznbzcecwme3drdhqxiecro0uklb7r0gvhfgqrecmsk7pkcb');


define('WP_HOME', 'http://localhost/habastatistik/');
define('WP_SITEURL', 'http://localhost/habastatistik/');
/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'haba_';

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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
define('WP_DEBUG', false);

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if (! defined('ABSPATH')) {
	define('ABSPATH', __DIR__ . '/');
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
