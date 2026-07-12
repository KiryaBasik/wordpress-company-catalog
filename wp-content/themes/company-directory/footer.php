<?php
/**
 * Site footer.
 *
 * @package CompanyDirectory
 */

?>
<footer class="site-footer">
    <div class="container site-footer__inner">
        <p class="site-footer__brand">
            <?php bloginfo( 'name' ); ?>
        </p>
        <p>
            <?php
            printf(
                /* translators: %s: current year. */
                esc_html__( 'WordPress Fullstack Test / %s', 'company-directory' ),
                esc_html( wp_date( 'Y' ) )
            );
            ?>
        </p>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
