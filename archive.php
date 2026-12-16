<?php get_header(); ?>

    <!-- Content Container -->
    <div class="center" id="content-cotainer" >
    <div class="center" id="content-cotainer-inside" > 
		   <?php get_sidebar(); ?>
           <!-- Contents -->
           <div id="content">
            <?php if ( have_posts() ) : ?>
            <?php if (is_category()) { ?>
				<span id="content-archive-title" id="archiveTitle">آرشیو نوشته‌ها با موضوع <?php single_cat_title(); ?></span>
			<?php } elseif( is_tag() ) { ?>
                <span id="content-archive-title" id="archiveTitle">آرشیو نوشته‌ها با تگ <?php single_tag_title(); ?></span>       
            <?php } elseif (is_day()) { ?>
                <span id="content-archive-title" id="archiveTitle">آرشیو نوشته‌ها در <?php the_time('F jS, Y'); ?></span>
            <?php } elseif (is_month()) { ?>
                <span id="content-archive-title" id="archiveTitle">آرشیو نوشته‌ها در <?php the_time('F Y'); ?></span>
            <?php } elseif (is_year()) { ?>
                <span id="content-archive-title" id="archiveTitle">آرشیو نوشته‌ها در سال <?php the_time('Y'); ?></span>
            <?php } elseif (is_author()) { ?>
                <h2 id="archiveTitle">آرشیو نویسنده</h2>
            <?php } elseif (isset($_GET['paged']) && !empty($_GET['paged'])) { ?>
                <h2 id="archiveTitle">آرشیو</h2>
            <?php } ?>                

				<?php while ( have_posts() ) : the_post(); ?>
					<article class="content-posts" <?php post_class() ?> id="post-<?php the_ID(); ?>">
                        <span class="content-posts-top">
                           <h2><?php the_title(); ?></h2>
                           <span class="content-posts-top-description" class="meta">
                                   <img class="icons" src="<?php echo get_template_directory_uri();?>/images/icon-post.png" width="9px" height="12px">
                                       منتشرشده در <?php the_category(', ') ?>&nbsp;<?php edit_post_link('ویرایش','(',')'); ?>
                           </span>
                           <div class="content-posts-top-cat">
                            <span class="content-posts-top-cat-top"><?php the_time('F Y') ?></span>
                            <span class="content-posts-top-cat-bottom"><?php the_time('j') ?></span>
                        </div>
                       </span>
                        <span class="content-posts-middle" class="entry">
                            <?php the_content('<span class="more-link-container">(ادامه مطلب)</span>'); ?>
                        </span>
                        <span class="content-posts-bottom" class="postmetadata">
                           <span class="content-posts-bottom-comments"><?php comments_popup_link('بدون دیدگاه', 'یک دیدگاه', '% دیدگاه'); ?></span>
                           <span class="content-posts-bottom-options">
                           <label> اشتراک‌گذاری:</label>
                             <span class="content-posts-bottom-options-sharing">  
                               <a href="javascript:window.open('https://www.facebook.com/sharer/sharer.php?u=<?php the_permalink() ?>&t=<?php the_title()?>','Share','width=500,height=260')"><span class="content-posts-bottom-options-sharing-item" id="content-posts-bottom-options-sharing-fb"></span></a>
                               <a href="javascript:window.open('https://twitter.com/intent/tweet?original_referer=&related=anywhereTheJavascriptAPI&text=<?php the_title(); echo ' ';  the_permalink(); ?>&hashtags=<?php bloginfo('name') ?>&tw_p=tweetbutton&url=<?php the_permalink()?>','Tweet','width=500,height=260')"><span class="content-posts-bottom-options-sharing-item" id="content-posts-bottom-options-sharing-tw"></span></a>
                               <a href="javascript:window.open('https://plus.google.com/share?url=<?php the_permalink() ?>','Share','width=500,height=260')"><span class="content-posts-bottom-options-sharing-item" id="content-posts-bottom-options-sharing-pl"></span></a>
                               <a href="javascript:window.open('https://www.linkedin.com/shareArticle?mini=true&url=<?php the_permalink() ?>&title=<?php the_title()?>','Share','width=500,height=360')"><span class="content-posts-bottom-options-sharing-item" id="content-posts-bottom-options-sharing-li"></span></a>
                               <a href="javascript:window.open('http://delicious.com/post?url=<?php the_permalink() ?>&title=<?php the_title()?>','Share','width=500,height=360')"><span class="content-posts-bottom-options-sharing-item" id="content-posts-bottom-options-sharing-de"></span></a>
                               <!--<a href="javascript:window.open('http://pinterest.com/pin/create/button/?url=<?php the_permalink() ?>&media=<?php catch_that_image();?>&description=<?php the_title()?>','PinIt','width=500,height=260')"><span class="content-posts-bottom-options-sharing-item" id="content-posts-bottom-options-sharing-pi"></span></a>-->
                    		 </span>
                             <?php the_tags('<span class="content-posts-bottom-tags">','</span><span class="content-posts-bottom-tags">',''); ?>
                      </span>
                    </article>
                    <?php comments_template(); ?>
                <?php endwhile; ?>
				<?php else : ?>
                       <span id="content-notfound">
                          <h2>خطای 404 - چیزی پیدا نشد.</h2><br>
                          <span id="title-desc">اگر فکر می‌کنید مشکلی دراینجا وجود دارد لطفا از بخش ارتباط گزارش دهید.</span>
                       </span>
                <?php endif; ?>
            </div>
        </div>
	</div>

<?php get_footer(); ?>