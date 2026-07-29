<?php
/**
 * Template for the search form.
 *
 * @package HeadlessNext
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$headlessnext_unique_id = wp_unique_id( 'search-form-' );
?>
<form role="search" method="get" class="hn-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $headlessnext_unique_id ); ?>">
		<span class="screen-reader-text"><?php esc_html_e( 'Search for:', 'headlessnext' ); ?></span>
		<input type="search" id="<?php echo esc_attr( $headlessnext_unique_id ); ?>" class="search-field"
			placeholder="<?php echo esc_attr_x( 'Search &hellip;', 'placeholder', 'headlessnext' ); ?>"
			value="<?php echo esc_attr( get_search_query() ); ?>" name="s" />
	</label>
	<button type="submit" class="search-submit">
		<?php echo esc_html_x( 'Search', 'submit button', 'headlessnext' ); ?>
	</button>
</form>
