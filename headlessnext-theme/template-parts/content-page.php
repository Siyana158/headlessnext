<?php
/**
 * Template part for displaying page content in page.php.
 *
 * @package HeadlessNext
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'hn-entry' ); ?>>

	<header class="hn-entry-header">
		<?php the_title( '<h1 class="hn-entry-title hn-page-title">', '</h1>' ); ?>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="hn-entry-thumbnail">
			<?php the_post_thumbnail( 'large' ); ?>
		</div>
	<?php endif; ?>

	<div class="hn-entry-content">
		<?php
		the_content();

		wp_link_pages(
			array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'headlessnext' ),
				'after'  => '</div>',
			)
		);
		?>
	</div>

</article>
