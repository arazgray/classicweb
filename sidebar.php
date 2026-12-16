<aside class="sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'classicweb' ); ?>">

	<?php if ( ! dynamic_sidebar( 'sidebar-widgets' ) ) : ?>
		<section class="widget">
			<h2><?php esc_html_e( 'About', 'classicweb' ); ?></h2>
			<p dir="auto"><?php bloginfo( 'description' ); ?></p>
			<a href="<?php echo esc_url( get_feed_link() ); ?>"><?php esc_html_e( 'RSS feed', 'classicweb' ); ?></a>
		</section>
		<section class="widget">
			<h2><?php esc_html_e( 'Archives', 'classicweb' ); ?></h2>
			<ul><?php wp_get_archives( array( 'limit' => 6 ) ); ?></ul>
		</section>
	<?php endif; ?>
</aside>
