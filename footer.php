<footer class="site-footer">
	<div class="shell">
		<?php dynamic_sidebar( 'bottombar' ); ?>
		<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
			<span aria-hidden="true"> · </span><a href="<?php echo esc_url( get_feed_link() ); ?>"><?php esc_html_e( 'RSS feed', 'classicweb' ); ?></a></p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
