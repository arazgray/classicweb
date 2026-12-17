<?php get_header(); ?>

    <!-- Content Container -->
    <div class="center" id="content-cotainer" >
    <div class="center" id="content-cotainer-inside" >
           <?php get_sidebar(); ?>
           <!-- Contents -->
           <div id="content">
            <?php if ( have_posts() ) : ?>
            <?php if (is_category()) { ?>
                <h2><?php esc_html_e( 'Category:', 'classicweb' ); ?> <?php single_cat_title(); ?></h2>
            <?php } elseif( is_tag() ) { ?>
                <h2><?php esc_html_e( 'Tag:', 'classicweb' ); ?> <?php single_tag_title(); ?></h2>
            <?php } elseif (is_day()) { ?>
                <h2><?php esc_html_e( 'Posts from', 'classicweb' ); ?> <?php the_time('F jS, Y'); ?></h2>
            <?php } elseif (is_month()) { ?>
                <h2><?php esc_html_e( 'Posts from', 'classicweb' ); ?> <?php the_time('F Y'); ?></h2>
            <?php } elseif (is_year()) { ?>
                <h2><?php esc_html_e( 'Posts from', 'classicweb' ); ?> <?php the_time('Y'); ?></h2>
            <?php } elseif (is_author()) { ?>
                <h2><?php esc_html_e( 'Author archive', 'classicweb' ); ?></h2>
            <?php } elseif (is_paged()) { ?>
                <h2><?php esc_html_e( 'Archive', 'classicweb' ); ?></h2>
            <?php } ?>

                <?php while ( have_posts() ) : the_post(); ?>
                    <article <?php post_class( 'content-posts' ); ?> id="post-<?php the_ID(); ?>">
                        <span class="content-posts-top">
                           <h2><?php the_title(); ?></h2>
                       </span>
                        <span class="content-posts-middle" class="entry">
                            <?php the_content(); ?>
                            <?php wp_link_pages('before=<br>صفحه‌ها:&after=&next_or_number=number&pagelink=%'); ?>
                        </span>
                        <span class="content-posts-bottom" class="postmetadata">
                           <span class="content-posts-bottom-options">
                           <label> <?php esc_html_e( 'Share:', 'classicweb' ); ?></label>
                             <span class="content-posts-bottom-options-sharing">
                               <a href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( get_permalink() ) ); ?>" aria-label="<?php esc_attr_e( 'Facebook', 'classicweb' ); ?>" ><span class="content-posts-bottom-options-sharing-item" id="content-posts-bottom-options-sharing-fb"></span></a>
                               <a href="<?php echo esc_url( 'https://twitter.com/intent/tweet?url=' . rawurlencode( get_permalink() ) ); ?>" aria-label="<?php esc_attr_e( 'X', 'classicweb' ); ?>" ><span class="content-posts-bottom-options-sharing-item" id="content-posts-bottom-options-sharing-tw"></span></a>
                               <a href="<?php echo esc_url( 'mailto:?body=' . rawurlencode( get_permalink() ) ); ?>" aria-label="<?php esc_attr_e( 'Email', 'classicweb' ); ?>" ><span class="content-posts-bottom-options-sharing-item" id="content-posts-bottom-options-sharing-pl"></span></a>
                               <a href="<?php echo esc_url( 'https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode( get_permalink() ) ); ?>" aria-label="<?php esc_attr_e( 'LinkedIn', 'classicweb' ); ?>" ><span class="content-posts-bottom-options-sharing-item" id="content-posts-bottom-options-sharing-li"></span></a>
                               <a href="<?php echo esc_url( 'mailto:?body=' . rawurlencode( get_permalink() ) ); ?>" aria-label="<?php esc_attr_e( 'Email', 'classicweb' ); ?>" ><span class="content-posts-bottom-options-sharing-item" id="content-posts-bottom-options-sharing-de"></span></a>
                               <!--<a href="<?php echo esc_url( 'mailto:?body=' . rawurlencode( get_permalink() ) ); ?>" aria-label="<?php esc_attr_e( 'Email', 'classicweb' ); ?>" ><span class="content-posts-bottom-options-sharing-item" id="content-posts-bottom-options-sharing-pi"></span></a>-->
                             </span>
                             <?php the_tags('<span class="content-posts-bottom-tags">','</span><span class="content-posts-bottom-tags">',''); ?>
                        </span>
                      </span>
                    </article>
                <?php endwhile; ?>
                <?php else : ?>
                   <span id="content-notfound">
                      <h2><?php esc_html_e( '404 — Page not found.', 'classicweb' ); ?></h2><br>
                      <span id="title-desc"><?php esc_html_e( 'If you think something is wrong, please report it on the contact page.', 'classicweb' ); ?></span>
                   </span>
                <?php endif; ?>
            </div>
        </div>
    </div>

<?php get_footer(); ?>
