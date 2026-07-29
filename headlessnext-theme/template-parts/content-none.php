<?php
/**
 * Template part shown when no content is found.
 *
 * @package HeadlessNext
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="hn-no-results">

	<header class="hn-entry-header">
		<h1 class="hn-page-title"><?php esc_html_e( 'Nothing found', 'headlessnext' ); ?></h1>
	</header>

	<div class="hn-entry-content">
		<?php if ( is_search() ) : ?>
			<p>
				<?php esc_html_e( 'Sorry, nothing matched your search terms. Please try again with different keywords.', 'headlessnext' ); ?>
			</p>
			<?php get_search_form(); ?>
		<?php elseif ( is_home() && current_user_can( 'publish_posts' ) ) : ?>
			<p>
				<?php
				printf(
					wp_kses(
						/* translators: 1: link to WP admin new post page. */
						__( 'Ready to publish your first post? <a href="%1$s">Get started here</a>.', 'headlessnext' ),
						array( 'a' => array( 'href' => array() ) )
					),
					esc_url( admin_url( 'post-new.php' ) )
				);
				?>
			</p>
		<?php else : ?>
			<p><?php esc_html_e( 'It looks like nothing was found at this location. Try searching below.', 'headlessnext' ); ?></p>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</div>

</section>
