<?php
/**
 * Company archive filtering.
 *
 * @package CompanyCatalog
 */

namespace CompanyCatalog\Query;

use CompanyCatalog\PostTypes\CompanyPostType;
use CompanyCatalog\Taxonomies\CompanyTaxonomies;
use WP_Query;

/**
 * Applies public archive filters to the main query.
 */
final class CompanyArchiveQuery {

    /**
     * Filter the company archive.
     *
     * @param WP_Query $query Current query.
     * @return void
     */
    public static function filter( WP_Query $query ): void {
        if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( CompanyPostType::POST_TYPE ) ) {
            return;
        }

        $query->set( 'posts_per_page', 9 );
        $query->set( 'orderby', 'title' );
        $query->set( 'order', 'ASC' );

        $tax_query = array();

        $country = self::get_filter_value( 'country' );

        if ( '' !== $country ) {
            $tax_query[] = array(
                'taxonomy' => CompanyTaxonomies::COUNTRY,
                'field'    => 'slug',
                'terms'    => $country,
            );
        }

        $activity = self::get_filter_value( 'activity' );

        if ( '' !== $activity ) {
            $tax_query[] = array(
                'taxonomy' => CompanyTaxonomies::ACTIVITY,
                'field'    => 'slug',
                'terms'    => $activity,
            );
        }

        if ( $tax_query ) {
            if ( 1 < count( $tax_query ) ) {
                $tax_query['relation'] = 'AND';
            }

            $query->set( 'tax_query', $tax_query );
        }
    }

    /**
     * Read and sanitize a public filter value.
     *
     * @param string $key Query string key.
     * @return string
     */
    private static function get_filter_value( string $key ): string {
        // This is a read-only public archive filter, so no nonce is required.
        if ( ! isset( $_GET[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            return '';
        }

        return sanitize_title( wp_unslash( $_GET[ $key ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    }
}
