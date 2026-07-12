<?php
/**
 * Default template.
 *
 * @package CompanyDirectory
 */

get_header();
?>

<main id="primary" class="site-main">
    <section class="catalog-section">
        <div class="container">
            <?php if ( have_posts() ) : ?>
                <?php
                while ( have_posts() ) :
                    the_post();
                    ?>
                    <article <?php post_class( 'content-entry' ); ?>>
                        <h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
                        <?php the_excerpt(); ?>
                    </article>
                    <?php
                endwhile;

                the_posts_pagination();
                ?>
            <?php else : ?>
                <p><?php esc_html_e( 'Записи не найдены.', 'company-directory' ); ?></p>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php
get_footer();
