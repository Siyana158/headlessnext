<?php
/**
 * The template for displaying comments.
 *
 * This file is included by comments_template() and only loads on
 * singular templates where comments are open or comments exist,
 * matching WordPress core's expected guard.
 *
 * @package HeadlessNext
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="hn-comments">

	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			$headlessnext_comment_count = get_comments_number();
			if ( 1 === (int) $headlessnext_comment_count ) {
				esc_html_e( 'One comment', 'headlessnext' );
			} else {
				printf(
					/* translators: %s: number of comments. */
					esc_html( _n( '%s comment', '%s comments', $headlessnext_comment_count, 'headlessnext' ) ),
					esc_html( number_format_i18n( $headlessnext_comment_count ) )
				);
			}
			?>
		</h2>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'      => 'ol',
					'short_ping' => true,
				)
			);
			?>
		</ol>

		<?php
		the_comments_pagination(
			array(
				'prev_text' => esc_html__( '&larr; Older comments', 'headlessnext' ),
				'next_text' => esc_html__( 'Newer comments &rarr;', 'headlessnext' ),
			)
		);
		?>

	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'headlessnext' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form();
	?>

</div><!-- #comments -->
