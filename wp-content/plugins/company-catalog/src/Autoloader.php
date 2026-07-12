<?php
/**
 * Lightweight namespace autoloader.
 *
 * @package CompanyCatalog
 */

namespace CompanyCatalog;

/**
 * Autoloads classes from the plugin src directory.
 */
final class Autoloader {

    /**
     * Register the autoloader.
     *
     * @return void
     */
    public static function register(): void {
        spl_autoload_register( array( self::class, 'autoload' ) );
    }

    /**
     * Load a class from the CompanyCatalog namespace.
     *
     * @param string $class Fully qualified class name.
     * @return void
     */
    private static function autoload( string $class ): void {
        $prefix = __NAMESPACE__ . '\\';

        if ( 0 !== strpos( $class, $prefix ) ) {
            return;
        }

        $relative_class = substr( $class, strlen( $prefix ) );
        $file           = __DIR__ . '/' . str_replace( '\\', '/', $relative_class ) . '.php';

        if ( is_readable( $file ) ) {
            require_once $file;
        }
    }
}
