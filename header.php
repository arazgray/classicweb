<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>


        <div id="main-container">



        <header id="header" class="center">

            <span id="header-top"></span>

            <div id="header-inside" class="center">

                <div id="header-search">

                    <form role="search" method="get" id="searchform" class="searchform" action="<?php echo esc_url( home_url() ); ?>">

                        <input id="header-search-textbox" type="search" name="s" placeholder="<?php esc_attr_e( 'Search', 'classicweb' ); ?>" aria-label="<?php esc_attr_e( 'Search', 'classicweb' ); ?>">

                        <input id="header-search-button" type="submit" value="" aria-label="<?php esc_attr_e( 'Search', 'classicweb' ); ?>">

                    </form>

                </div>

                <div id="header-info">

                    <h1><?php bloginfo('name'); ?></h1>

                    <span id="header-info-description"><?php bloginfo('description'); ?></span>

                </div>

            </div>

        </header>



            <nav id="navbar" aria-label="<?php esc_attr_e( 'Primary navigation', 'classicweb' ); ?>">

                <div class="center" id="navbar-inside">

                    <img src="<?php echo get_template_directory_uri();?>/images/navbar-break.png" height="38px" width="2px">

                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'classicweb' ); ?></a>

                    <?php wp_nav_menu( array( 'theme_location' => 'primary', 'link_after' => '<img alt="" src="' . esc_url( get_theme_file_uri( 'images/navbar-break.png' ) ) . '">' ) ); ?>

                    <img src="<?php echo get_template_directory_uri();?>/images/navbar-break.png" height="38px" width="2px">

                </div>

            </nav>





            <div id="catbar" class="center">



            <ul>

            <?php wp_list_categories('orderby=id&title_li=&use_desc_for_title=1'); ?>

            </ul>



             <span id="catbar-rss">

                    <a href="<?php echo esc_url( get_feed_link() ); ?>"><img id="catbar-rss-img" src="<?php echo get_template_directory_uri(); ?>/images/rss.png" alt="rss"></a>

                </span>

                <span id="catbar-apps">

                <abbr title="Heshzad on Flipboard"><a href="<?php echo esc_url( home_url( '/' ) ); ?>apps#flipboard" class="smoothScroll"><img class="catbar-apps-item" src="<?php echo get_template_directory_uri(); ?>/images/app-flipboard.png" alt="Android App"></a></abbr>

                <abbr title="Heshzad on Google Currents"><a href="<?php echo esc_url( home_url( '/' ) ); ?>apps#google-current" class="smoothScroll"><img class="catbar-apps-item" src="<?php echo get_template_directory_uri(); ?>/images/app-current.png" alt="Current"></a></abbr>

                <abbr title="Heshzad Android App"><a href="<?php echo esc_url( home_url( '/' ) ); ?>apps#android-app" class="smoothScroll"><img class="catbar-apps-item" src="<?php echo get_template_directory_uri(); ?>/images/app-android.png" alt="Android App"></a></abbr>




                </span>

            </div>
