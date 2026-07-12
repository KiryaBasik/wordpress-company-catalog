<?php
/**
 * Theme setup.
 *
 * @package CompanyDirectory
 */

/**
 * Configure theme supports and menus.
 *
 * @return void
 */
function company_directory_setup(): void {
    load_theme_textdomain( 'company-directory', get_template_directory() . '/languages' );

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        )
    );

    register_nav_menus(
        array(
            'primary' => __( 'Основное меню', 'company-directory' ),
        )
    );
}
add_action( 'after_setup_theme', 'company_directory_setup' );

/**
 * Set a sensible content width.
 *
 * @return void
 */
function company_directory_content_width(): void {
    $GLOBALS['content_width'] = 1200;
}
add_action( 'after_setup_theme', 'company_directory_content_width', 0 );
