<?php
	if (function_exists('register_sidebar'))
	 {
    	register_sidebar(array(
    		'name' => 'Sidebar Widgets',
    		'id'   => 'sidebar-widgets',
    		'description'   => 'Widgets for the sidebar.',
    		'before_widget' => '<div class="sidebar-menu">',
    		'after_widget'  => '</span></div>',
    		'before_title'  => '<span class="sidebar-menu-title">',
    		'after_title'   => '</span><span class="sidebar-menu-inside">'
    	));

	register_sidebar(
		array(
			'id' => 'bottombar',
			'name' => __( 'Bottombar' ),
			'description' => __( 'Widgets for bottombar.' ),
			'before_widget' => '<div class="bottombar-menu">',
			'after_widget' => '</span></div>',
			'before_title' => '<span class="bottombar-menu-title">',
			'after_title' => '</span><span class="bottombar-menu-inside">'
		));
    }
	
	
	//set custum css for aboutsocialnetworks
	function getSocialCss()
	{
		$userInfo=getBrowser();
		if ($userInfo['browserCode']==1){echo '<link rel="stylesheet" type="text/css" href="' .  get_template_directory_uri()  . '/style-chrome.css">';}
		else {echo '<link rel="stylesheet" type="text/css" href="' .  get_template_directory_uri()  . '/style-other.css">';   }
	}
	
	//get user browser detail
	function getBrowser() 
	{ 
		$u_agent = $_SERVER['HTTP_USER_AGENT']; 
		$bname = 'Unknown';
	
		// Next get the name of the useragent yes seperately and for good reason
		if(preg_match('/MSIE/i',$u_agent) && !preg_match('/Opera/i',$u_agent)) 
		{ 
			$bname = '2'; //IE 
			$ub = "MSIE"; 
		} 
		elseif(preg_match('/Firefox/i',$u_agent)) 
		{ 
			$bname = '3'; //FF
			$ub = "Firefox"; 
		} 
		elseif(preg_match('/Chrome/i',$u_agent)) 
		{ 
			$bname = '1'; //Chrome
			$ub = "Chrome"; 
		} 
		elseif(preg_match('/Safari/i',$u_agent)) 
		{ 
			$bname = '4'; //Safari
			$ub = "Safari"; 
		} 
		elseif(preg_match('/Opera/i',$u_agent)) 
		{ 
			$bname = '5'; //Opera
			$ub = "Opera"; 
		} 
		elseif(preg_match('/Netscape/i',$u_agent)) 
		{ 
			$bname = '6'; //
			$ub = "Netscape"; 
		} 
	
		return array(
			'userAgent' => $u_agent,
			'browserCode'      => $bname,
		);
	} 
	
	//removing title from category list
	function wp_list_categories_remove_title_attributes($output) {
    $output = preg_replace('` title="(.+)"`', '', $output);
    return $output;
	}
	add_filter('wp_list_categories', 'wp_list_categories_remove_title_attributes');

	//catch first image of post
	function catch_that_image() {
	  global $post, $posts;
	  $first_img = '';
	  ob_start();
	  ob_end_clean();
	  $output = preg_match_all('/<img.+src=[\'"]([^\'"]+)[\'"].*>/i', $post->post_content, $matches);
	  $first_img = $matches[1][0];
	
	  if(empty($first_img)) {
		$first_img = "/path/to/default.png";
	  }
	  return $first_img;
	}
	
	//get MoreLink on search page result
	function new_excerpt_more($more) {
	global $post;
	return '... <a href="'. get_permalink($post->ID) . '">(ادامه مطلب)</a>';
	}
	add_filter('excerpt_more', 'new_excerpt_more');
	

	//Customize comment theme
	function mytheme_comment($comment, $args, $depth) {
			$GLOBALS['comment'] = $comment;
			extract($args, EXTR_SKIP);
	
			if ( 'div' == $args['style'] ) {
				$tag = 'div';
				$add_below = 'comment';
			} else {
				$tag = 'div';
				$add_below = 'div-comment';
			}
	?>
			<<?php echo $tag ?> 
			<?php comment_class(empty( $args['has_children'] ) ? '' : 'parent') ?> id="comment-<?php comment_ID() ?>">
			<?php if ( 'div' != $args['style'] ) : ?>
            <div class="content-comments-item" id="div-comment-<?php comment_ID() ?>" >
			<?php endif; ?>
			<div class="content-comments-item-top">
				<?php if ($args['avatar_size'] != 0) echo '<span class="commenter-avatar">' . get_avatar( $comment, "192" ) . '</span>'; ?>
                <span class="commenter-name">
                
					<?php 
					echo get_comment_author_link(); 
					if (strpos(get_comment_author_link(),get_the_author_meta('display_name')) !== false)
					{echo "<label>(نویسنده)</label>";}
					?>
                </span>
                <span class="comment-date"><?php echo get_comment_date() . " " . get_comment_time(); ?>&nbsp;<?php edit_comment_link('ویرایش دیدگاه','(',')'); ?></span>
                <span class="hr"></span>
			</div>

               <span class="content-comments-item-content"> 
               
				<?php if ($comment->comment_approved == '0') : ?>
                <span class="content-comments-item-wait">
                <em><?php _e('Your comment is awaiting moderation.') ?></em>
                </span><?php endif; ?>
				<?php comment_text() ?>                
		   	   <span><?php comment_reply_link(array_merge( $args, array('add_below' => $add_below, 'depth' => $depth, 'max_depth' => $args['max_depth']))) ?></span>
			</div>
			<?php if ( 'div' != $args['style'] ) : ?>
			</div>
			<?php endif; ?>
	<?php
			}

?>