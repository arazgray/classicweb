<?php
$post_details = ! is_search() && ! is_page();
$url = rawurlencode( get_permalink() );
?>
<article <?php post_class( 'content-posts' ); ?> id="post-<?php the_ID(); ?>">
    <header class="content-posts-top">
        <?php if ( is_singular() ) : ?>
            <h2 dir="auto"><?php the_title(); ?></h2>
        <?php else : ?>
            <a href="<?php the_permalink(); ?>" class="post-titles"><h2 dir="auto"><?php the_title(); ?></h2></a>
        <?php endif; ?>
        <?php if ( $post_details ) : ?>
            <div class="content-posts-top-description meta">
                <img class="icons" src="<?php echo esc_url( get_theme_file_uri( 'images/icon-post.png' ) ); ?>" width="9" height="12" alt="">
                <?php esc_html_e( 'Published in', 'classicweb' ); ?> <?php the_category( ', ' ); ?>
                <?php edit_post_link( __( 'Edit', 'classicweb' ), ' (', ')' ); ?>
            </div>
            <time class="content-posts-top-cat" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
                <span class="content-posts-top-cat-top"><?php echo esc_html( get_the_date( 'F Y' ) ); ?></span>
                <span class="content-posts-top-cat-bottom"><?php echo esc_html( get_the_date( 'j' ) ); ?></span>
            </time>
        <?php endif; ?>
    </header>

    <div class="content-posts-middle entry">
        <?php if ( is_search() ) : ?>
            <?php the_excerpt(); ?>
        <?php else : ?>
            <?php the_content( esc_html__( 'Continue reading', 'classicweb' ) ); ?>
            <?php wp_link_pages(); ?>
        <?php endif; ?>
    </div>

    <footer class="content-posts-bottom postmetadata">
        <?php if ( ! is_page() ) : ?>
            <span class="content-posts-bottom-comments"><?php comments_popup_link(); ?></span>
        <?php endif; ?>
        <?php if ( ! is_search() ) : ?>
            <div class="content-posts-bottom-options">
                <span class="share-label"><?php esc_html_e( 'Share:', 'classicweb' ); ?></span>
                <div class="content-posts-bottom-options-sharing">
                    <a href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . $url ); ?>" class="content-posts-bottom-options-sharing-item share-facebook" aria-label="<?php esc_attr_e( 'Facebook', 'classicweb' ); ?>"></a>
                    <a href="<?php echo esc_url( 'https://twitter.com/intent/tweet?url=' . $url ); ?>" class="content-posts-bottom-options-sharing-item share-twitter" aria-label="<?php esc_attr_e( 'X', 'classicweb' ); ?>"></a>
                    <a href="<?php echo esc_url( 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url ); ?>" class="content-posts-bottom-options-sharing-item share-linkedin" aria-label="<?php esc_attr_e( 'LinkedIn', 'classicweb' ); ?>"></a>
                    <a href="<?php echo esc_url( 'mailto:?body=' . $url ); ?>" class="content-posts-bottom-options-sharing-item share-email" aria-label="<?php esc_attr_e( 'Email', 'classicweb' ); ?>">&#9993;</a>
                </div>
                <?php the_tags( '<span class="content-posts-bottom-tags">', '</span><span class="content-posts-bottom-tags">', '</span>' ); ?>
            </div>
        <?php endif; ?>
    </footer>
</article>
