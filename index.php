<?php get_header(); ?>
<div class="center" id="content-cotainer">
    <div class="center" id="content-cotainer-inside">
        <main id="content">
            <?php if ( is_archive() ) : ?>
                <?php the_archive_title( '<h2 id="content-archive-title">', '</h2>' ); ?>
            <?php elseif ( is_search() ) : ?>
                <h2 id="content-archive-title"><?php esc_html_e( 'Search results', 'classicweb' ); ?></h2>
            <?php endif; ?>
            <?php if ( have_posts() ) : ?>
                <?php while ( have_posts() ) : the_post(); ?>
                    <?php get_template_part( 'template-parts/entry' ); ?>
                    <?php if ( is_singular() && ( comments_open() || get_comments_number() ) ) comments_template(); ?>
                <?php endwhile; ?>
                <?php if ( ! is_singular() ) : ?>
                    <div id="content-navlinks">
                        <?php posts_nav_link( ' ', __( 'Newer posts', 'classicweb' ), __( 'Older posts', 'classicweb' ) ); ?>
                    </div>
                <?php endif; ?>
            <?php else : ?>
                <div id="content-notfound">
                    <h2><?php esc_html_e( 'No results found.', 'classicweb' ); ?></h2>
                    <p id="title-desc"><?php esc_html_e( 'Try searching for something else.', 'classicweb' ); ?></p>
                </div>
            <?php endif; ?>
        </main>
        <?php get_sidebar(); ?>
    </div>
</div>
<?php get_footer(); ?>
