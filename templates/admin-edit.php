<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title = $is_edit ? '検索データ編集' : '検索データ新規登録';
$render_select_options = static function( $values, $current_value ) {
	$values = array_filter( array_map( 'strval', (array) $values ) );

	if ( '' !== $current_value && ! in_array( $current_value, $values, true ) ) {
		$values[] = $current_value;
	}

	foreach ( array_unique( $values ) as $value ) {
		echo '<option value="' . esc_attr( $value ) . '" ' . selected( $current_value, $value, false ) . '>' . esc_html( $value ) . '</option>';
	}
};
?>
<div class="wrap mss-admin">
	<h1><?php echo esc_html( $title ); ?></h1>

	<form method="post" class="mss-admin-form">
		<?php wp_nonce_field( 'mss_save_item' ); ?>
		<input type="hidden" name="mss_save_item" value="1">
		<input type="hidden" name="mss_item_id" value="<?php echo esc_attr( $item->id ); ?>">

		<table class="form-table" role="presentation">
			<tbody>
				<tr>
					<th scope="row"><label for="mss-title">タイトル <span class="description">(必須)</span></label></th>
					<td><input id="mss-title" class="regular-text" type="text" name="mss_item[title]" value="<?php echo esc_attr( $item->title ); ?>" required></td>
				</tr>
				<tr>
					<th scope="row"><label for="mss-summary">概要説明</label></th>
					<td><textarea id="mss-summary" class="large-text" rows="4" name="mss_item[summary]"><?php echo esc_textarea( $item->summary ); ?></textarea></td>
				</tr>
				<tr>
					<th scope="row"><label for="mss-description">詳細説明</label></th>
					<td><textarea id="mss-description" class="large-text" rows="8" name="mss_item[description]"><?php echo esc_textarea( $item->description ); ?></textarea></td>
				</tr>
				<tr>
					<th scope="row"><label for="mss-category">カテゴリ</label></th>
					<td>
						<select id="mss-category" name="mss_item[category]">
							<option value="">選択してください</option>
							<?php $render_select_options( $options['categories'] ?? array(), $item->category ); ?>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="mss-industry">業種</label></th>
					<td>
						<select id="mss-industry" name="mss_item[industry]">
							<option value="">選択してください</option>
							<?php $render_select_options( $options['industries'] ?? array(), $item->industry ); ?>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="mss-area">地域</label></th>
					<td>
						<select id="mss-area" name="mss_item[area]">
							<option value="">選択してください</option>
							<?php $render_select_options( $options['areas'] ?? array(), $item->area ); ?>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="mss-target-business">対象事業者</label></th>
					<td>
						<select id="mss-target-business" name="mss_item[target_business]">
							<option value="">選択してください</option>
							<?php $render_select_options( $options['target_businesses'] ?? array(), $item->target_business ); ?>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="mss-keywords">キーワード</label></th>
					<td><textarea id="mss-keywords" class="large-text" rows="3" name="mss_item[keywords]"><?php echo esc_textarea( $item->keywords ); ?></textarea></td>
				</tr>
				<tr>
					<th scope="row"><label for="mss-related-url">関連URL</label></th>
					<td><input id="mss-related-url" class="regular-text" type="url" name="mss_item[related_url]" value="<?php echo esc_attr( $item->related_url ); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="mss-display-order">表示順</label></th>
					<td><input id="mss-display-order" class="small-text" type="number" name="mss_item[display_order]" value="<?php echo esc_attr( $item->display_order ); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="mss-status">公開ステータス</label></th>
					<td>
						<select id="mss-status" name="mss_item[status]">
							<option value="public" <?php selected( $item->status, 'public' ); ?>>公開</option>
							<option value="private" <?php selected( $item->status, 'private' ); ?>>非公開</option>
						</select>
					</td>
				</tr>
			</tbody>
		</table>

		<?php submit_button( '保存' ); ?>
		<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=mss-search-items' ) ); ?>">一覧へ戻る</a>
	</form>
</div>
