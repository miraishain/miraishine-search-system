<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fields = array(
	'categories'        => 'カテゴリ',
	'industries'        => '業種',
	'areas'             => '地域',
	'target_businesses' => '対象事業者',
);

$textarea_value = static function( $values ) {
	return implode( "\n", array_map( 'strval', (array) $values ) );
};
?>
<div class="wrap mss-admin">
	<h1>選択肢設定</h1>

	<?php if ( 'saved' === $message ) : ?>
		<div class="notice notice-success is-dismissible">
			<p>選択肢を保存しました。</p>
		</div>
	<?php endif; ?>

	<form method="post" class="mss-admin-form mss-options-form">
		<?php wp_nonce_field( 'mss_save_options' ); ?>
		<input type="hidden" name="mss_save_options" value="1">

		<p class="description">各項目は1行に1つずつ入力してください。ここで登録した値が検索データ編集画面のプルダウンに表示されます。</p>

		<table class="form-table" role="presentation">
			<tbody>
				<?php foreach ( $fields as $key => $label ) : ?>
					<tr>
						<th scope="row"><label for="mss-option-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
						<td>
							<textarea id="mss-option-<?php echo esc_attr( $key ); ?>" class="large-text" rows="8" name="mss_options[<?php echo esc_attr( $key ); ?>]"><?php echo esc_textarea( $textarea_value( $options[ $key ] ?? array() ) ); ?></textarea>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>

		<?php submit_button( '保存' ); ?>
	</form>
</div>
