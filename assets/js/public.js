(function () {
	'use strict';

	function submitForm(form) {
		if (typeof form.requestSubmit === 'function') {
			form.requestSubmit();
			return;
		}

		form.submit();
	}

	function bindAutoSubmit(form) {
		var debounceTimer = null;

		function scheduleSubmit(delay) {
			window.clearTimeout(debounceTimer);
			debounceTimer = window.setTimeout(function () {
				submitForm(form);
			}, delay);
		}

		form.querySelectorAll('select').forEach(function (select) {
			select.addEventListener('change', function () {
				scheduleSubmit(0);
			});
		});

		form.querySelectorAll('input[type="search"], input[type="text"]').forEach(function (input) {
			var focusValue = input.value;

			input.addEventListener('focus', function () {
				focusValue = input.value;
			});

			input.addEventListener('compositionstart', function () {
				window.clearTimeout(debounceTimer);
			});

			input.addEventListener('compositionend', function () {
				window.clearTimeout(debounceTimer);
			});

			input.addEventListener('blur', function () {
				if (input.value !== focusValue) {
					scheduleSubmit(0);
				}
			});
		});
	}

	document.addEventListener('DOMContentLoaded', function () {
		document.querySelectorAll('.mss-search-form[data-mss-auto-submit]').forEach(bindAutoSubmit);
	});
})();
