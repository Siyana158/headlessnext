<?php
/**
 * The template for displaying 404 pages (not found).
 *
 * @package HeadlessNext
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main hn-container hn-error-404">

	<header class="hn-page-header">
		<h1 class="hn-page-title"><?php esc_html_e( 'Page not found', 'headlessnext' ); ?></h1>
	</header>

	<div class="hn-entry-content">
		<p>
			<?php esc_html_e( 'It looks like nothing was found at this location. Maybe try a search?', 'headlessnext' ); ?>
		</p>

		<?php get_search_form(); ?>
	</div>

</main><!-- #primary -->

<?php
get_footer();
