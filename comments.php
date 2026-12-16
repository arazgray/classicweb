<?php
if ( post_password_required() )
	return;
?>
       <!-- Comments -->
       <div class="content-comments" id="comments">       
            <?php if ( have_comments() ) : ?>

				<?php wp_list_comments('type=comment&callback=mytheme_comment');?>
                
                <?php if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : // are there comments to navigate through ?>
                <nav id="comment-nav-below" class="navigation" role="navigation">
                    <div class="nav-previous"><?php previous_comments_link('صفحه قبلی دیدگاه‌ها'); ?></div>
                    <div class="nav-next"><?php next_comments_link('صفحه بعدی دیدگاه‌ها'); ?></div>
                </nav>
                <?php endif; ?>
        
                <?php
                if ( ! comments_open() && get_comments_number() ) : ?>
                <p class="nocomments"><?php echo "هیچ دیدگاهی برای نمایش وجود ندارد."; ?></p>
                <?php endif; ?>
            <?php endif; ?>
			<?php if (!have_comments()) : ?>
				<div class="content-comments-item">
                    <p>هیچ دیدگاهی ثبت نشده‌است.</p>
                </div>
            <?php endif; ?>
            
            <?php
            $args = array(
                  'id_form'           => 'commentform',
                  'id_submit'         => 'submit-hidden',
                  'title_reply'       => '', //At Bottom
                  'title_reply_to'    => __( 'ارسال پاسخ به %s' ),
                  'cancel_reply_link' => __( 'لغو پاسخ' ),
                  'label_submit'      => __( 'Post Comment' ),
                
                  'comment_field' =>  '
				  <span id="comment-left">
				  <textarea id="comment" name="comment" placeholder="دیدگاه شما" aria-required="true"></textarea>
				  <input name="submit" type="submit" id="submit" value="ثبت دیدگاه" class="button"><label>ایمیلتان منتشر نخواهد شد.</label>
				  </span>',
				  
				  'must_log_in' => '<p class="must-log-in">' .
                    sprintf(
                      __( 'You must be <a href="%s">logged in</a> to post a comment.' ),
                      wp_login_url( apply_filters( 'the_permalink', get_permalink() ) )
                    ) . '</p>',
                
                  'logged_in_as' => '<p class="logged-in-as">' .
                    sprintf(
                    __( '<a href="%3$s" title="Log out of this account">خروج؟</a>' ),
                      admin_url( 'profile.php' ),
                      $user_identity,
                      wp_logout_url( apply_filters( 'the_permalink', get_permalink( ) ) )
                    ) . '</p>',
                
                  'comment_notes_before' => '<span>دیدگاه شما</span>',
                  'comment_notes_after' => '',
                
                  'fields' => apply_filters( 'comment_form_default_fields', array(
                
                    'author' =>
					'<span id="comment-right">' . //Start Comment Right Side

                      '<input id="author" name="author" type="text" value="' . esc_attr( $commenter['comment_author'] ) .
                      '" size="30"' . $aria_req . ' placeholder="نام شما" style="text-align:right;">',
                
                    'email' =>
                      '<input id="email" name="email" type="text" value="' . esc_attr(  $commenter['comment_author_email'] ) .
                      '" size="30"' . $aria_req . ' placeholder="Email">',

                
                    'url' =>
                      '<input id="url" name="url" type="text" value="' . esc_attr( $commenter['comment_author_url'] ) .
                      '" size="30" placeholder="Website/Weblog" id="leave-comment-url" onclick="setCommentURL();" onfocus="setCommentURL();">'.
					 '<input type="checkbox" id="savecheckbox"><label onclick="commentCheckbox();">ذخیره مشخصات شما</label></span>'
					 
                    )
                  ),
                );
				?>
				<?php comment_form($args); ?>
		</div>
