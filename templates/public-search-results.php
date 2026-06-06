<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="mss-results">
	<div class="mss-results-header">
		<p><?php echo esc_html( count( $results ) ); ?>件の補助金が見つかりました</p>
	</div>

	<?php if ( empty( $results ) ) : ?>
		<p class="mss-empty">条件に一致する検索データがありません。</p>
	<?php else : ?>
		<div class="mss-result-list">
			<?php foreach ( $results as $result ) : ?>
				<?php
				$detail_args = array(
					'mss_item_id' => absint( $result->id ),
				);

				foreach ( $filters as $key => $value ) {
					if ( '' !== $value ) {
						$detail_args[ 'mss_' . $key ] = $value;
					}
				}

				$detail_url = add_query_arg( $detail_args, $base_url );
				$keywords   = array_filter( array_map( 'trim', preg_split( '/[,、\n]+/u', (string) $result->keywords ) ) );
				?>
				<article class="mss-result-item">
					<div class="mss-result-main">
						<div class="mss-result-top">
							<h3><?php echo esc_html( $result->title ); ?></h3>
						</div>
						<dl class="mss-meta">
							<?php if ( $result->category ) : ?>
								<div><dt class="screen-reader-text">種別</dt><dd><?php echo esc_html( $result->category ); ?></dd></div>
							<?php endif; ?>
							<?php if ( $result->industry ) : ?>
								<div><dt class="screen-reader-text">業種</dt><dd><?php echo esc_html( $result->industry ); ?></dd></div>
							<?php endif; ?>
							<?php if ( $result->area ) : ?>
								<div><dt class="screen-reader-text">地域</dt><dd><?php echo esc_html( $result->area ); ?></dd></div>
							<?php endif; ?>
						</dl>
						<?php if ( $result->summary ) : ?>
							<p class="mss-summary"><?php echo esc_html( wp_trim_words( $result->summary, 48, '...' ) ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $keywords ) ) : ?>
							<ul class="mss-keyword-tags" aria-label="キーワード">
								<?php foreach ( array_slice( $keywords, 0, 4 ) as $keyword ) : ?>
									<li><?php echo esc_html( $keyword ); ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
						<?php if ( $result->target_business ) : ?>
							<p class="mss-provider"><?php echo esc_html( $result->target_business ); ?></p>
						<?php endif; ?>
					</div>
							<span class="mss-status-badge">受付中</span>
					<div class="mss-result-action">
						<a class="mss-detail-link" href="<?php echo esc_url( $detail_url ); ?>">詳細を見る →</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</div>
