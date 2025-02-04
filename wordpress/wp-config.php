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
define( 'DB_NAME', 'kenkai' );

/** Database username */
define( 'DB_USER', 'pinnacle' );

/** Database password */
define( 'DB_PASSWORD', 'pinnacle' );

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
define( 'AUTH_KEY',         'Z72Sf1K`{S] PM3,j/YwX-/6ukl0ddng2tER3zGjh3>u&}v+Ar=NTi{jibLFE5fU' );
define( 'SECURE_AUTH_KEY',  '4%Z~W?gP%1AY9lLdS!05JTtW5L#1oL2>i3aO`gZl1W+-llpS}J%:X/c:;jlVN9;C' );
define( 'LOGGED_IN_KEY',    'Gl{Te=u+^?nzX(jx^r ^:^OM_s70b2q*%&x,7v8(-_jLh}U1*[mWQ rvO(cPW/)i' );
define( 'NONCE_KEY',        'r2xD`~2&Z&S_d+eJv`,3,, { 0S5[{@qQ|<w9}r-lk6SrdmB]U7~hdBJ5s6E1(b@' );
define( 'AUTH_SALT',        'knx7%+ylrQO3v5 <GFQ48RNv|?s KCoe?;FpV3d%>1-OiIv1%%`3D1R>)c,7 g^x' );
define( 'SECURE_AUTH_SALT', 'oN&P^w]*Sgj,PoLpLPy1FM)>tx8BV}n| bmw0:wH-=eZGY*_.Be)zZiH7i-6Fl6E' );
define( 'LOGGED_IN_SALT',   'pT`Auc8mM!B{$&*eVA@0T$+d&*Z`S94~Xg3D;YSQcOw1>@{$tM`i{${T8[w0+}o5' );
define( 'NONCE_SALT',       '[o(kAk JzPj~P ETz5~!ce5qG5:V5J`ts6TrsC0u,V$#efv1PiQ4)1o,$&kts ,]' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'kenkai_';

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
