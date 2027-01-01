<?php 
/**
 * Temats sidfot.
 * 
 * @package Nordvik_IT
 */
?>

    <!-- Sidfot -->
    <footer>
        <div class = "container">
            <p>
                &copy; <?php echo esc_html( wp_date ( 'Y' ) ); ?>
                <?php echo esc_html( get_bloginfo( 'name' ) ); ?>.
                Alla rättigher förbehållna.

                <?php the_privacy_policy_link(); ?>
            </p>
        </div>
    </footer>

    <?php wp_footer(); ?>

</body>

</html>