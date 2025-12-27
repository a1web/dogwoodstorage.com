<?php
// ** MySQL settings ** //
define('DB_NAME', 'db18343_wp');    // The name of the database
define('DB_USER', 'purecreate');     // Your MySQL username
define('DB_PASSWORD', 'clarity7'); // ...and password
define('DB_HOST', $_ENV{DATABASE_SERVER});    // 99% chance you won't need to change this value
define('DB_CHARSET', 'utf8');
define('DB_COLLATE', '');

// Change each KEY to a different unique phrase.  You won't have to remember the phrases later,
// so make them long and complicated.  You can visit http://api.wordpress.org/secret-key/1.1/
// to get keys generated for you, or just make something up.  Each key should have a different phrase.
define('AUTH_KEY', 'NErR5RQT 4jyWaQSy ac7wriSa lZUFC3Lc dmCEic6y'); // Change this to a unique phrase.
define('SECURE_AUTH_KEY', 'B4GAqifZ mB53cuIf oyunFs1V dyPfLUn2 oh4OYKBB'); // Change this to a unique phrase.
define('LOGGED_IN_KEY', '2rxOcoFc SSubAhpA pv1EQEdx CCOngCqZ AG2sPlHG'); // Change this to a unique phrase.

// You can have multiple installations in one database if you give each a unique prefix
$table_prefix  = 'wp_dogwoodstorage_';   // Only numbers, letters, and underscores please!

// Change this to localize WordPress.  A corresponding MO file for the
// chosen language must be installed to wp-content/languages.
// For example, install de.mo to wp-content/languages and set WPLANG to 'de'
// to enable German language support.
define ('WPLANG', '');

/* That's all, stop editing! Happy blogging. */

if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');
require_once(ABSPATH . 'wp-settings.php');
?>
