<?php
/**
 * Deactivation feedback form (Plugins screen).
 *
 * Intercepts the "Deactivate" link for Document Library, asks why the user is
 * deactivating and — only when the user clicks "Send feedback" — posts the
 * answers to the Link Nacional feedback API.
 *
 * @package LinkNacional_Filebrowser
 */

namespace LinkNacional\Filebrowser\Admin;

class LinkNacionalFilebrowserDeactivationFeedback {

	public const AJAX_ACTION   = 'linknacional_filebrowser_deactivation_feedback';
	public const MESSAGE_MAX   = 2000;
	public const API_URL       = 'https://api.linknacional.com/v2/feedback';
	public const FEEDBACK_KEY  = 'NDRjOTY0Y2Q4NWExNzg4ZmI0NmVmNzI2ZWYyYTdhZWQ=';
	public const SCRIPT_HANDLE = 'linknacional-filebrowser-deactivation';
	public const SILENT_TYPE   = 'deactivated_without_feedback';

	/**
	 * Feedback types accepted by the API (`POST /v2/feedback`).
	 *
	 * @return array<string, string>
	 */
	public function get_types() {
		return array(
			'temporary'       => __( 'I am only deactivating temporarily', 'linknacional-file-browser' ),
			'no_need'         => __( 'I no longer need the plugin', 'linknacional-file-browser' ),
			'problem'         => __( 'I ran into a problem', 'linknacional-file-browser' ),
			'missing_feature' => __( 'A feature was missing', 'linknacional-file-browser' ),
			'other'           => __( 'Other reason', 'linknacional-file-browser' ),
			'no_opinion'      => __( 'I prefer not to say', 'linknacional-file-browser' ),
		);
	}

	/**
	 * Enqueue the popup assets, only on the Plugins screen.
	 *
	 * @param string $hook_suffix Current admin page hook.
	 */
	public function enqueue_assets( $hook_suffix ) {
		if ( 'plugins.php' !== $hook_suffix ) {
			return;
		}

		wp_enqueue_style(
			self::SCRIPT_HANDLE,
			LINKNACIONAL_FILEBROWSER_PLUGIN_URL . 'admin/css/linknacional-filebrowser-deactivation.css',
			array(),
			LINKNACIONAL_FILEBROWSER_VERSION
		);

		wp_enqueue_script(
			self::SCRIPT_HANDLE,
			LINKNACIONAL_FILEBROWSER_PLUGIN_URL . 'admin/js/linknacional-filebrowser-deactivation.js',
			array(),
			LINKNACIONAL_FILEBROWSER_VERSION,
			true
		);

		wp_localize_script(
			self::SCRIPT_HANDLE,
			'linknacionalDeactivation',
			array(
				'ajax_url'    => admin_url( 'admin-ajax.php' ),
				'action'      => self::AJAX_ACTION,
				'nonce'       => wp_create_nonce( self::AJAX_ACTION ),
				'slug'        => LINKNACIONAL_FILEBROWSER_PLUGIN_NAME,
				'plugin_file' => plugin_basename( LINKNACIONAL_FILEBROWSER_PLUGIN_PATH . 'linknacional-file-browser.php' ),
				'version'     => LINKNACIONAL_FILEBROWSER_VERSION,
				'site'        => home_url(),
				'submit_text' => __( 'Send feedback and deactivate', 'linknacional-file-browser' ),
				'sending_text' => __( 'Sending…', 'linknacional-file-browser' ),
				'deactivating_text' => __( 'Deactivating…', 'linknacional-file-browser' ),
				'error_text'  => __( 'Could not send the feedback. You can still deactivate.', 'linknacional-file-browser' ),
			)
		);
	}

	/**
	 * Render the popup markup in the Plugins screen footer.
	 */
	public function render_popup() {
		if ( ! current_user_can( 'deactivate_plugins' ) ) {
			return;
		}

		$data = array(
			'types'       => $this->get_types(),
			'message_max' => self::MESSAGE_MAX,
		);

		require LINKNACIONAL_FILEBROWSER_PLUGIN_PATH . 'admin/partials/linknacional-filebrowser-deactivation.php';
	}

	/**
	 * Ajax handler: send the feedback to the Link Nacional API.
	 *
	 * The deactivation itself never depends on this request: the popup proceeds
	 * even when the API is unreachable.
	 */
	public function submit_ajax() {
		check_ajax_referer( self::AJAX_ACTION, 'nonce' );

		if ( ! current_user_can( 'deactivate_plugins' ) ) {
			wp_send_json_error( array( 'message' => __( 'Insufficient permissions', 'linknacional-file-browser' ) ), 403 );
		}

		// phpcs:disable WordPress.Security.NonceVerification.Missing -- Nonce checked above with check_ajax_referer().
		$type = isset( $_POST['type'] ) ? sanitize_key( wp_unslash( $_POST['type'] ) ) : '';
		$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
		$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
		// phpcs:enable WordPress.Security.NonceVerification.Missing

		/* "Deactivated without feedback" is not a choice in the popup: it is only
		   sent by the skip button, so it is accepted here but kept out of get_types(). */
		if ( self::SILENT_TYPE !== $type && ! array_key_exists( $type, $this->get_types() ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid reason', 'linknacional-file-browser' ) ), 400 );
		}

		$message = trim( $message );
		if ( function_exists( 'mb_substr' ) ) {
			$message = mb_substr( $message, 0, self::MESSAGE_MAX );
		} else {
			$message = substr( $message, 0, self::MESSAGE_MAX );
		}

		if ( '' !== $email && ! is_email( $email ) ) {
			$email = '';
		}

		$payload = array(
			'slug'    => LINKNACIONAL_FILEBROWSER_PLUGIN_NAME,
			'type'    => $type,
			'message' => $message,
			'email'   => $email,
			'version' => LINKNACIONAL_FILEBROWSER_VERSION,
			'site'    => home_url(),
		);

		$response = wp_remote_post(
			self::API_URL,
			array(
				'timeout' => 5,
				'headers' => array(
					'Content-Type'    => 'application/json',
					'Accept'          => 'application/json',
					'X-LN-Feedback-Key' => self::FEEDBACK_KEY,
				),
				'body'    => wp_json_encode( $payload ),
			)
		);

		if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
			wp_send_json_error( array( 'message' => __( 'Could not send the feedback', 'linknacional-file-browser' ) ) );
		}

		$body = json_decode( wp_remote_retrieve_body( $response ), true );

		if ( ! is_array( $body ) || empty( $body['status'] ) ) {
			wp_send_json_error( array( 'message' => __( 'Could not send the feedback', 'linknacional-file-browser' ) ) );
		}

		wp_send_json_success( array( 'message' => __( 'Thank you for the feedback', 'linknacional-file-browser' ) ) );
	}
}
