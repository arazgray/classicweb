<?php get_header(); ?>

    <!-- Content Container -->
    <div class="center" id="content-cotainer" >
    <div class="center" id="content-cotainer-inside" >
           <?php get_sidebar(); ?>
           <!-- Contents -->
           <div id="content">
            <span id="content-archive-title" id="archiveTitle"><?php esc_html_e( 'Search results', 'classicweb' ); ?></span>
            <?php if ( have_posts() ) : ?>
                <?php while ( have_posts() ) : the_post(); ?>
                    <article <?php post_class( 'content-posts' ); ?> id="post-<?php the_ID(); ?>">
                        <span class="content-posts-top">
                           <a href="<?php the_permalink() ?>" class="post-titles"><h2><?php the_title(); ?></h2></a>
                       </span>
                        <span class="content-posts-middle" class="entry" style="margin:5px 0 -10px 0;">
                            <?php the_excerpt(); ?>
                        </span>
                        <span class="content-posts-bottom" class="postmetadata">
                           <span class="content-posts-bottom-comments"><?php comments_popup_link(__( 'No comments', 'classicweb' ), __( 'One comment', 'classicweb' ), __( '% comments', 'classicweb' )); ?></span>
                      </span>
                    </article>
                <?php endwhile; ?>
                <?php else : ?>
                       <span id="content-notfound">
                          <h2><?php esc_html_e( 'No results found.', 'classicweb' ); ?></h2><br>
                          <span id="title-desc"><?php esc_html_e( 'If you think something is wrong, please report it on the contact page.', 'classicweb' ); ?></span>
                        <!--<form role="search" method="get" action="<?php echo esc_url( home_url() ); ?>" id="notfound-searchform">
                            <input type="submit" value="<?php esc_attr_e( 'Search', 'classicweb' ); ?>">
                            <input type="text" name="s" placeholder="<?php esc_attr_e( 'Search', 'classicweb' ); ?>">
                        </form>-->
                       </span>
                <?php endif; ?>
            </div>
        </div>
    </div>

<?php get_footer(); ?>
