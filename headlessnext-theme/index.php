<?php
/**
 * The main template file.
 *
 * Used as a fallback for every other template file, and as the
 * blog posts index when no front page is configured.
 *
 * @package HeadlessNext
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main hn-container">

	<?php if ( have_posts() ) : ?>

		<?php if ( is_home() && ! is_front_page() ) : ?>
			<header class="hn-page-header">
				<h1 class="hn-archive-title"><?php single_post_title(); ?></h1>
			</header>
		<?php endif; ?>

		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/content' );
		endwhile;

		the_posts_navigation(
			array(
				'prev_text' => esc_html__( '&larr; Older posts', 'headlessnext' ),
				'next_text' => esc_html__( 'Newer posts &rarr;', 'headlessnext' ),
				'class'     => 'hn-pagination',
			)
		);

	else :

		get_template_part( 'template-parts/content', 'none' );

	endif;
	?>

</main><!-- #primary -->

<?php
get_sidebar();
get_footer();
