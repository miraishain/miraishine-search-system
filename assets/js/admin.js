(function () {
	document.addEventListener('click', function (event) {
		var link = event.target.closest('.mss-delete-link');
		if (!link) {
			return;
		}

		if (!window.confirm('この検索データを削除します。よろしいですか？')) {
			event.preventDefault();
		}
	});
})();
