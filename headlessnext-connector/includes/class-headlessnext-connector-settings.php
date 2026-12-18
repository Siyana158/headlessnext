<?php
/**
 * Settings > HeadlessNext Connector admin page & Admin Bar features.
 *
 * @package HeadlessNext_Connector
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers and renders the plugin's settings page, AJAX connection test, and Admin Bar node.
 */
class HeadlessNext_Connector_Settings {

	/**
	 * Settings page slug.
	 *
	 * @var string
	 */
	const PAGE_SLUG = 'headlessnext-connector';

	/**
	 * Settings API option group.
	 *
	 * @var string
	 */
	const OPTION_GROUP = 'headlessnext_connector_group';

	/**
	 * Wire up admin_menu, admin_init, ajax, and admin_bar hooks.
	 *
	 * @return void
	 */
	public function register_hooks() {
		add_action( 'admin_menu', array( $this, 'add_settings_page' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'wp_ajax_headlessnext_connector_test_ping', array( $this, 'ajax_test_connection' ) );
		add_action( 'admin_bar_menu', array( $this, 'add_admin_bar_node' ), 90 );
		add_action( 'admin_init', array( $this, 'handle_manual_admin_revalidate' ) );
	}

	/**
	 * Add the "HeadlessNext Connector" item under Settings.
	 *
	 * @return void
	 */
	public function add_settings_page() {
		add_options_page(
			__( 'HeadlessNext Connector', 'headlessnext-connector' ),
			__( 'HeadlessNext Connector', 'headlessnext-connector' ),
			'manage_options',
			self::PAGE_SLUG,
			array( $this, 'render_settings_page' )
		);
	}

	/**
	 * Register the setting, its sanitize callback, and its fields/sections.
	 *
	 * @return void
	 */
	public function register_settings() {
		register_setting(
			self::OPTION_GROUP,
			HEADLESSNEXT_CONNECTOR_OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize_settings' ),
				'default'           => array(),
			)
		);

		add_settings_section(
			'headlessnext_connector_main',
			__( 'Decoupled Frontend', 'headlessnext-connector' ),
			array( $this, 'render_section_intro' ),
			self::PAGE_SLUG
		);

		add_settings_field(
			'frontend_url',
			__( 'Frontend URL', 'headlessnext-connector' ),
			array( $this, 'render_frontend_url_field' ),
			self::PAGE_SLUG,
			'headlessnext_connector_main'
		);

		add_settings_field(
			'revalidate_path',
			__( 'Revalidation Path', 'headlessnext-connector' ),
			array( $this, 'render_revalidate_path_field' ),
			self::PAGE_SLUG,
			'headlessnext_connector_main'
		);

		add_settings_field(
			'revalidate_secret',
			__( 'Revalidation Secret', 'headlessnext-connector' ),
			array( $this, 'render_revalidate_secret_field' ),
			self::PAGE_SLUG,
			'headlessnext_connector_main'
		);

		add_settings_field(
			'auto_revalidate',
			__( 'Automatic Revalidation', 'headlessnext-connector' ),
			array( $this, 'render_auto_revalidate_field' ),
			self::PAGE_SLUG,
			'headlessnext_connector_main'
		);
	}

	/**
	 * Sanitize and validate all settings fields before they are saved.
	 *
	 * @param array $input Raw submitted values.
	 * @return array Sanitized values.
	 */
	public function sanitize_settings( $input ) {
		$output = headlessnext_connector_get_settings();

		if ( ! is_array( $input ) ) {
			$input = array();
		}

		if ( isset( $input['frontend_url'] ) ) {
			$raw_url = trim( (string) $input['frontend_url'] );

			if ( '' === $raw_url ) {
				$output['frontend_url'] = '';
			} else {
				$sanitized_url = esc_url_raw( $raw_url );

				if ( '' === $sanitized_url || ! wp_http_validate_url( $sanitized_url ) ) {
					add_settings_error(
						HEADLESSNEXT_CONNECTOR_OPTION,
						'headlessnext_invalid_frontend_url',
						__( 'Frontend URL must be a valid, complete URL (e.g. https://example.com). The previous value was kept.', 'headlessnext-connector' )
					);
				} else {
					$output['frontend_url'] = untrailingslashit( $sanitized_url );
				}
			}
		}

		if ( isset( $input['revalidate_path'] ) ) {
			$path                      = sanitize_text_field( wp_unslash( $input['revalidate_path'] ) );
			$path                      = '/' . ltrim( $path, '/' );
			$output['revalidate_path'] = ( '/' === $path ) ? '/api/revalidate' : $path;
		}

		if ( isset( $input['revalidate_secret'] ) ) {
			$output['revalidate_secret'] = sanitize_text_field( wp_unslash( $input['revalidate_secret'] ) );
		}

		$output['auto_revalidate'] = ! empty( $input['auto_revalidate'] );

		return $output;
	}

	/**
	 * Intro copy for the settings section.
	 *
	 * @return void
	 */
	public function render_section_intro() {
		echo '<p>' . esc_html__( 'Point WordPress at a decoupled front end (e.g. a Next.js, Nuxt, or other JAMstack app) so this site can notify it when content changes.', 'headlessnext-connector' ) . '</p>';
	}

	/**
	 * Render the Frontend URL text field.
	 *
	 * @return void
	 */
	public function render_frontend_url_field() {
		$settings = headlessnext_connector_get_settings();
		?>
		<input
			type="url"
			class="regular-text code"
			id="headlessnext_frontend_url"
			name="<?php echo esc_attr( HEADLESSNEXT_CONNECTOR_OPTION ); ?>[frontend_url]"
			value="<?php echo esc_attr( $settings['frontend_url'] ); ?>"
			placeholder="https://example.com"
			autocomplete="off"
		/>
		<p class="description">
			<?php esc_html_e( 'The base URL of your decoupled front end. Leave blank to disable all outgoing requests from this plugin.', 'headlessnext-connector' ); ?>
		</p>
		<?php
	}

	/**
	 * Render the revalidation path text field.
	 *
	 * @return void
	 */
	public function render_revalidate_path_field() {
		$settings = headlessnext_connector_get_settings();
		?>
		<input
			type="text"
			class="regular-text code"
			id="headlessnext_revalidate_path"
			name="<?php echo esc_attr( HEADLESSNEXT_CONNECTOR_OPTION ); ?>[revalidate_path]"
			value="<?php echo esc_attr( $settings['revalidate_path'] ); ?>"
			placeholder="/api/revalidate"
			autocomplete="off"
		/>
		<p class="description">
			<?php esc_html_e( 'The path on your frontend that accepts revalidation requests. Appended to the Frontend URL above.', 'headlessnext-connector' ); ?>
		</p>
		<?php
	}

	/**
	 * Render the revalidation secret text field.
	 *
	 * @return void
	 */
	public function render_revalidate_secret_field() {
		$settings = headlessnext_connector_get_settings();
		?>
		<input
			type="text"
			class="regular-text code"
			id="headlessnext_revalidate_secret"
			name="<?php echo esc_attr( HEADLESSNEXT_CONNECTOR_OPTION ); ?>[revalidate_secret]"
			value="<?php echo esc_attr( $settings['revalidate_secret'] ); ?>"
			autocomplete="off"
		/>
		<p class="description">
			<?php esc_html_e( 'Required for Next.js /api/revalidate. Sent in the JSON body as `secret` (and as X-HeadlessNext-Secret for compatibility). Must match REVALIDATION_SECRET in your frontend .env.', 'headlessnext-connector' ); ?>
		</p>
		<?php
	}

	/**
	 * Render the auto-revalidate checkbox.
	 *
	 * @return void
	 */
	public function render_auto_revalidate_field() {
		$settings = headlessnext_connector_get_settings();
		?>
		<label for="headlessnext_auto_revalidate">
			<input
				type="checkbox"
				id="headlessnext_auto_revalidate"
				name="<?php echo esc_attr( HEADLESSNEXT_CONNECTOR_OPTION ); ?>[auto_revalidate]"
				value="1"
				<?php checked( ! empty( $settings['auto_revalidate'] ) ); ?>
			/>
			<?php esc_html_e( 'Automatically ping the frontend whenever a post or page is published or updated.', 'headlessnext-connector' ); ?>
		</label>
		<?php
	}

	/**
	 * AJAX Handler to test connection to the configured Frontend URL.
	 *
	 * @return void
	 */
	public function ajax_test_connection() {
		check_ajax_referer( 'headlessnext_connector_test_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'headlessnext-connector' ) ) );
		}

		$settings = headlessnext_connector_get_settings();

		if ( empty( $settings['frontend_url'] ) ) {
			wp_send_json_error( array( 'message' => __( 'Please enter and save a Frontend URL first.', 'headlessnext-connector' ) ) );
		}

		$path     = ! empty( $settings['revalidate_path'] ) ? $settings['revalidate_path'] : '/api/revalidate';
		$path     = '/' . ltrim( (string) $path, '/' );
		$endpoint = esc_url_raw( untrailingslashit( $settings['frontend_url'] ) . $path );

		$headers = array( 'Content-Type' => 'application/json' );
		$body    = array(
			'action' => 'test_connection',
			'site'   => home_url(),
		);

		if ( ! empty( $settings['revalidate_secret'] ) ) {
			$body['secret']                   = $settings['revalidate_secret'];
			$headers['X-HeadlessNext-Secret'] = $settings['revalidate_secret'];
		}

		$response = wp_remote_post(
			$endpoint,
			array(
				'method'    => 'POST',
				'timeout'   => 8,
				'blocking'  => true,
				'headers'   => $headers,
				'body'      => wp_json_encode( $body ),
				'sslverify' => apply_filters( 'https_local_ssl_verify', true ),
			)
		);

		if ( is_wp_error( $response ) ) {
			wp_send_json_error( array( 'message' => sprintf( __( 'Connection failed: %s', 'headlessnext-connector' ), $response->get_error_message() ) ) );
		}

		$code = wp_remote_retrieve_response_code( $response );
		if ( $code >= 200 && $code < 300 ) {
			wp_send_json_success( array( 'message' => sprintf( __( 'Success! Next.js endpoint responded with HTTP %d OK.', 'headlessnext-connector' ), $code ) ) );
		} else {
			wp_send_json_error( array( 'message' => sprintf( __( 'Endpoint responded with HTTP status code %d.', 'headlessnext-connector' ), $code ) ) );
		}
	}

	/**
	 * Add a shortcut to the Top Admin Bar.
	 *
	 * @param WP_Admin_Bar $wp_admin_bar Admin bar object.
	 * @return void
	 */
	public function add_admin_bar_node( $wp_admin_bar ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$settings = headlessnext_connector_get_settings();
		if ( empty( $settings['frontend_url'] ) ) {
			return;
		}

		$revalidate_url = wp_nonce_url(
			add_query_arg( 'headlessnext_action', 'manual_revalidate', admin_url() ),
			'headlessnext_manual_revalidate'
		);

		$wp_admin_bar->add_node(
			array(
				'id'    => 'headlessnext-revalidate',
				'title' => '<span class="ab-icon dashicons dashicons-update"></span> ' . esc_html__( 'Revalidate Frontend', 'headlessnext-connector' ),
				'href'  => $revalidate_url,
				'meta'  => array(
					'title' => __( 'Trigger On-Demand ISR Revalidation on your decoupled frontend', 'headlessnext-connector' ),
				),
			)
		);
	}

	/**
	 * Handle manual revalidate action from the Admin Bar node.
	 *
	 * @return void
	 */
	public function handle_manual_admin_revalidate() {
		if ( ! isset( $_GET['headlessnext_action'] ) || 'manual_revalidate' !== $_GET['headlessnext_action'] ) {
			return;
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		check_admin_referer( 'headlessnext_manual_revalidate' );

		$settings   = headlessnext_connector_get_settings();
		$revalidator = new HeadlessNext_Connector_Revalidator();

		// Trigger home page revalidation
		$dummy_post = new WP_Post( (object) array( 'ID' => 0, 'post_type' => 'page', 'post_name' => 'home', 'post_status' => 'publish' ) );
		$revalidator->maybe_revalidate( 0, $dummy_post, true );

		add_action(
			'admin_notices',
			function () {
				echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( '⚡ Frontend revalidation request dispatched successfully!', 'headlessnext-connector' ) . '</p></div>';
			}
		);
	}

	/**
	 * Render the full settings page, including the form and Test Connection JS.
	 *
	 * @return void
	 */
	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'HeadlessNext Connector', 'headlessnext-connector' ); ?></h1>

			<p>
				<a href="https://aarudhra.online/headlessnext-connector-pro/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Buy Pro', 'headlessnext-connector' ); ?></a>
				&nbsp;|&nbsp;
				<a href="https://aaru.live/free" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Free products', 'headlessnext-connector' ); ?></a>
				&nbsp;|&nbsp;
				<a href="https://aaru.live/documentation/headlessnext-connector-pro" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Docs', 'headlessnext-connector' ); ?></a>
			</p>

			<form action="options.php" method="post">
				<?php
				settings_fields( self::OPTION_GROUP );
				do_settings_sections( self::PAGE_SLUG );
				?>
				<div style="margin-top: 20px; display: flex; align-items: center; gap: 12px;">
					<?php submit_button( __( 'Save Settings', 'headlessnext-connector' ), 'primary', 'submit', false ); ?>
					<button type="button" id="headlessnext-test-btn" class="button button-secondary">
						<?php esc_html_e( '⚡ Test Connection', 'headlessnext-connector' ); ?>
					</button>
					<span id="headlessnext-test-spinner" class="spinner" style="float: none;"></span>
				</div>
			</form>

			<div id="headlessnext-test-result" style="margin-top: 15px; display: none;"></div>
		</div>

		<script>
		jQuery(document).ready(function($) {
			$('#headlessnext-test-btn').on('click', function(e) {
				e.preventDefault();
				var $btn = $(this);
				var $spinner = $('#headlessnext-test-spinner');
				var $result = $('#headlessnext-test-result');

				$btn.prop('disabled', true);
				$spinner.addClass('is-active');
				$result.hide().removeClass('notice-success notice-error notice').text('');

				$.post(ajaxurl, {
					action: 'headlessnext_connector_test_ping',
					nonce: '<?php echo esc_js( wp_create_nonce( 'headlessnext_connector_test_nonce' ) ); ?>'
				}, function(response) {
					$btn.prop('disabled', false);
					$spinner.removeClass('is-active');
					$result.addClass('notice ' + (response.success ? 'notice-success' : 'notice-error'))
						   .html('<p>' + response.data.message + '</p>')
						   .slideDown();
				}).fail(function() {
					$btn.prop('disabled', false);
					$spinner.removeClass('is-active');
					$result.addClass('notice notice-error')
						   .html('<p><?php echo esc_js( __( 'Server error occurred while testing connection.', 'headlessnext-connector' ) ); ?></p>')
						   .slideDown();
				});
			});
		});
		</script>
		<?php
	}
}
