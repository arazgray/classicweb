            <!-- Bottombar -->
            <div id="bottombar" class="center">
                <div id="bottombar-inside" class="center" class="widget-area">

                        <?php if ( ! dynamic_sidebar( 'bottombar' ) ) : ?>
                        <?php endif; // end sidebar widget area ?>

                </div>
            </div>
            <!-- Footer -->
            <footer id="footer" class="center">
                <div id="footer-inside" class="center">
                    <div id="footer-right">
                    <?php echo '<a href="#header">';bloginfo('name'); echo "</a>&trade; - "; bloginfo('description'); echo "<br>" ?>
                    <?php
                    /* translators: %s: Current year. */
                    printf( esc_html__( 'Copyright © 2005–%s. All rights reserved for the posts and some images.', 'classicweb' ), esc_html( wp_date( 'Y' ) ) );
                    ?>
                    </div>
                    <div id="footer-left">
                        <img src="<?php echo get_template_directory_uri();?>/images/html5.png" id="html5">
                        <span><?php esc_html_e( 'HTML5 and related technologies.', 'classicweb' ); ?></span>
                    </div>
                </div>
            </footer>
        </div>
    <?php wp_footer(); ?>
</body>
</html>
