<?php
/**
 * Site header.
 *
 * @package CompanyDirectory
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#primary">
    <?php esc_html_e( 'Перейти к содержимому', 'company-directory' ); ?>
</a>

<header class="site-header">
    <div class="container site-header__inner">
        <a class="site-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
            <span class="site-brand__dot" aria-hidden="true"></span>
            <span class="site-brand__text"><?php bloginfo( 'name' ); ?></span>
        </a>

        <nav class="site-navigation" aria-label="<?php esc_attr_e( 'Основное меню', 'company-directory' ); ?>">
            <?php
            if ( has_nav_menu( 'primary' ) ) {
                wp_nav_menu(
                    array(
                        'theme_location' => 'primary',
                        'container'      => false,
                        'menu_class'     => 'site-navigation__list',
                        'fallback_cb'    => false,
                    )
                );
            } else {
                ?>
                <a href="<?php echo esc_url( get_post_type_archive_link( 'company' ) ?: home_url( '/companies/' ) ); ?>">
                    <?php esc_html_e( 'Каталог', 'company-directory' ); ?>
                </a>
                <?php
            }
            ?>
        </nav>
    </div>
</header>
