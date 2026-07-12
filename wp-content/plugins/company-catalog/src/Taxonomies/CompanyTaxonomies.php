<?php
/**
 * Company taxonomy registration.
 *
 * @package CompanyCatalog
 */

namespace CompanyCatalog\Taxonomies;

use CompanyCatalog\PostTypes\CompanyPostType;

/**
 * Registers company taxonomies.
 */
final class CompanyTaxonomies {

    /**
     * Country taxonomy key.
     */
    public const COUNTRY = 'company_country';

    /**
     * Activity taxonomy key.
     */
    public const ACTIVITY = 'company_activity';

    /**
     * Register all company taxonomies.
     *
     * @return void
     */
    public static function register(): void {
        self::register_country();
        self::register_activity();
    }

    /**
     * Register the country taxonomy.
     *
     * @return void
     */
    private static function register_country(): void {
        $labels = array(
            'name'              => _x( 'Страны', 'Taxonomy general name', 'company-catalog' ),
            'singular_name'     => _x( 'Страна', 'Taxonomy singular name', 'company-catalog' ),
            'search_items'      => __( 'Найти страны', 'company-catalog' ),
            'all_items'         => __( 'Все страны', 'company-catalog' ),
            'parent_item'       => __( 'Родительская страна', 'company-catalog' ),
            'parent_item_colon' => __( 'Родительская страна:', 'company-catalog' ),
            'edit_item'         => __( 'Редактировать страну', 'company-catalog' ),
            'update_item'       => __( 'Обновить страну', 'company-catalog' ),
            'add_new_item'      => __( 'Добавить страну', 'company-catalog' ),
            'new_item_name'     => __( 'Название новой страны', 'company-catalog' ),
            'menu_name'         => __( 'Страны', 'company-catalog' ),
        );

        register_taxonomy(
            self::COUNTRY,
            array( CompanyPostType::POST_TYPE ),
            array(
                'labels'            => $labels,
                'public'            => true,
                'hierarchical'      => true,
                'show_in_rest'      => true,
                'show_admin_column' => true,
                'rewrite'           => array(
                    'slug'       => 'company-country',
                    'with_front' => false,
                ),
            )
        );
    }

    /**
     * Register the activity taxonomy.
     *
     * @return void
     */
    private static function register_activity(): void {
        $labels = array(
            'name'                       => _x( 'Виды деятельности', 'Taxonomy general name', 'company-catalog' ),
            'singular_name'              => _x( 'Вид деятельности', 'Taxonomy singular name', 'company-catalog' ),
            'search_items'               => __( 'Найти виды деятельности', 'company-catalog' ),
            'popular_items'              => __( 'Популярные виды деятельности', 'company-catalog' ),
            'all_items'                  => __( 'Все виды деятельности', 'company-catalog' ),
            'edit_item'                  => __( 'Редактировать вид деятельности', 'company-catalog' ),
            'update_item'                => __( 'Обновить вид деятельности', 'company-catalog' ),
            'add_new_item'               => __( 'Добавить вид деятельности', 'company-catalog' ),
            'new_item_name'              => __( 'Название нового вида деятельности', 'company-catalog' ),
            'separate_items_with_commas' => __( 'Разделяйте виды деятельности запятыми', 'company-catalog' ),
            'add_or_remove_items'        => __( 'Добавить или удалить виды деятельности', 'company-catalog' ),
            'choose_from_most_used'      => __( 'Выбрать из часто используемых', 'company-catalog' ),
            'menu_name'                  => __( 'Виды деятельности', 'company-catalog' ),
        );

        register_taxonomy(
            self::ACTIVITY,
            array( CompanyPostType::POST_TYPE ),
            array(
                'labels'            => $labels,
                'public'            => true,
                'hierarchical'      => false,
                'show_in_rest'      => true,
                'show_admin_column' => true,
                'rewrite'           => array(
                    'slug'       => 'company-activity',
                    'with_front' => false,
                ),
            )
        );
    }
}
