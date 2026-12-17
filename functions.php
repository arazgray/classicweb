<?php
defined( 'ABSPATH' ) || exit;

function classicweb_setup() {
    load_theme_textdomain( 'classicweb', get_template_directory() . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'responsive-embeds' );
    register_nav_menu( 'primary', __( 'Primary navigation', 'classicweb' ) );
}
add_action( 'after_setup_theme', 'classicweb_setup' );

function classicweb_assets() {
    $version = wp_get_theme( get_template() )->get( 'Version' );
    $uri = get_template_directory_uri() . '/';
    $dependencies = array();
    wp_enqueue_style( 'classicweb-reset', $uri . 'reset.css', $dependencies, $version );
    $dependencies = array( 'classicweb-reset' );
    wp_enqueue_style( 'classicweb', $uri . 'style.css', $dependencies, $version );
    if ( ! is_rtl() ) {
        wp_add_inline_style( 'classicweb', '#main-container,h2,#content-archive-title,#content-notfound,.sidebar-menu-inside,.content-posts-top-description,.content-comments-item-content p,.comment-respond form textarea{direction:ltr;text-align:left}' );
    }
    $agent = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';
    $browser_style = stripos( $agent, 'Chrome' ) !== false ? 'style-chrome.css' : 'style-other.css';
    wp_enqueue_style( 'classicweb-browser', $uri . $browser_style, array( 'classicweb' ), $version );
    if ( is_child_theme() ) {
        wp_enqueue_style( 'classicweb-child', get_stylesheet_uri(), array( 'classicweb' ), wp_get_theme()->get( 'Version' ) );
    }
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'classicweb_assets' );

function classicweb_head() {
    if ( ! has_site_icon() && is_file( get_theme_file_path( 'favicon.ico' ) ) ) {
        printf( '<link rel="icon" href="%s">' . "\n", esc_url( get_theme_file_uri( 'favicon.ico' ) ) );
    }
    if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' )
        || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' ) ) {
        return;
    }

    $description = '';
    if ( is_home() || is_front_page() ) {
        $description = get_bloginfo( 'description' );
    } elseif ( is_singular() ) {
        $post = get_queried_object();
        if ( $post instanceof WP_Post && 'publish' === $post->post_status && '' === $post->post_password ) {
            $description = get_the_excerpt( $post );
        }
    } elseif ( is_category() || is_tag() ) {
        $description = term_description();
    }
    $description = apply_filters( 'classicweb_meta_description', wp_trim_words( strip_shortcodes( $description ), 28 ) );
    if ( is_string( $description ) && '' !== trim( $description ) ) {
        printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
    }
}
add_action( 'wp_head', 'classicweb_head', 5 );

function classicweb_widgets() {
    register_sidebar( array(
        'name'          => __( 'Sidebar Widgets', 'classicweb' ),
        'id'            => 'sidebar-widgets',
        'before_widget' => '<div class="sidebar-menu">',
        'after_widget'  => '</span></div>',
        'before_title'  => '<span class="sidebar-menu-title">',
        'after_title'   => '</span><span class="sidebar-menu-inside">',
    ) );
    register_sidebar( array(
        'name'          => __( 'Bottombar', 'classicweb' ),
        'id'            => 'bottombar',
        'before_widget' => '<div class="bottombar-menu">',
        'after_widget'  => '</span></div>',
        'before_title'  => '<span class="bottombar-menu-title">',
        'after_title'   => '</span><span class="bottombar-menu-inside">',
    ) );
}
add_action( 'widgets_init', 'classicweb_widgets' );

function classicweb_comment( $comment, $args, $depth ) {
    ?>
    <li <?php comment_class( '', $comment ); ?> id="comment-<?php comment_ID(); ?>">
        <div class="content-comments-item">
            <span class="commenter-name" dir="auto"><?php echo get_comment_author_link( $comment ); ?></span>
            <?php comment_text( $comment ); ?>
            <?php if ( '0' === $comment->comment_approved ) : ?>
                <em><?php esc_html_e( 'Your comment is awaiting moderation.', 'classicweb' ); ?></em>
            <?php endif; ?>
            <?php comment_reply_link( array_merge( $args, array( 'depth' => $depth ) ), $comment ); ?>
        </div>
    <?php
}
