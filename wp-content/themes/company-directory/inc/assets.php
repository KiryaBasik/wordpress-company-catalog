<?php
/**
 * Theme asset loading.
 *
 * @package CompanyDirectory
 */

/**
 * Enqueue Vite development or production assets.
 *
 * @return void
 */
function company_directory_enqueue_assets(): void {
    $theme_version = wp_get_theme()->get( 'Version' );
    $dev_server    = defined( 'COMPANY_DIRECTORY_VITE_DEV_SERVER' )
        ? untrailingslashit( COMPANY_DIRECTORY_VITE_DEV_SERVER )
        : '';

    if ( $dev_server ) {
        wp_enqueue_script(
            'company-directory-vite-client',
            $dev_server . '/@vite/client',
            array(),
            null,
            false
        );

        wp_enqueue_script(
            'company-directory-app',
            $dev_server . '/resources/js/app.js',
            array(),
            null,
            true
        );

        return;
    }

    $manifest_path = get_template_directory() . '/assets/dist/.vite/manifest.json';

    if ( ! is_readable( $manifest_path ) ) {
        return;
    }

    $manifest = wp_json_file_decode(
        $manifest_path,
        array(
            'associative' => true,
        )
    );
    $manifest = is_array( $manifest ) ? $manifest : array();
    $entry    = $manifest['resources/js/app.js'] ?? array();

    if ( empty( $entry['file'] ) ) {
        return;
    }

    if ( ! empty( $entry['css'] ) && is_array( $entry['css'] ) ) {
        foreach ( $entry['css'] as $index => $css_file ) {
            wp_enqueue_style(
                'company-directory-app-' . $index,
                get_template_directory_uri() . '/assets/dist/' . ltrim( $css_file, '/' ),
                array(),
                $theme_version
            );
        }
    }

    wp_enqueue_script(
        'company-directory-app',
        get_template_directory_uri() . '/assets/dist/' . ltrim( $entry['file'], '/' ),
        array(),
        $theme_version,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'company_directory_enqueue_assets' );

/**
 * Add type=module to Vite scripts.
 *
 * @param string $tag    Script HTML.
 * @param string $handle Registered script handle.
 * @param string $src    Script URL.
 * @return string
 */
function company_directory_script_module_tag( string $tag, string $handle, string $src ): string {
    $module_handles = array(
        'company-directory-vite-client',
        'company-directory-app',
    );

    if ( ! in_array( $handle, $module_handles, true ) ) {
        return $tag;
    }

    return sprintf(
        '<script type="module" src="%s"></script>',
        esc_url( $src )
    );
}
add_filter( 'script_loader_tag', 'company_directory_script_module_tag', 10, 3 );
