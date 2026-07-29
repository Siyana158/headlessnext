<?php
/**
 * The template for displaying single posts.
 *
 * @package HeadlessNext
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main hn-container">

	<?php
	while ( have_posts() ) :
		the_post();

		get_template_part( 'template-parts/content' );

		the_post_navigation(
			array(
				'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous:', 'headlessnext' ) . '</span> <span class="nav-title">%title</span>',
				'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next:', 'headlessnext' ) . '</span> <span class="nav-title">%title</span>',
				'class'     => 'hn-pagination hn-post-navigation',
			)
		);

		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}

	endwhile;
	?>

</main><!-- #primary -->

<?php
get_sidebar();
get_footer();
