<?php
/**
 * ACF field registration.
 *
 * @package CompanyCatalog
 */

namespace CompanyCatalog\Fields;

use CompanyCatalog\PostTypes\CompanyPostType;

/**
 * Registers the company field group in PHP.
 */
final class CompanyFields {

    /**
     * Register fields when ACF is available.
     *
     * @return void
     */
    public static function register(): void {
        if ( ! function_exists( 'acf_add_local_field_group' ) ) {
            return;
        }

        acf_add_local_field_group(
            array(
                'key'                   => 'group_company_details',
                'title'                 => __( 'Данные компании', 'company-catalog' ),
                'fields'                => array(
                    array(
                        'key'           => 'field_company_logo',
                        'label'         => __( 'Логотип', 'company-catalog' ),
                        'name'          => 'company_logo',
                        'type'          => 'image',
                        'instructions'  => __( 'Загрузите логотип компании.', 'company-catalog' ),
                        'required'      => 0,
                        'return_format' => 'id',
                        'preview_size'  => 'medium',
                        'library'       => 'all',
                        'mime_types'    => 'jpg,jpeg,png,webp',
                    ),
                    array(
                        'key'          => 'field_company_description',
                        'label'        => __( 'Описание', 'company-catalog' ),
                        'name'         => 'company_description',
                        'type'         => 'textarea',
                        'instructions' => __( 'Кратко расскажите о компании.', 'company-catalog' ),
                        'required'     => 1,
                        'rows'         => 5,
                        'new_lines'    => 'wpautop',
                    ),
                    array(
                        'key'          => 'field_company_website',
                        'label'        => __( 'Официальный сайт', 'company-catalog' ),
                        'name'         => 'company_website',
                        'type'         => 'url',
                        'instructions' => __( 'Укажите полный URL, включая https://.', 'company-catalog' ),
                        'required'     => 1,
                        'placeholder'  => 'https://example.com',
                    ),
                ),
                'location'              => array(
                    array(
                        array(
                            'param'    => 'post_type',
                            'operator' => '==',
                            'value'    => CompanyPostType::POST_TYPE,
                        ),
                    ),
                ),
                'position'              => 'normal',
                'style'                 => 'default',
                'label_placement'       => 'top',
                'instruction_placement' => 'label',
                'active'                => true,
                'show_in_rest'          => 1,
            )
        );
    }
}
