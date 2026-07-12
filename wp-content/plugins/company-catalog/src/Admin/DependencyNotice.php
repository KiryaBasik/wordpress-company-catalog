<?php
/**
 * ACF dependency notice.
 *
 * @package CompanyCatalog
 */

namespace CompanyCatalog\Admin;

use CompanyCatalog\PostTypes\CompanyPostType;

/**
 * Displays an admin notice when ACF is unavailable.
 */
final class DependencyNotice {

    /**
     * Render the dependency notice.
     *
     * @return void
     */
    public static function render(): void {
        if ( function_exists( 'acf_add_local_field_group' ) ) {
            return;
        }

        $screen = get_current_screen();

        if ( ! $screen || CompanyPostType::POST_TYPE !== $screen->post_type ) {
            return;
        }

        $message = sprintf(
            /* translators: %s: plugin name. */
            __( 'Для полей каталога установите и активируйте плагин %s.', 'company-catalog' ),
            '<strong>Advanced Custom Fields</strong>'
        );

        printf(
            '<div class="notice notice-warning"><p>%s</p></div>',
            wp_kses( $message, array( 'strong' => array() ) )
        );
    }
}
