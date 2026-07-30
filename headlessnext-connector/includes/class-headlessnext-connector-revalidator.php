<?php
/**
 * On-demand revalidation webhook.
 *
 * Fires a fire-and-forget HTTP request to the configured decoupled
 * frontend whenever a post is saved, so the frontend can revalidate
 * its own cache for that content. Entirely inert/no-op when no
 * Frontend URL has been configured on the settings page.
 *
 * @package HeadlessNext_Connector
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Hooks into save_post and notifies the configured frontend.
 */
class HeadlessNext_Connector_Revalidator {

	/**
	 * Wire up the save_post hook.
	 *
	 * @return void
	 */
	public function register_hooks() {
		add_action( 'save_post', array( $this, 'maybe_revalidate' ), 10, 3 );
	}

	/**
	 * Decide whether this save_post event should trigger a revalidation
	 * request, and send it if so.
	 *
	 * @param int     $post_id Post ID being saved.
	 * @param WP_Post $post    Post object being saved.
	 * @param bool    $update  Whether this is an existing post being updated.
	 * @return void
	 */
	public function maybe_revalidate( $post_id, $post, $update ) {
		unset( $update );

		// Bail out early and cheaply for the cases that should never fire.
		if ( ! $post instanceof WP_Post ) {
			return;
		}

		if ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ) {
			return;
		}

		if ( 'publish' !== $post->post_status ) {
			return;
		}

		if ( ! post_type_supports( $post->post_type, 'title' ) ) {
			// A reasonable proxy for "this is public, editorial content"
			// rather than an internal/utility post type.
			return;
		}

		$post_type_object = get_post_type_object( $post->post_type );
		if ( ! $post_type_object || empty( $post_type_object->public ) ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$settings = headlessnext_connector_get_settings();

		if ( empty( $settings['auto_revalidate'] ) ) {
			return;
		}

		if ( empty( $settings['frontend_url'] ) ) {
			// No frontend configured: stay completely inert.
			return;
		}

		$this->send_revalidation_request( $post, $settings );
	}

	/**
	 * Fire the actual outgoing webhook request.
	 *
	 * Uses blocking => false so this never slows down the editor's save
	 * request while waiting on a third-party frontend to respond.
	 *
	 * @param WP_Post $post     The post that was saved.
	 * @param array   $settings Plugin settings, as returned by
	 *                          headlessnext_connector_get_settings().
	 * @return void
	 */
	protected function send_revalidation_request( WP_Post $post, array $settings ) {
		$path = isset( $settings['revalidate_path'] ) ? $settings['revalidate_path'] : '/api/revalidate';
		$path = '/' . ltrim( (string) $path, '/' );

		$endpoint = untrailingslashit( $settings['frontend_url'] ) . $path;
		$endpoint = esc_url_raw( $endpoint );

		if ( empty( $endpoint ) || ! wp_http_validate_url( $endpoint ) ) {
			return;
		}

		$headers = array(
			'Content-Type' => 'application/json',
		);

		$body_payload = array(
			'post_id'   => $post->ID,
			'post_type' => $post->post_type,
			'slug'      => $post->post_name,
			'permalink' => get_permalink( $post ),
			'action'    => 'save_post',
			'site'      => home_url(),
			'tag'       => $post->post_type,
		);

		if ( 'page' === $post->post_type ) {
			$body_payload['path'] = '/' . $post->post_name;
		} elseif ( 'post' === $post->post_type ) {
			$body_payload['path'] = '/blog/' . $post->post_name;
		}

		/**
		 * Next.js HeadlessCore expects `secret` in the JSON body (not only a header).
		 * Pro plugin may add HMAC signing via the filter below.
		 */
		if ( ! empty( $settings['revalidate_secret'] ) ) {
			$body_payload['secret'] = $settings['revalidate_secret'];
			$headers['X-HeadlessNext-Secret'] = $settings['revalidate_secret'];
		}

		$body = wp_json_encode( $body_payload );

		/**
		 * Filters the arguments passed to wp_remote_post() for the
		 * revalidation webhook, allowing developers to customize the
		 * request (e.g. add auth headers) without modifying this plugin.
		 *
		 * @param array   $args Arguments for wp_remote_post().
		 * @param WP_Post $post The post that triggered the request.
		 */
		$args = apply_filters(
			'headlessnext_connector_revalidate_args',
			array(
				'method'      => 'POST',
				'timeout'     => 5,
				'blocking'    => false,
				'headers'     => $headers,
				'body'        => $body,
				'data_format' => 'body',
			),
			$post
		);

		wp_remote_post( $endpoint, $args );
	}
}
