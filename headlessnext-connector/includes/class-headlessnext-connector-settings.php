<?php
/**
 * Settings > HeadlessNext Connector admin page.
 *
 * @package HeadlessNext_Connector
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers and renders the plugin's settings page using the Settings API.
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
	 * Wire up admin_menu and admin_init hooks.
	 *
	 * @return void
	 */
	public function register_hooks() {
		add_action( 'admin_menu', array( $this, 'add_settings_page' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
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
	 * Render the full settings page, including the form.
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

			<form action="options.php" method="post">
				<?php
				settings_fields( self::OPTION_GROUP );
				do_settings_sections( self::PAGE_SLUG );
				submit_button( __( 'Save Settings', 'headlessnext-connector' ) );
				?>
			</form>
		</div>
		<?php
	}
}
