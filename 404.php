<?php get_header(); ?>

    <!-- Content Container -->
    <div class="center" id="content-cotainer" >
    <div class="center" id="content-cotainer-inside" >
           <!-- Contents -->
           <main id="content">
                <article class="content-posts">
                  <div class="content-posts-middle entry">
                    <h2><?php esc_html_e( '404 — Page not found.', 'classicweb' ); ?></h2>
                    <p><?php esc_html_e( 'Try the search above. If you think something is wrong, please report it on the contact page.', 'classicweb' ); ?></p>
                   </div>
                </article>
            </main>
            <?php get_sidebar(); ?>
        </div>
    </div>

<?php get_footer(); ?>
