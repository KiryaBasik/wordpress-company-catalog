<?php
/**
 * Company archive template.
 *
 * @package CompanyDirectory
 */

get_header();

global $wp_query;

$countries         = get_terms(
    array(
        'taxonomy'   => 'company_country',
        'hide_empty' => false,
        'orderby'    => 'name',
        'order'      => 'ASC',
    )
);
$activities        = get_terms(
    array(
        'taxonomy'   => 'company_activity',
        'hide_empty' => false,
        'orderby'    => 'name',
        'order'      => 'ASC',
    )
);
$selected_country  = company_directory_get_filter_value( 'country' );
$selected_activity = company_directory_get_filter_value( 'activity' );
$archive_url       = get_post_type_archive_link( 'company' );
$companies_count   = (int) $wp_query->found_posts;
?>

<main id="primary" class="site-main">
    <section class="catalog-hero">
        <div class="container catalog-hero__grid">
            <div class="catalog-hero__intro">
                <p class="catalog-hero__eyebrow"><?php esc_html_e( 'Company index / 2026', 'company-directory' ); ?></p>
                <h1><?php post_type_archive_title(); ?></h1>
            </div>

            <div class="catalog-hero__aside">
                <p class="catalog-hero__lead">
                    <?php esc_html_e( 'Независимый каталог компаний с фильтрацией по стране и направлению деятельности.', 'company-directory' ); ?>
                </p>
                <p class="catalog-hero__count" aria-label="<?php esc_attr_e( 'Количество найденных компаний', 'company-directory' ); ?>">
                    <?php echo esc_html( str_pad( (string) $companies_count, 2, '0', STR_PAD_LEFT ) ); ?>
                </p>
            </div>
        </div>
    </section>

    <section class="catalog-section">
        <div class="container">
            <form class="catalog-filter reveal" method="get" action="<?php echo esc_url( $archive_url ); ?>">
                <div class="catalog-filter__field">
                    <label for="company-country"><?php esc_html_e( '01 / Страна', 'company-directory' ); ?></label>
                    <select id="company-country" name="country">
                        <option value=""><?php esc_html_e( 'Все страны', 'company-directory' ); ?></option>
                        <?php if ( ! is_wp_error( $countries ) ) : ?>
                            <?php foreach ( $countries as $country ) : ?>
                                <option
                                    value="<?php echo esc_attr( $country->slug ); ?>"
                                    <?php selected( $selected_country, $country->slug ); ?>
                                >
                                    <?php echo esc_html( $country->name ); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="catalog-filter__field">
                    <label for="company-activity"><?php esc_html_e( '02 / Направление', 'company-directory' ); ?></label>
                    <select id="company-activity" name="activity">
                        <option value=""><?php esc_html_e( 'Все направления', 'company-directory' ); ?></option>
                        <?php if ( ! is_wp_error( $activities ) ) : ?>
                            <?php foreach ( $activities as $activity ) : ?>
                                <option
                                    value="<?php echo esc_attr( $activity->slug ); ?>"
                                    <?php selected( $selected_activity, $activity->slug ); ?>
                                >
                                    <?php echo esc_html( $activity->name ); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="catalog-filter__actions">
                    <button class="button button--primary" type="submit">
                        <span><?php esc_html_e( 'Показать', 'company-directory' ); ?></span>
                        <span aria-hidden="true">↗</span>
                    </button>

                    <?php if ( $selected_country || $selected_activity ) : ?>
                        <a class="button button--ghost" href="<?php echo esc_url( $archive_url ); ?>">
                            <?php esc_html_e( 'Сбросить', 'company-directory' ); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </form>

            <div class="catalog-summary reveal" aria-live="polite">
                <span><?php esc_html_e( 'Результат', 'company-directory' ); ?></span>
                <strong>
                    <?php
                    printf(
                        /* translators: %s: number of companies. */
                        esc_html( _n( '%s компания', '%s компаний', $companies_count, 'company-directory' ) ),
                        esc_html( number_format_i18n( $companies_count ) )
                    );
                    ?>
                </strong>
            </div>

            <?php if ( have_posts() ) : ?>
                <div class="company-grid">
                    <?php
                    while ( have_posts() ) :
                        the_post();
                        get_template_part( 'template-parts/company/card' );
                    endwhile;
                    ?>
                </div>

                <div class="catalog-pagination">
                    <?php
                    the_posts_pagination(
                        array(
                            'mid_size'  => 1,
                            'prev_text' => __( '← Назад', 'company-directory' ),
                            'next_text' => __( 'Далее →', 'company-directory' ),
                        )
                    );
                    ?>
                </div>
            <?php else : ?>
                <div class="catalog-empty reveal">
                    <p class="catalog-empty__index">00</p>
                    <h2><?php esc_html_e( 'Ничего не найдено', 'company-directory' ); ?></h2>
                    <p><?php esc_html_e( 'Измените параметры фильтра или вернитесь к полному каталогу.', 'company-directory' ); ?></p>
                    <a class="button button--primary" href="<?php echo esc_url( $archive_url ); ?>">
                        <?php esc_html_e( 'Все компании', 'company-directory' ); ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php
get_footer();
