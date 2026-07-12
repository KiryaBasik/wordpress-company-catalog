<?php
/**
 * Theme helper functions.
 *
 * @package CompanyDirectory
 */

/**
 * Read a sanitized catalog filter value.
 *
 * @param string $key Query parameter.
 * @return string
 */
function company_directory_get_filter_value( string $key ): string {
    // This is a read-only public archive filter, so no nonce is required.
    if ( ! isset( $_GET[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        return '';
    }

    return sanitize_title( wp_unslash( $_GET[ $key ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
}

/**
 * Get a company ACF field with a fallback value.
 *
 * @param string $field_name ACF field name.
 * @param int    $post_id    Post ID.
 * @param mixed  $fallback   Fallback value.
 * @return mixed
 */
function company_directory_get_field( string $field_name, int $post_id, $fallback = '' ) {
    if ( function_exists( 'get_field' ) ) {
        $value = get_field( $field_name, $post_id );

        if ( null !== $value && false !== $value && '' !== $value ) {
            return $value;
        }
    }

    return $fallback;
}

/**
 * Return the company description.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function company_directory_get_company_description( int $post_id ): string {
    $fallback = has_excerpt( $post_id ) ? get_the_excerpt( $post_id ) : '';

    return (string) company_directory_get_field( 'company_description', $post_id, $fallback );
}

/**
 * Return the company website.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function company_directory_get_company_website( int $post_id ): string {
    return (string) company_directory_get_field( 'company_website', $post_id, '' );
}

/**
 * Return the company logo attachment ID.
 *
 * @param int $post_id Post ID.
 * @return int
 */
function company_directory_get_company_logo_id( int $post_id ): int {
    $fallback = get_post_thumbnail_id( $post_id );
    $logo_id  = company_directory_get_field( 'company_logo', $post_id, $fallback );

    return absint( $logo_id );
}
