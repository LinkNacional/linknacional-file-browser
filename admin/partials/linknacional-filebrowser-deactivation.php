<?php
/**
 * Deactivation feedback popup.
 *
 * Pure view: data comes from LinkNacionalFilebrowserDeactivationFeedback.
 *
 * @var array $data Keys: types, message_max.
 *
 * @package LinkNacional_Filebrowser
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div id="lkn-fb-deactivation" class="lkn-fb-deactivation" hidden>
	<div class="lkn-fb-deact-overlay" data-close></div>
	<div class="lkn-fb-deact-dialog" role="dialog" aria-modal="true" aria-labelledby="lkn-fb-deact-title">
		<button type="button" class="lkn-fb-deact-close" data-close aria-label="<?php esc_attr_e( 'Close', 'linknacional-file-browser' ); ?>">&times;</button>

		<h2 id="lkn-fb-deact-title"><?php esc_html_e( 'Before you go, tell us what happened', 'linknacional-file-browser' ); ?></h2>
		<p class="lkn-fb-deact-intro"><?php esc_html_e( 'Document Library is being deactivated. If you have a minute, tell us why — we read every answer and use it to improve the plugin.', 'linknacional-file-browser' ); ?></p>

		<form id="lkn-fb-deact-form">
			<fieldset class="lkn-fb-deact-types">
				<legend class="screen-reader-text"><?php esc_html_e( 'Reason for deactivation', 'linknacional-file-browser' ); ?></legend>
				<?php foreach ( $data['types'] as $lknfb_type_key => $lknfb_type_label ) : ?>
					<label class="lkn-fb-deact-option">
						<input type="radio" name="type" value="<?php echo esc_attr( $lknfb_type_key ); ?>" <?php checked( 'no_opinion', $lknfb_type_key ); ?>>
						<span><?php echo esc_html( $lknfb_type_label ); ?></span>
					</label>
				<?php endforeach; ?>
			</fieldset>

			<label class="lkn-fb-deact-field">
				<span><?php esc_html_e( 'What happened? (optional)', 'linknacional-file-browser' ); ?></span>
				<textarea name="message" rows="4" maxlength="<?php echo esc_attr( $data['message_max'] ); ?>" placeholder="<?php esc_attr_e( 'Describe the issue or what was missing…', 'linknacional-file-browser' ); ?>"></textarea>
			</label>

			<label class="lkn-fb-deact-field">
				<span><?php esc_html_e( 'Email (optional, only if we may reach out)', 'linknacional-file-browser' ); ?></span>
				<input type="email" name="email" maxlength="255" autocomplete="email">
			</label>

			<p class="lkn-fb-deact-note"><?php esc_html_e( 'The reason, message, email (if provided), plugin version and site URL are sent to the Link Nacional feedback API only when you click “Send feedback”.', 'linknacional-file-browser' ); ?></p>

			<p class="lkn-fb-deact-error" id="lkn-fb-deact-error" role="alert" hidden></p>

			<div class="lkn-fb-deact-actions">
				<button type="button" class="button" id="lkn-fb-deact-cancel" data-close><?php esc_html_e( 'Cancel', 'linknacional-file-browser' ); ?></button>
				<button type="button" class="button" id="lkn-fb-deact-skip"><?php esc_html_e( 'Deactivate without feedback', 'linknacional-file-browser' ); ?></button>
				<button type="submit" class="button button-primary" id="lkn-fb-deact-submit"><?php esc_html_e( 'Send feedback and deactivate', 'linknacional-file-browser' ); ?></button>
			</div>
		</form>
	</div>
</div>
