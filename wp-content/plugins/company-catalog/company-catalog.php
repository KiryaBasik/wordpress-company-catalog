<?php
/**
 * Plugin Name:       Company Catalog
 * Plugin URI:        https://example.com/
 * Description:       Registers companies, company taxonomies, ACF fields, and archive filtering.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Author:            Kirill
 * Text Domain:       company-catalog
 * Domain Path:       /languages
 *
 * @package CompanyCatalog
 */

defined( 'ABSPATH' ) || exit;

define( 'COMPANY_CATALOG_VERSION', '1.0.0' );
define( 'COMPANY_CATALOG_FILE', __FILE__ );
define( 'COMPANY_CATALOG_PATH', plugin_dir_path( __FILE__ ) );
define( 'COMPANY_CATALOG_URL', plugin_dir_url( __FILE__ ) );

require_once COMPANY_CATALOG_PATH . 'src/Autoloader.php';

CompanyCatalog\Autoloader::register();

CompanyCatalog\Plugin::instance()->boot();

register_activation_hook( __FILE__, array( CompanyCatalog\Plugin::class, 'activate' ) );
register_deactivation_hook( __FILE__, array( CompanyCatalog\Plugin::class, 'deactivate' ) );
