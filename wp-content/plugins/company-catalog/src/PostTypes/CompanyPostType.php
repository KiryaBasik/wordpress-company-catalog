<?php
/**
 * Company post type registration.
 *
 * @package CompanyCatalog
 */

namespace CompanyCatalog\PostTypes;

/**
 * Registers the company custom post type.
 */
final class CompanyPostType {

    /**
     * Post type key.
     */
    public const POST_TYPE = 'company';

    /**
     * Register the post type.
     *
     * @return void
     */
    public static function register(): void {
        $labels = array(
            'name'                     => _x( 'Компании', 'Post type general name', 'company-catalog' ),
            'singular_name'            => _x( 'Компания', 'Post type singular name', 'company-catalog' ),
            'menu_name'                => _x( 'Компании', 'Admin menu text', 'company-catalog' ),
            'name_admin_bar'           => _x( 'Компания', 'Add New on toolbar', 'company-catalog' ),
            'add_new'                  => __( 'Добавить', 'company-catalog' ),
            'add_new_item'             => __( 'Добавить компанию', 'company-catalog' ),
            'new_item'                 => __( 'Новая компания', 'company-catalog' ),
            'edit_item'                => __( 'Редактировать компанию', 'company-catalog' ),
            'view_item'                => __( 'Посмотреть компанию', 'company-catalog' ),
            'all_items'                => __( 'Все компании', 'company-catalog' ),
            'search_items'             => __( 'Найти компании', 'company-catalog' ),
            'not_found'                => __( 'Компании не найдены.', 'company-catalog' ),
            'not_found_in_trash'       => __( 'В корзине компаний нет.', 'company-catalog' ),
            'featured_image'           => __( 'Логотип компании', 'company-catalog' ),
            'set_featured_image'       => __( 'Установить логотип', 'company-catalog' ),
            'remove_featured_image'    => __( 'Удалить логотип', 'company-catalog' ),
            'use_featured_image'       => __( 'Использовать как логотип', 'company-catalog' ),
            'archives'                 => __( 'Каталог компаний', 'company-catalog' ),
            'filter_items_list'        => __( 'Фильтровать список компаний', 'company-catalog' ),
            'items_list_navigation'    => __( 'Навигация по компаниям', 'company-catalog' ),
            'items_list'               => __( 'Список компаний', 'company-catalog' ),
        );

        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'show_in_rest'       => true,
            'menu_icon'          => 'dashicons-building',
            'has_archive'        => 'companies',
            'rewrite'            => array(
                'slug'       => 'companies',
                'with_front' => false,
            ),
            'supports'           => array( 'title', 'excerpt', 'thumbnail' ),
            'taxonomies'         => array( 'company_country', 'company_activity' ),
            'hierarchical'       => false,
            'exclude_from_search' => false,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => true,
            'capability_type'    => 'post',
            'map_meta_cap'       => true,
        );

        register_post_type( self::POST_TYPE, $args );
    }
}
