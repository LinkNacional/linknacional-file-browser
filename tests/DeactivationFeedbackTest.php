<?php
/**
 * Formulário de desativação (feedback opcional).
 *
 * Ao clicar em Deactivate no Document Library, o usuário vê um popup para
 * explicar o motivo. Ao enviar, o handler admin-ajax posta para a API da Link
 * Nacional (POST /v2/feedback) com slug, type, message, email, version e site.
 *
 * @package LinkNacional\Filebrowser\Tests
 */

namespace LinkNacional\Filebrowser\Tests;

use LinkNacional\Filebrowser\Admin\LinkNacionalFilebrowserDeactivationFeedback;
use WP_Ajax_UnitTestCase;

class DeactivationFeedbackTest extends WP_Ajax_UnitTestCase {

	/**
	 * Captured HTTP request made through wp_remote_post().
	 *
	 * @var array|null
	 */
	private $http_request = null;

	/**
	 * Requested URL.
	 *
	 * @var string
	 */
	private $http_url = '';

	public function set_up() {
		parent::set_up();
		$this->http_request = null;
		$this->http_url     = '';
		remove_all_filters( 'pre_http_request' );
	}

	private function as_admin() {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
	}

	private function mock_http_success( $body = array( 'status' => true, 'message' => 'Feedback saved' ), $code = 200 ) {
		add_filter(
			'pre_http_request',
			function ( $pre, $args, $url ) use ( $body, $code ) {
				$this->http_request = $args;
				$this->http_url     = $url;

				return array(
					'headers'  => array(),
					'body'     => wp_json_encode( $body ),
					'response' => array( 'code' => $code, 'message' => 'OK' ),
					'cookies'  => array(),
					'filename' => null,
				);
			},
			10,
			3
		);
	}

	private function submit( array $fields ) {
		$_POST = array_merge(
			array(
				'nonce' => wp_create_nonce( LinkNacionalFilebrowserDeactivationFeedback::AJAX_ACTION ),
			),
			$fields
		);

		try {
			return $this->get_ajax_response( LinkNacionalFilebrowserDeactivationFeedback::AJAX_ACTION );
		} catch ( \Exception $e ) {
			return $e->getMessage();
		}
	}

	public function test_assets_and_popup_only_load_on_the_plugins_screen() {
		$this->as_admin();
		$feedback = new LinkNacionalFilebrowserDeactivationFeedback();

		$feedback->enqueue_assets( 'index.php' );
		$this->assertFalse( wp_script_is( 'linknacional-filebrowser-deactivation', 'enqueued' ), 'O script do popup não deve carregar fora da tela de plugins.' );

		$feedback->enqueue_assets( 'plugins.php' );
		$this->assertTrue( wp_script_is( 'linknacional-filebrowser-deactivation', 'enqueued' ), 'O script do popup deve carregar em plugins.php.' );
		$this->assertTrue( wp_style_is( 'linknacional-filebrowser-deactivation', 'enqueued' ), 'O estilo do popup deve carregar em plugins.php.' );

		$localized = wp_scripts()->get_data( 'linknacional-filebrowser-deactivation', 'data' );
		$this->assertStringContainsString( 'linknacionalDeactivation', (string) $localized, 'Os dados do popup devem ser localizados para o script.' );
		$this->assertStringContainsString( 'linknacional-file-browser', (string) $localized, 'O slug do plugin deve ir nos dados localizados.' );
		$this->assertStringContainsString( LinkNacionalFilebrowserDeactivationFeedback::AJAX_ACTION, (string) $localized, 'O action admin-ajax deve ir nos dados localizados.' );
		$this->assertStringContainsString( 'Deactivating', (string) $localized, 'O estado do botão de desativar sem feedback deve dizer Deactivating.' );
	}

	public function test_popup_lists_every_api_feedback_type() {
		$this->as_admin();
		$feedback = new LinkNacionalFilebrowserDeactivationFeedback();
		$feedback->enqueue_assets( 'plugins.php' );

		ob_start();
		$feedback->render_popup();
		$html = ob_get_clean();

		$this->assertStringContainsString( 'lkn-fb-deactivation', $html, 'O markup do popup deve ser renderizado.' );

		foreach ( array( 'temporary', 'no_need', 'problem', 'missing_feature', 'other', 'no_opinion' ) as $type ) {
			$this->assertStringContainsString( 'value="' . $type . '"', $html, 'O popup deve oferecer o tipo ' . $type . ' aceito pela API.' );
		}
		$this->assertStringNotContainsString( 'value="deactivated_without_feedback"', $html, 'O tipo de desativação silenciosa não pode aparecer como opção no popup.' );

		$this->assertMatchesRegularExpression( '/value="no_opinion"\s+checked=/', $html, 'O padrão marcado deve ser "Não quis informar".' );
		$this->assertDoesNotMatchRegularExpression( '/value="other"\s+checked=/', $html, 'O tipo "Outro motivo" não pode mais vir marcado.' );
		$this->assertStringContainsString( 'name="type"', $html, 'Os motivos precisam ser radios com name="type".' );
		$this->assertStringContainsString( 'name="message"', $html, 'O popup deve ter o campo de mensagem.' );
		$this->assertStringContainsString( 'name="email"', $html, 'O popup deve ter o campo de e-mail opcional.' );
		$this->assertStringContainsString( 'maxlength="2000"', $html, 'A mensagem deve respeitar o limite de 2000 caracteres da API.' );
	}

	public function test_skip_button_sends_the_deactivated_without_feedback_type() {
		$js = file_get_contents( dirname( __DIR__ ) . '/admin/js/linknacional-filebrowser-deactivation.js' );

		$this->assertStringContainsString( 'deactivated_without_feedback', $js, 'O botão de desativar sem feedback deve registrar esse tipo.' );
		$this->assertStringContainsString( 'sendSkip', $js, 'O botão de desativar sem feedback deve enviar o registro silencioso.' );
		$this->assertStringContainsString( 'deactivating_text', $js, 'O botão de desativar sem feedback deve exibir o texto de desativação, não de envio.' );
	}

	public function test_get_types_lists_the_new_options_after_other() {
		$feedback = new LinkNacionalFilebrowserDeactivationFeedback();
		$keys     = array_keys( $feedback->get_types() );

		$this->assertSame(
			array( 'temporary', 'no_need', 'problem', 'missing_feature', 'other', 'no_opinion' ),
			$keys,
			'A opção "Não quis informar" deve vir depois de "other".'
		);
	}

	public function test_submit_accepts_the_silent_deactivation_type() {
		$this->as_admin();
		$this->mock_http_success();

		$response = $this->submit( array( 'type' => 'deactivated_without_feedback' ) );
		$decoded  = json_decode( $response, true );

		$this->assertTrue( $decoded['success'] ?? null, 'O tipo de desativação silenciosa deve ser aceito pelo handler.' );
		$body = json_decode( $this->http_request['body'], true );
		$this->assertSame( 'deactivated_without_feedback', $body['type'], 'O payload deve marcar apenas desativado sem feedback.' );
	}

	public function test_submit_requires_a_valid_nonce() {
		$this->as_admin();
		$_POST = array( 'type' => 'other' );

		$response = $this->get_ajax_response( LinkNacionalFilebrowserDeactivationFeedback::AJAX_ACTION );

		$this->assertSame( '-1', $response, 'Sem nonce o handler deve encerrar com -1.' );
		$this->assertNull( $this->http_request, 'Sem nonce nenhuma requisição pode sair.' );
	}

	public function test_submit_requires_capability_to_deactivate_plugins() {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'subscriber' ) ) );
		$this->mock_http_success();

		$response = $this->submit( array( 'type' => 'other' ) );
		$decoded  = json_decode( $response, true );

		$this->assertFalse( $decoded['success'] ?? null, 'Usuário sem permissão não pode enviar feedback.' );
		$this->assertNull( $this->http_request, 'Usuário sem permissão não deve disparar requisição.' );
	}

	public function test_submit_rejects_unknown_feedback_type() {
		$this->as_admin();
		$this->mock_http_success();

		$response = $this->submit( array( 'type' => 'not_a_type' ) );
		$decoded  = json_decode( $response, true );

		$this->assertFalse( $decoded['success'] ?? null, 'Tipo fora do contrato da API deve ser rejeitado.' );
		$this->assertNull( $this->http_request, 'Tipo inválido não pode chamar a API.' );
	}

	public function test_submit_posts_the_contract_fields_to_the_feedback_api() {
		$this->as_admin();
		$this->mock_http_success();

		$response = $this->submit(
			array(
				'type'    => 'problem',
				'message' => 'The library stopped loading after the update.',
				'email'   => 'user@example.com',
			)
		);
		$decoded = json_decode( $response, true );

		$this->assertTrue( $decoded['success'] ?? null, 'Envio válido deve retornar success.' );
		$this->assertSame( 'https://api.linknacional.com/v2/feedback', $this->http_url, 'O endpoint deve ser o v2/feedback da API.' );
		$this->assertSame( 'POST', $this->http_request['method'], 'O envio deve ser POST.' );

		$body = json_decode( $this->http_request['body'], true );
		$this->assertSame( 'linknacional-file-browser', $body['slug'], 'O slug do plugin deve ir no payload.' );
		$this->assertSame( 'problem', $body['type'], 'O tipo escolhido deve ir no payload.' );
		$this->assertSame( 'The library stopped loading after the update.', $body['message'], 'A mensagem deve ir no payload.' );
		$this->assertSame( 'user@example.com', $body['email'], 'O e-mail deve ir no payload.' );
		$this->assertSame( LINKNACIONAL_FILEBROWSER_VERSION, $body['version'], 'A versão do plugin deve ir no payload.' );
		$this->assertSame( home_url(), $body['site'], 'A URL do site deve ir no payload.' );

		$headers = array_change_key_case( $this->http_request['headers'], CASE_LOWER );
		$this->assertArrayHasKey( 'x-ln-feedback-key', $headers, 'O envio deve levar o header com a chave compartilhada.' );
		$this->assertSame(
			LinkNacionalFilebrowserDeactivationFeedback::FEEDBACK_KEY,
			$headers['x-ln-feedback-key'],
			'O header deve carregar a chave compartilhada em base64.'
		);
		$this->assertNotFalse(
			base64_decode( $headers['x-ln-feedback-key'], true ),
			'A chave enviada precisa ser base64 válido que a API decodifica.'
		);
	}

	public function test_submit_sanitizes_message_and_drops_invalid_email() {
		$this->as_admin();
		$this->mock_http_success();

		$long_message = str_repeat( 'a', LinkNacionalFilebrowserDeactivationFeedback::MESSAGE_MAX + 50 );

		$this->submit(
			array(
				'type'    => 'other',
				'message' => '<script>alert(1)</script>' . $long_message,
				'email'   => 'not-an-email',
			)
		);

		$body = json_decode( $this->http_request['body'], true );
		$this->assertStringNotContainsString( '<script>', $body['message'], 'A mensagem deve ser sanitizada antes do envio.' );
		$this->assertLessThanOrEqual( LinkNacionalFilebrowserDeactivationFeedback::MESSAGE_MAX, strlen( $body['message'] ), 'A mensagem deve respeitar o limite da API.' );
		$this->assertSame( '', $body['email'], 'E-mail inválido não deve ser enviado.' );
	}

	public function test_submit_returns_error_when_the_api_fails() {
		$this->as_admin();
		$this->mock_http_success( array( 'status' => false, 'message' => 'Something its wrong, try again.' ), 500 );

		$response = $this->submit( array( 'type' => 'temporary' ) );
		$decoded  = json_decode( $response, true );

		$this->assertFalse( $decoded['success'] ?? null, 'Falha da API deve retornar success=false para o popup seguir com a desativação.' );
	}
}
