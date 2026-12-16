<?php get_header(); ?>

    <!-- Content Container -->
    <div class="center" id="content-cotainer" >
    <div class="center" id="content-cotainer-inside" > 
		   <?php get_sidebar(); ?>
           <!-- Contents -->
           <div id="content">
            <span id="content-archive-title" id="archiveTitle">نتایج جستجو</span>
            <?php if ( have_posts() ) : ?>
                <?php while ( have_posts() ) : the_post(); ?>
					<article class="content-posts" <?php post_class() ?> id="post-<?php the_ID(); ?>">
                        <span class="content-posts-top">
                           <a href="<?php the_permalink() ?>" class="post-titles"><h2><?php the_title(); ?></h2></a>
                       </span>
                        <span class="content-posts-middle" class="entry" style="margin:5px 0 -10px 0;">
                            <?php the_excerpt(); ?>
                        </span>
                        <span class="content-posts-bottom" class="postmetadata">
                           <span class="content-posts-bottom-comments"><?php comments_popup_link('بدون دیدگاه', 'یک دیدگاه', '% دیدگاه'); ?></span>
                      </span>
                    </article>
                <?php endwhile; ?>
				<?php else : ?>
                       <span id="content-notfound">
                          <h2>نتیجه‌ای یافت نشد.</h2><br>
                          <span id="title-desc">اگر فکر می‌کنید مشکلی دراینجا وجود دارد لطفا از بخش ارتباط گزارش دهید.</span>
						<!--<form role="search" method="get" action="<?php bloginfo('home'); ?>" id="notfound-searchform">
                            <input type="submit" value="جستجو">
                            <input type="text" name="s" placeholder="جستجو">
                        </form>-->
                       </span>
                <?php endif; ?>
            </div>
        </div>
	</div>

<?php get_footer(); ?>