<?php
/**
 * Single company template.
 *
 * @package CompanyDirectory
 */

get_header();

while ( have_posts() ) :
    the_post();

    $post_id     = get_the_ID();
    $description = company_directory_get_company_description( $post_id );
    $website     = company_directory_get_company_website( $post_id );
    $logo_id     = company_directory_get_company_logo_id( $post_id );
    $countries   = get_the_terms( $post_id, 'company_country' );
    $activities  = get_the_terms( $post_id, 'company_activity' );
    ?>
    <main id="primary" class="site-main">
        <article <?php post_class( 'company-single' ); ?>>
            <div class="container company-single__inner">
                <a class="company-single__back" href="<?php echo esc_url( get_post_type_archive_link( 'company' ) ); ?>">
                    ← <?php esc_html_e( 'Назад в каталог', 'company-directory' ); ?>
                </a>

                <div class="company-single__panel reveal">
                    <div class="company-single__visual">
                        <span class="company-single__caption"><?php esc_html_e( 'Company profile', 'company-directory' ); ?></span>

                        <div class="company-single__logo">
                            <?php if ( $logo_id ) : ?>
                                <?php
                                echo wp_get_attachment_image(
                                    $logo_id,
                                    'large',
                                    false,
                                    array(
                                        'class' => 'company-single__logo-image',
                                        'alt'   => get_the_title(),
                                    )
                                );
                                ?>
                            <?php else : ?>
                                <span class="company-single__wordmark" aria-hidden="true"><?php the_title(); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="company-single__content">
                        <div class="company-card__meta">
                            <?php if ( $countries && ! is_wp_error( $countries ) ) : ?>
                                <span><?php echo esc_html( implode( ', ', wp_list_pluck( $countries, 'name' ) ) ); ?></span>
                            <?php endif; ?>

                            <?php if ( $activities && ! is_wp_error( $activities ) ) : ?>
                                <span><?php echo esc_html( implode( ', ', wp_list_pluck( $activities, 'name' ) ) ); ?></span>
                            <?php endif; ?>
                        </div>

                        <h1><?php the_title(); ?></h1>

                        <?php if ( $description ) : ?>
                            <div class="company-single__description">
                                <?php echo wp_kses_post( wpautop( $description ) ); ?>
                            </div>
                        <?php endif; ?>

                        <?php if ( $website ) : ?>
                            <a
                                class="button button--primary"
                                href="<?php echo esc_url( $website ); ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                <span><?php esc_html_e( 'Официальный сайт', 'company-directory' ); ?></span>
                                <span aria-hidden="true">↗</span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </article>
    </main>
    <?php
endwhile;

get_footer();
