<?php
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
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          '8L.I#QUzlI_#[N571X-!D`U&boM@<T)g5K%p:&/q8zO1}N1IkZ20aV-.7=c_W$$.' );
define( 'SECURE_AUTH_KEY',   'u>A/t/=LgPiymrXgczw7wkKozQQ2%*`=3o_:^R6V5$U$CNQm+yB+mkI>D7J.<Kr#' );
define( 'LOGGED_IN_KEY',     'i 2SWi-)R?G>FG92dlpusgy#DZPmGKFSLCG?L+rpXduq*{v/lV8pDpr(r$z6;8[H' );
define( 'NONCE_KEY',         'U(X:H[ft<,h,=*)G#kgrgL9^Vx5~79|,@C@@0x^.V@g^?uTjbi!Mka3~yt*AMNH$' );
define( 'AUTH_SALT',         '0(F,>:={m H0/C+P}:Y4qtlvB#4*_Z0ukV^DC]1kHDPT{HC4}`2Y4@.,aARqujGl' );
define( 'SECURE_AUTH_SALT',  'heco3f]sNeor$A1s:FTKA5%Yp(b=waJj4X}o@4XZlAb](*}MMY.w))r2=|Ag:[_y' );
define( 'LOGGED_IN_SALT',    'oT(kQ9o;NO8wTwbg&dii-zi?}#}1SD}>{Sc5];|,l%,9gyS)!X0|6hfd+xh%Tp?-' );
define( 'NONCE_SALT',        '8O8:dr@/D-z!},m8J{URj/z-{`eA50.!R&pT#X36E41sP7%n~P?wDP1X)fd(LpA$' );
define( 'WP_CACHE_KEY_SALT', 'Ge!ynD}AM8%W##%E:pgA 7eAq4M%S/hbAn-k5@HGPRRk04d$`Z*ft*L>g50Ua8@%' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
