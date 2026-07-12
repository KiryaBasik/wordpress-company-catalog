<?php
/**
 * Main plugin bootstrap.
 *
 * @package CompanyCatalog
 */

namespace CompanyCatalog;

use CompanyCatalog\Admin\DependencyNotice;
use CompanyCatalog\Fields\CompanyFields;
use CompanyCatalog\PostTypes\CompanyPostType;
use CompanyCatalog\Query\CompanyArchiveQuery;
use CompanyCatalog\Taxonomies\CompanyTaxonomies;

/**
 * Coordinates plugin modules.
 */
final class Plugin {

    /**
     * Plugin instance.
     *
     * @var Plugin|null
     */
    private static ?Plugin $instance = null;

    /**
     * Whether hooks were registered.
     *
     * @var bool
     */
    private bool $booted = false;

    /**
     * Get the plugin instance.
     *
     * @return Plugin
     */
    public static function instance(): Plugin {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Register plugin hooks.
     *
     * @return void
     */
    public function boot(): void {
        if ( $this->booted ) {
            return;
        }

        $this->booted = true;

        add_action( 'plugins_loaded', array( $this, 'load_textdomain' ) );
        add_action( 'init', array( CompanyTaxonomies::class, 'register' ), 9 );
        add_action( 'init', array( CompanyPostType::class, 'register' ), 10 );
        add_action( 'acf/init', array( CompanyFields::class, 'register' ) );
        add_action( 'admin_notices', array( DependencyNotice::class, 'render' ) );
        add_action( 'pre_get_posts', array( CompanyArchiveQuery::class, 'filter' ) );
    }

    /**
     * Load translations.
     *
     * @return void
     */
    public function load_textdomain(): void {
        load_plugin_textdomain(
            'company-catalog',
            false,
            dirname( plugin_basename( COMPANY_CATALOG_FILE ) ) . '/languages'
        );
    }

    /**
     * Activation callback.
     *
     * @return void
     */
    public static function activate(): void {
        CompanyTaxonomies::register();
        CompanyPostType::register();
        flush_rewrite_rules();
    }

    /**
     * Deactivation callback.
     *
     * @return void
     */
    public static function deactivate(): void {
        flush_rewrite_rules();
    }

    /**
     * Prevent direct construction.
     */
    private function __construct() {
    }
}
