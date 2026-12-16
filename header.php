<!DOCTYPE html>

<html <?php language_attributes(); ?>>

    <head>

        <!-- Page Title -->

        <title>

        <?php

			global $page, $paged;

			wp_title( '|', true, 'right' );

			bloginfo( 'name' );

			$site_description = get_bloginfo( 'description', 'display' );

			if ( $site_description && ( is_home() || is_front_page() ) )

				echo " | $site_description";

			if ( $paged >= 2 || $page >= 2 )

				echo ' | ' . sprintf( __( 'Page %s' ), max( $paged, $page ) );

		?>

        </title>

        <!-- Favicon -->

        <link rel="icon" href="<?php echo get_template_directory_uri(); ?>/favicon.ico" type="image/x-icon">

        <link rel="shortcut icon" href="<?php echo get_template_directory_uri(); ?>/favicon.ico" type="image/x-icon">

        <!-- Stylesheet -->

        <link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/reset.css">

        <link rel="stylesheet" type="text/css" media="all" href="<?php bloginfo('stylesheet_url'); ?>">



        <?php getSocialCss(); ?>

        <link rel="pingback" hre="<?php bloginfo('pingback_url'); ?>">             

        <!-- Javascripts -->

        <script src="<?php echo get_template_directory_uri(); ?>/js/jquery-1.10.2.min.js"></script>      

        <script src="<?php echo get_template_directory_uri(); ?>/js/scripts.js"></script>

        <script src="<?php echo get_template_directory_uri(); ?>/js/jquery-ui-tooltip.js"></script>

        <script src="<?php echo get_template_directory_uri(); ?>/js/jquery.smooth-scroll.min.js"></script>

        <!-- Scrolling -->

        <!-- MetaTags -->

        <meta charset="<?php bloginfo('charset');?>">

        <meta name="author" content="<?php the_author_meta('nickname','1'); ?>">

        <meta name="keywords" content="<?php $posttags = get_the_tags(); if ($posttags) {foreach($posttags as $tag) {echo ",".$tag->name;}}?>">

        <meta name="description" content="<?php bloginfo('description'); ?>">

        <meta name="robots" content="index,follow">

        <!--[if lt IE 9]>

        <script src="<?php echo get_template_directory_uri(); ?>/js/html5.js" type="text/javascript"></script>

        <![endif]-->

        <?php if ( is_singular() && get_option( 'thread_comments' ) ) wp_enqueue_script('comment-reply'); ?>

        <?php wp_head(); ?>

        <script>

  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){

  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),

  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)

  })(window,document,'script','//www.google-analytics.com/analytics.js','ga');



  ga('create', 'UA-46332975-1', 'heshzad.com');

  ga('send', 'pageview');

       </script>

    </head>

    <body <?php body_class(); ?>>       

        <div id="main-container">     

        <!-- Header -->

        <header id="header" class="center">

            <span id="header-top"></span>

            <div id="header-inside" class="center">

                <div id="header-search">

                    <form role="search" method="get" id="searchform" class="searchform" action="<?php bloginfo('home'); ?>">

                        <input id="header-search-button" type="submit" value="">

                        <input id="header-search-textbox" type="text" name="s" placeholder="جستجو">

                    </form>

                </div>

                <div id="header-info">

                	<h1><?php bloginfo('name'); ?></h1>

                    <span id="header-info-description"><?php bloginfo('description'); ?></span>

                </div>                    

            </div>

        </header> 

        <!-- Navbar -->

            <nav id="navbar">

                <div class="center" id="navbar-inside">

                    <img src="<?php echo get_template_directory_uri();?>/images/navbar-break.png" height="38px" width="2px">

                    <a href="<?php echo get_option('home'); ?>/">نخست</a>

                    <?php wp_nav_menu( array( 'theme_location' => 'primary', 'link_after' => '<img src="' . get_template_directory_uri() . '/images/navbar-break.png">' ) ); ?>

                    <img src="<?php echo get_template_directory_uri();?>/images/navbar-break.png" height="38px" width="2px">

                </div>

            </nav>

            

            <!-- Catbar -->       

            <div id="catbar" class="center">

            

            <ul>

            <?php wp_list_categories('orderby=id&title_li=&use_desc_for_title=1'); ?>

            </ul>

            

             <span id="catbar-rss">

                    <a href="<?php echo get_bloginfo('rss2_url'); ?>"><img id="catbar-rss-img" src="<?php echo get_template_directory_uri(); ?>/images/rss.png" alt="rss"></a>

                </span>

				<span id="catbar-apps">
                
                <abbr title="Heshzad on Flipboard"><a href="<?php echo get_option('home'); ?>/apps#flipboard" class="smoothScroll"><img class="catbar-apps-item" src="<?php echo get_template_directory_uri(); ?>/images/app-flipboard.png" alt="Android App"></a></abbr>

                <abbr title="Heshzad on Google Currents"><a href="<?php echo get_option('home'); ?>/apps#google-current" class="smoothScroll"><img class="catbar-apps-item" src="<?php echo get_template_directory_uri(); ?>/images/app-current.png" alt="Current"></a></abbr>

                <abbr title="Heshzad Android App"><a href="<?php echo get_option('home'); ?>/apps#android-app" class="smoothScroll"><img class="catbar-apps-item" src="<?php echo get_template_directory_uri(); ?>/images/app-android.png" alt="Android App"></a></abbr>


               <!--<abbr title="Sarsam WindowsPhone App"><a href="<?php echo get_option('home'); ?>/apps#wp-app" class="smoothScroll"><img class="catbar-apps-item" src="<?php echo get_template_directory_uri(); ?>/images/app-wp.png" alt="WP App"></a></abbr>

                <abbr title="Sarsam iOS App"><a href="<?php echo get_option('home'); ?>/apps#ios-app" class="smoothScroll"><img class="catbar-apps-item" src="<?php echo get_template_directory_uri(); ?>/images/app-ios.png" alt="iOS App"></a></abbr>-->

				</span>

            </div>

            

   

           