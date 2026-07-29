<?php
/**
 * The template for displaying search results.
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

		<header class="hn-page-header">
			<h1 class="hn-archive-title">
				<?php
				printf(
					/* translators: %s: search query. */
					esc_html__( 'Search results for: %s', 'headlessnext' ),
					'<span>' . esc_html( get_search_query() ) . '</span>'
				);
				?>
			</h1>
		</header>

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
