<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'classicweb' ); ?></a>
<header class="masthead">
<div class="shell brand">

	<?php the_custom_logo(); ?>
	<?php if ( is_home() && is_front_page() ) : ?>
		<h1 class="site-name"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></h1>
	<?php else : ?>
		<p class="site-name"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></p>
	<?php endif; ?>
	<?php if ( get_bloginfo( 'description' ) ) : ?>
		<p class="tagline" dir="auto"><?php bloginfo( 'description' ); ?></p>
	<?php endif; ?>
	<div class="header-search"><?php get_search_form(); ?></div>
</div>
<nav class="site-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'classicweb' ); ?>">
	<div class="shell">
		<a class="nav-home" href="<?php echo esc_url( home_url( '/' ) ); ?>"<?php echo is_front_page() ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'Home', 'classicweb' ); ?></a>
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'depth'          => 2,
			)
		);
		?>
		<a class="nav-extra" href="<?php echo esc_url( get_feed_link() ); ?>"><?php esc_html_e( 'RSS', 'classicweb' ); ?></a>
	</div>
</nav>
<nav class="category-nav" aria-label="<?php esc_attr_e( 'Categories', 'classicweb' ); ?>">
	<ul class="shell">
		<?php wp_list_categories( array( 'title_li' => '', 'depth' => 1, 'show_option_none' => '' ) ); ?>
	</ul>
</nav>
</header>
