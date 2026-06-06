<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="mss-search">
	<form class="mss-search-form" method="get" action="<?php echo esc_url( $base_url ); ?>" data-mss-auto-submit>
		<div class="mss-field mss-field-keyword">
			<label class="screen-reader-text" for="mss-keyword">キーワード</label>
			<input id="mss-keyword" type="search" name="mss_keyword" value="<?php echo esc_attr( $filters['keyword'] ); ?>" placeholder="キーワードで検索（例：設備投資、IT、販路）">
		</div>

		<div class="mss-field">
			<label class="screen-reader-text" for="mss-industry">業種</label>
			<select id="mss-industry" name="mss_industry">
				<option value="">業種（すべて）</option>
				<?php foreach ( $options['industries'] as $industry ) : ?>
					<option value="<?php echo esc_attr( $industry ); ?>" <?php selected( $filters['industry'], $industry ); ?>><?php echo esc_html( $industry ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>

		<div class="mss-field">
			<label class="screen-reader-text" for="mss-area">地域</label>
			<select id="mss-area" name="mss_area">
				<option value="">地域（すべて）</option>
				<?php foreach ( $options['areas'] as $area ) : ?>
					<option value="<?php echo esc_attr( $area ); ?>" <?php selected( $filters['area'], $area ); ?>><?php echo esc_html( $area ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>

		<div class="mss-actions">
			<button type="submit" class="mss-button mss-button-primary">この条件で補助金を探す</button>
			<a class="mss-button mss-button-secondary" href="<?php echo esc_url( $clear_url ); ?>">条件クリア</a>
		</div>
	</form>
</div>
