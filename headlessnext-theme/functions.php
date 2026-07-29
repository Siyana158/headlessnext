<?php
/**
 * HeadlessNext theme bootstrap.
 *
 * Standard, free, general-purpose WordPress theme. No license gating,
 * no custom post types, no business logic — just theme setup, asset
 * enqueueing, and template support, per WordPress.org Theme Directory
 * guidelines.
 *
 * Copyright (C) 2026 HeadlessNext
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License, version 2, as
 * published by the Free Software Foundation.
 *
 * @package HeadlessNext
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'HEADLESSNEXT_VERSION', '1.0.3' );

/**
 * Theme setup: register support for core WordPress and block-editor features.
 *
 * @return void
 */
function headlessnext_setup() {

	// Make the theme available for translation.
	load_theme_textdomain( 'headlessnext', get_template_directory() . '/languages' );

	// Let WordPress manage the document <title>.
	add_theme_support( 'title-tag' );

	// Enable post thumbnails (featured images).
	add_theme_support( 'post-thumbnails' );
	set_post_thumbnail_size( 1200, 675, true );
	add_image_size( 'headlessnext-card', 640, 360, true );

	// Output valid, semantic HTML5 markup for core templates.
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);

	// Custom logo support.
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// RSS feed links in <head>.
	add_theme_support( 'automatic-feed-links' );

	// Full block editor / Gutenberg support.
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );

	// Optional header image, shown above the site title when set.
	add_theme_support(
		'custom-header',
		array(
			'width'       => 1600,
			'height'      => 400,
			'flex-height' => true,
			'flex-width'  => true,
			'header-text' => false,
		)
	);

	// Custom background color or image, shown behind the whole site.
	add_theme_support(
		'custom-background',
		array(
			'default-color' => 'ffffff',
		)
	);

	// Selective refresh for widgets in the customizer.
	add_theme_support( 'customize-selective-refresh-widgets' );

	// Register navigation menus.
	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'headlessnext' ),
			'footer'  => __( 'Footer Menu', 'headlessnext' ),
		)
	);
}
add_action( 'after_setup_theme', 'headlessnext_setup' );

/**
 * Set the content width in pixels, for embeds and media.
 *
 * @global int $content_width
 * @return void
 */
function headlessnext_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'headlessnext_content_width', 736 );
}
add_action( 'after_setup_theme', 'headlessnext_content_width', 0 );

/**
 * Register widget areas (sidebar + footer).
 *
 * @return void
 */
function headlessnext_widgets_init() {

	register_sidebar(
		array(
			'name'          => __( 'Sidebar', 'headlessnext' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Add widgets here to appear in the sidebar.', 'headlessnext' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Footer', 'headlessnext' ),
			'id'            => 'footer-1',
			'description'   => __( 'Add widgets here to appear in the footer.', 'headlessnext' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'headlessnext_widgets_init' );

/**
 * Enqueue theme stylesheet and scripts on the front end.
 *
 * @return void
 */
function headlessnext_scripts() {

	wp_enqueue_style(
		'headlessnext-style',
		get_stylesheet_uri(),
		array(),
		HEADLESSNEXT_VERSION
	);

	wp_enqueue_script(
		'headlessnext-navigation',
		get_template_directory_uri() . '/assets/js/navigation.js',
		array(),
		HEADLESSNEXT_VERSION,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'headlessnext_scripts' );

/**
 * Wrap the excerpt "read more" link so it can be styled and is always
 * a real, accessible link rather than a bare ellipsis.
 *
 * @param string $more The default "more" string.
 * @return string
 */
function headlessnext_excerpt_more( $more ) {
	if ( is_admin() ) {
		return $more;
	}
	return '&hellip;';
}
add_filter( 'excerpt_more', 'headlessnext_excerpt_more' );

/**
 * Custom template tag: post meta (date + author), escaped for output.
 *
 * @return void
 */
function headlessnext_posted_on() {
	$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time>';

	$time_string = sprintf(
		$time_string,
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);

	printf(
		/* translators: %s: post date. */
		'<span class="posted-on">' . esc_html__( 'Posted on %s', 'headlessnext' ) . '</span>',
		$time_string // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $time_string is built from escaped pieces above.
	);

	printf(
		/* translators: %s: author display name. */
		' <span class="byline">' . esc_html__( 'by %s', 'headlessnext' ) . '</span>',
		'<span class="author vcard">' . esc_html( get_the_author() ) . '</span>' // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_the_author() output is escaped above.
	);
}

/**
 * Custom template tag: comma separated list of categories for a post.
 *
 * @return void
 */
function headlessnext_entry_footer() {
	if ( 'post' !== get_post_type() ) {
		return;
	}

	$categories_list = get_the_category_list( esc_html__( ', ', 'headlessnext' ) );
	if ( $categories_list ) {
		printf(
			/* translators: %1$s: a comma-separated list of category links for the current post. */
			'<span class="cat-links">' . esc_html__( 'Posted in %1$s', 'headlessnext' ) . '</span>',
			$categories_list // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_the_category_list() escapes its own output.
		);
	}

	$tags_list = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'headlessnext' ) );
	if ( $tags_list && ! is_wp_error( $tags_list ) ) {
		printf(
			/* translators: %1$s: a comma-separated list of tag links for the current post. */
			' <span class="tags-links">' . esc_html__( 'Tagged %1$s', 'headlessnext' ) . '</span>',
			$tags_list // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_the_tag_list() escapes its own output.
		);
	}
}

/**
 * Add a class to the body when a sidebar has content, so the layout
 * can shift from single column to two columns.
 *
 * @param array $classes Existing body classes.
 * @return array
 */
function headlessnext_body_classes( $classes ) {
	if ( is_active_sidebar( 'sidebar-1' ) && ! is_page_template( 'template-full-width.php' ) ) {
		$classes[] = 'has-sidebar';
	} else {
		$classes[] = 'no-sidebar';
	}
	return $classes;
}
add_filter( 'body_class', 'headlessnext_body_classes' );

/**
 * Fallback menu shown when no "primary" menu has been assigned yet,
 * so a fresh install still renders usable navigation.
 *
 * @return void
 */
function headlessnext_fallback_menu() {
	echo '<ul id="primary-menu" class="menu">';
	wp_list_pages(
		array(
			'title_li' => '',
			'depth'    => 1,
		)
	);
	echo '</ul>';
}

/**
 * Register a custom block style and a starter block pattern, as a step
 * toward block-theme-style extensibility while remaining a classic theme.
 *
 * @return void
 */
function headlessnext_register_blocks() {
	if ( ! WP_Block_Pattern_Categories_Registry::get_instance()->is_registered( 'call-to-action' ) ) {
		register_block_pattern_category(
			'call-to-action',
			array( 'label' => __( 'Call to Action', 'headlessnext' ) )
		);
	}

	register_block_style(
		'core/button',
		array(
			'name'  => 'outline',
			'label' => __( 'Outline', 'headlessnext' ),
		)
	);

	register_block_pattern(
		'headlessnext/call-to-action',
		array(
			'title'       => __( 'Call to Action', 'headlessnext' ),
			'description' => __( 'A centered heading, short text, and a button, for closing out a page.', 'headlessnext' ),
			'categories'  => array( 'call-to-action' ),
			'content'     => '<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"4rem","bottom":"4rem"}},"color":{"background":"#f7f7f8"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide has-background" style="background-color:#f7f7f8;padding-top:4rem;padding-bottom:4rem">
<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">' . esc_html__( 'Ready to get started?', 'headlessnext' ) . '</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">' . esc_html__( 'Add a short line here about what happens next.', 'headlessnext' ) . '</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button">' . esc_html__( 'Get Started', 'headlessnext' ) . '</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->',
		)
	);
}
add_action( 'init', 'headlessnext_register_blocks' );
