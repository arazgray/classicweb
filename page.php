<?php get_header(); ?>

    <!-- Content Container -->
    <div class="center" id="content-cotainer" >
    <div class="center" id="content-cotainer-inside" > 
		   <?php get_sidebar(); ?>
           <!-- Contents -->
           <div id="content">
            <?php if ( have_posts() ) : ?>
            <?php if (is_category()) { ?>
				<h2>آرشیو نوشته‌ها با موضوع <?php single_cat_title(); ?></h2>
			<?php } elseif( is_tag() ) { ?>
                <h2>آرشیو نوشته‌ها با برچسب <?php single_tag_title(); ?></h2>       
            <?php } elseif (is_day()) { ?>
                <h2>آرشیو نوشته‌ها در <?php the_time('F jS, Y'); ?></h2>
            <?php } elseif (is_month()) { ?>
                <h2>آرشیو نوشته‌ها در <?php the_time('F Y'); ?></h2>
            <?php } elseif (is_year()) { ?>
                <h2>آرشیو نوشته‌ها در سال <?php the_time('Y'); ?></h2>
            <?php } elseif (is_author()) { ?>
                <h2>آرشیو نویسنده</h2>
            <?php } elseif (isset($_GET['paged']) && !empty($_GET['paged'])) { ?>
                <h2>آرشیو</h2>
            <?php } ?>  
               
                <?php while ( have_posts() ) : the_post(); ?>
					<article class="content-posts" <?php post_class() ?> id="post-<?php the_ID(); ?>">
                        <span class="content-posts-top">
                           <h2><?php the_title(); ?></h2>
                       </span>
                        <span class="content-posts-middle" class="entry">
                            <?php the_content(); ?>
                            <?php wp_link_pages('before=<br>صفحه‌ها:&after=&next_or_number=number&pagelink=%'); ?>
                        </span>
                        <span class="content-posts-bottom" class="postmetadata">
                           <span class="content-posts-bottom-options">
                           <label> اشتراک‌گذاری:</label>
                             <span class="content-posts-bottom-options-sharing">  
                               <a href="javascript:window.open('https://www.facebook.com/sharer/sharer.php?u=<?php the_permalink() ?>&t=<?php the_title()?>','Share','width=500,height=260')"><span class="content-posts-bottom-options-sharing-item" id="content-posts-bottom-options-sharing-fb"></span></a>
                               <a href="javascript:window.open('https://twitter.com/intent/tweet?original_referer=&related=anywhereTheJavascriptAPI&text=<?php the_title(); ?>&hashtags=<?php bloginfo('name') ?>&tw_p=tweetbutton&url=<?php the_permalink()?>','Tweet','width=500,height=260')"><span class="content-posts-bottom-options-sharing-item" id="content-posts-bottom-options-sharing-tw"></span></a>
                               <a href="javascript:window.open('https://plus.google.com/share?url=<?php the_permalink() ?>','Share','width=500,height=260')"><span class="content-posts-bottom-options-sharing-item" id="content-posts-bottom-options-sharing-pl"></span></a>
                               <a href="javascript:window.open('https://www.linkedin.com/shareArticle?mini=true&url=<?php the_permalink() ?>&title=<?php the_title()?>','Share','width=500,height=360')"><span class="content-posts-bottom-options-sharing-item" id="content-posts-bottom-options-sharing-li"></span></a>
                               <a href="javascript:window.open('http://delicious.com/post?url=<?php the_permalink() ?>&title=<?php the_title()?>','Share','width=500,height=360')"><span class="content-posts-bottom-options-sharing-item" id="content-posts-bottom-options-sharing-de"></span></a>
                               <!--<a href="javascript:window.open('http://pinterest.com/pin/create/button/?url=<?php the_permalink() ?>&media=<?php catch_that_image();?>&description=<?php the_title()?>','PinIt','width=500,height=260')"><span class="content-posts-bottom-options-sharing-item" id="content-posts-bottom-options-sharing-pi"></span></a>-->
                    		 </span>
                             <?php the_tags('<span class="content-posts-bottom-tags">','</span><span class="content-posts-bottom-tags">',''); ?>
                        </span>
                      </span>
                    </article>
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