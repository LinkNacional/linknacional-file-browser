/**
 * Deactivation feedback popup for Document Library.
 *
 * Intercepts the plugin's "Deactivate" link on the Plugins screen, opens the
 * form and — only when the user clicks "Send feedback and deactivate" —
 * posts the answers to the Link Nacional feedback API through admin-ajax.
 */
(function () {
	'use strict';

	var cfg = window.linknacionalDeactivation;
	if (!cfg) {
		return;
	}

	var modal = null;
	var pendingHref = '';
	var busy = false;
	var skipLabel = '';

	function open(href) {
		if (!modal) {
			return;
		}
		pendingHref = href;
		modal.hidden = false;
		document.body.classList.add('lkn-fb-deact-open');
		hideError();

		var checked = modal.querySelector('input[name="type"]:checked');
		if (checked) {
			checked.focus();
		}
	}

	function close() {
		if (!modal) {
			return;
		}
		modal.hidden = true;
		document.body.classList.remove('lkn-fb-deact-open');
	}

	function proceed() {
		if (pendingHref) {
			window.location.href = pendingHref;
		}
	}

	function hideError() {
		var el = modal.querySelector('#lkn-fb-deact-error');
		if (el) {
			el.hidden = true;
			el.textContent = '';
		}
	}

	function showError(message) {
		var el = modal.querySelector('#lkn-fb-deact-error');
		if (el) {
			el.textContent = message || cfg.error_text;
			el.hidden = false;
		}
	}

	function setBusy(state, mode) {
		busy = state;
		var submit = modal.querySelector('#lkn-fb-deact-submit');
		var skip = modal.querySelector('#lkn-fb-deact-skip');
		if (submit) {
			submit.disabled = state;
			submit.textContent = state ? (mode === 'skip' ? cfg.deactivating_text : cfg.sending_text) : cfg.submit_text;
		}
		if (skip) {
			skip.disabled = state;
			skip.textContent = state && mode === 'skip' ? cfg.deactivating_text : skipLabel;
		}
	}

	/* "Deactivate without feedback" still records the deactivation: it posts the
	   deactivated_without_feedback type silently and never blocks the action. */
	function sendSkip() {
		if (busy) {
			return;
		}
		setBusy(true, 'skip');

		var body = new window.FormData();
		body.append('action', cfg.action);
		body.append('nonce', cfg.nonce);
		body.append('type', 'deactivated_without_feedback');
		body.append('message', '');
		body.append('email', '');

		var done = false;
		function finish() {
			if (done) {
				return;
			}
			done = true;
			proceed();
		}

		var timer = window.setTimeout(finish, 1500);

		window.fetch(cfg.ajax_url, {
			method: 'POST',
			credentials: 'same-origin',
			keepalive: true,
			body: body
		})
			.then(finish)
			.catch(finish)
			.then(function () {
				window.clearTimeout(timer);
			});
	}

	function send(form) {
		if (busy) {
			return;
		}
		hideError();
		setBusy(true);

		var typeInput = form.querySelector('input[name="type"]:checked');
		var messageInput = form.querySelector('textarea[name="message"]');
		var emailInput = form.querySelector('input[name="email"]');

		var body = new window.FormData();
		body.append('action', cfg.action);
		body.append('nonce', cfg.nonce);
		body.append('type', typeInput ? typeInput.value : 'no_opinion');
		body.append('message', messageInput ? messageInput.value : '');
		body.append('email', emailInput ? emailInput.value : '');

		window.fetch(cfg.ajax_url, {
			method: 'POST',
			credentials: 'same-origin',
			body: body
		})
			.then(function (response) {
				return response.json();
			})
			.then(function (result) {
				if (result && result.success) {
					proceed();
					return;
				}
				setBusy(false);
				showError(result && result.data && result.data.message ? result.data.message : cfg.error_text);
			})
			.catch(function () {
				setBusy(false);
				showError(cfg.error_text);
			});
	}

	document.addEventListener('DOMContentLoaded', function () {
		modal = document.getElementById('lkn-fb-deactivation');
		if (!modal) {
			return;
		}

		var skipButton = modal.querySelector('#lkn-fb-deact-skip');
		if (skipButton) {
			skipLabel = skipButton.textContent;
		}

		// Intercept the row's deactivate link (individual action).
		document.addEventListener('click', function (event) {
			var link = event.target.closest('tr[data-plugin] a[href*="action=deactivate"]');
			if (!link) {
				return;
			}

			var row = link.closest('tr[data-plugin]');
			if (!row || row.getAttribute('data-plugin') !== cfg.plugin_file) {
				return;
			}

			if (event.ctrlKey || event.metaKey || event.shiftKey || event.button !== 0) {
				return;
			}

			event.preventDefault();
			open(link.href);
		});

		modal.addEventListener('click', function (event) {
			if (event.target.closest('[data-close]')) {
				close();
			}
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && !modal.hidden) {
				close();
			}
		});

		modal.querySelector('#lkn-fb-deact-skip').addEventListener('click', function () {
			sendSkip();
		});

		modal.querySelector('#lkn-fb-deact-form').addEventListener('submit', function (event) {
			event.preventDefault();
			send(event.target);
		});
	});
})();
