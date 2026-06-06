<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$new_url = admin_url( 'admin.php?page=mss-search-item-new' );
?>
<div class="wrap mss-admin">
	<h1 class="wp-heading-inline">検索データ管理</h1>
	<a href="<?php echo esc_url( $new_url ); ?>" class="page-title-action">新規登録</a>
	<hr class="wp-header-end">

	<?php if ( $message ) : ?>
		<div class="notice notice-success is-dismissible">
			<p>
				<?php
				if ( 'saved' === $message ) {
					echo esc_html( '保存しました。' );
				} elseif ( 'deleted' === $message ) {
					echo esc_html( '削除しました。' );
				} else {
					echo esc_html( '更新しました。' );
				}
				?>
			</p>
		</div>
	<?php endif; ?>

	<form method="get" class="mss-admin-filters">
		<input type="hidden" name="page" value="mss-search-items">
		<label>
			<span class="screen-reader-text">キーワード</span>
			<input type="search" name="s" value="<?php echo esc_attr( $filters['s'] ); ?>" placeholder="キーワード">
		</label>
		<label>
			<span class="screen-reader-text">カテゴリ</span>
			<select name="category">
				<option value="">すべてのカテゴリ</option>
				<?php foreach ( $options['categories'] as $category ) : ?>
					<option value="<?php echo esc_attr( $category ); ?>" <?php selected( $filters['category'], $category ); ?>><?php echo esc_html( $category ); ?></option>
				<?php endforeach; ?>
			</select>
		</label>
		<label>
			<span class="screen-reader-text">公開ステータス</span>
			<select name="status">
				<option value="">すべてのステータス</option>
				<option value="public" <?php selected( $filters['status'], 'public' ); ?>>公開</option>
				<option value="private" <?php selected( $filters['status'], 'private' ); ?>>非公開</option>
			</select>
		</label>
		<button type="submit" class="button">絞り込み</button>
	</form>

	<table class="wp-list-table widefat fixed striped mss-admin-table">
		<thead>
			<tr>
				<th class="column-id">ID</th>
				<th>タイトル</th>
				<th>カテゴリ</th>
				<th>業種</th>
				<th>地域</th>
				<th>公開ステータス</th>
				<th>表示順</th>
				<th>更新日時</th>
				<th>操作</th>
			</tr>
		</thead>
		<tbody>
			<?php if ( empty( $items ) ) : ?>
				<tr>
					<td colspan="9">検索データがありません。</td>
				</tr>
			<?php else : ?>
				<?php foreach ( $items as $item ) : ?>
					<?php
					$edit_url   = admin_url( 'admin.php?page=mss-search-item-new&id=' . absint( $item->id ) );
					$delete_url = wp_nonce_url(
						admin_url( 'admin.php?page=mss-search-items&mss_action=delete&id=' . absint( $item->id ) ),
						'mss_delete_item_' . absint( $item->id )
					);
					$next_status = 'public' === $item->status ? 'private' : 'public';
					$toggle_url  = wp_nonce_url(
						admin_url( 'admin.php?page=mss-search-items&mss_action=toggle&id=' . absint( $item->id ) . '&status=' . $next_status ),
						'mss_toggle_item_' . absint( $item->id )
					);
					?>
					<tr>
						<td><?php echo esc_html( $item->id ); ?></td>
						<td><strong><?php echo esc_html( $item->title ); ?></strong></td>
						<td><?php echo esc_html( $item->category ); ?></td>
						<td><?php echo esc_html( $item->industry ); ?></td>
						<td><?php echo esc_html( $item->area ); ?></td>
						<td><?php echo 'public' === $item->status ? esc_html( '公開' ) : esc_html( '非公開' ); ?></td>
						<td><?php echo esc_html( $item->display_order ); ?></td>
						<td><?php echo esc_html( $item->updated_at ); ?></td>
						<td class="mss-actions">
							<a href="<?php echo esc_url( $edit_url ); ?>">編集</a>
							<span aria-hidden="true">|</span>
							<a href="<?php echo esc_url( $toggle_url ); ?>"><?php echo 'public' === $item->status ? esc_html( '非公開にする' ) : esc_html( '公開する' ); ?></a>
							<span aria-hidden="true">|</span>
							<a class="mss-delete-link" href="<?php echo esc_url( $delete_url ); ?>">削除</a>
						</td>
					</tr>
				<?php endforeach; ?>
			<?php endif; ?>
		</tbody>
	</table>

	<?php if ( $pagination ) : ?>
		<div class="tablenav">
			<div class="tablenav-pages"><?php echo wp_kses_post( $pagination ); ?></div>
		</div>
	<?php endif; ?>
</div>
