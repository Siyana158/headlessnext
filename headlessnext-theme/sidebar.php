<?php
/**
 * The sidebar containing the main widget area.
 *
 * Only renders when the "Sidebar" widget area has at least one widget,
 * so pages/posts stay single-column by default until an editor adds
 * something via Appearance > Widgets.
 *
 * @package HeadlessNext
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>
<aside id="secondary" class="widget-area hn-container" aria-label="<?php esc_attr_e( 'Sidebar', 'headlessnext' ); ?>">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
