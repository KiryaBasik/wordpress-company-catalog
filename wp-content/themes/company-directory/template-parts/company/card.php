<?php
/**
 * Company card.
 *
 * @package CompanyDirectory
 */

global $wp_query;

$post_id     = get_the_ID();
$description = company_directory_get_company_description( $post_id );
$website     = company_directory_get_company_website( $post_id );
$logo_id     = company_directory_get_company_logo_id( $post_id );
$countries   = get_the_terms( $post_id, 'company_country' );
$activities  = get_the_terms( $post_id, 'company_activity' );
$current     = max( 1, (int) get_query_var( 'paged' ) );
$per_page    = max( 1, (int) $wp_query->get( 'posts_per_page' ) );
$card_number = ( ( $current - 1 ) * $per_page ) + (int) $wp_query->current_post + 1;
?>

<article <?php post_class( 'company-card reveal' ); ?>>
    <div class="company-card__topline">
        <span class="company-card__number"><?php echo esc_html( str_pad( (string) $card_number, 2, '0', STR_PAD_LEFT ) ); ?></span>
        <span class="company-card__label"><?php esc_html_e( 'Company', 'company-directory' ); ?></span>
    </div>

    <div class="company-card__visual">
        <?php if ( $logo_id ) : ?>
            <?php
            echo wp_get_attachment_image(
                $logo_id,
                'medium',
                false,
                array(
                    'class'   => 'company-card__logo-image',
                    'loading' => 'lazy',
                    'alt'     => get_the_title(),
                )
            );
            ?>
        <?php else : ?>
            <span class="company-card__wordmark" aria-hidden="true"><?php the_title(); ?></span>
        <?php endif; ?>
    </div>

    <div class="company-card__body">
        <div class="company-card__meta">
            <?php if ( $countries && ! is_wp_error( $countries ) ) : ?>
                <span><?php echo esc_html( implode( ', ', wp_list_pluck( $countries, 'name' ) ) ); ?></span>
            <?php endif; ?>

            <?php if ( $activities && ! is_wp_error( $activities ) ) : ?>
                <span><?php echo esc_html( implode( ', ', wp_list_pluck( $activities, 'name' ) ) ); ?></span>
            <?php endif; ?>
        </div>

        <h2 class="company-card__title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h2>

        <?php if ( $description ) : ?>
            <div class="company-card__description">
                <?php echo wp_kses_post( wpautop( $description ) ); ?>
            </div>
        <?php endif; ?>

        <div class="company-card__actions">
            <a class="company-card__details" href="<?php the_permalink(); ?>">
                <span><?php esc_html_e( 'Открыть профиль', 'company-directory' ); ?></span>
                <span class="company-card__arrow" aria-hidden="true">→</span>
            </a>

            <?php if ( $website ) : ?>
                <a
                    class="company-card__website"
                    href="<?php echo esc_url( $website ); ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="<?php esc_attr_e( 'Открыть официальный сайт в новой вкладке', 'company-directory' ); ?>"
                >
                    ↗
                </a>
            <?php endif; ?>
        </div>
    </div>
</article>
