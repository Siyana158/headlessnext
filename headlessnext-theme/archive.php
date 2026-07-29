<?php
/**
 * The template for displaying archive pages (category, tag, date, author, etc).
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
			<h1 class="hn-archive-title"><?php the_archive_title(); ?></h1>
			<?php
			$headlessnext_archive_description = get_the_archive_description();
			if ( $headlessnext_archive_description ) :
				?>
				<div class="hn-archive-description"><?php echo wp_kses_post( $headlessnext_archive_description ); ?></div>
			<?php endif; ?>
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
