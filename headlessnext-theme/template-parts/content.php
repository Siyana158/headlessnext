<?php
/**
 * Template part for displaying posts in loops (index, archive, search).
 *
 * @package HeadlessNext
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'hn-entry' ); ?>>

	<header class="hn-entry-header">
		<?php
		if ( is_singular() ) :
			the_title( '<h1 class="hn-entry-title">', '</h1>' );
		else :
			the_title(
				sprintf(
					'<h2 class="hn-entry-title"><a href="%s" rel="bookmark">',
					esc_url( get_permalink() )
				),
				'</a></h2>'
			);
		endif;
		?>

		<div class="hn-entry-meta">
			<?php headlessnext_posted_on(); ?>
		</div>
	</header>

	<?php if ( has_post_thumbnail() && ! is_singular() ) : ?>
		<div class="hn-entry-thumbnail">
			<a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
				<?php the_post_thumbnail( 'headlessnext-card' ); ?>
			</a>
		</div>
	<?php elseif ( has_post_thumbnail() ) : ?>
		<div class="hn-entry-thumbnail">
			<?php the_post_thumbnail( 'large' ); ?>
		</div>
	<?php endif; ?>

	<div class="<?php echo is_singular() ? 'hn-entry-content' : 'hn-entry-summary'; ?>">
		<?php
		if ( is_singular() ) {
			the_content();

			wp_link_pages(
				array(
					'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'headlessnext' ),
					'after'  => '</div>',
				)
			);
		} else {
			the_excerpt();
			?>
			<a class="hn-read-more" href="<?php the_permalink(); ?>">
				<?php
				printf(
					/* translators: %s: post title, hidden visually for screen readers. */
					esc_html__( 'Continue reading %s', 'headlessnext' ),
					'<span class="screen-reader-text">' . esc_html( get_the_title() ) . '</span>'
				);
				?>
			</a>
			<?php
		}
		?>
	</div>

	<footer class="hn-entry-footer">
		<?php headlessnext_entry_footer(); ?>
	</footer>

</article>
