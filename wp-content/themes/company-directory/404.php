<?php
/**
 * 404 template.
 *
 * @package CompanyDirectory
 */

get_header();
?>

<main id="primary" class="site-main">
    <section class="catalog-section">
        <div class="container catalog-empty">
            <p class="catalog-hero__eyebrow">404</p>
            <h1><?php esc_html_e( 'Страница не найдена', 'company-directory' ); ?></h1>
            <p><?php esc_html_e( 'Возможно, адрес изменился или страница была удалена.', 'company-directory' ); ?></p>
            <a class="button button--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <?php esc_html_e( 'На главную', 'company-directory' ); ?>
            </a>
        </div>
    </section>
</main>

<?php
get_footer();
