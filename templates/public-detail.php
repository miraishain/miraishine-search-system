<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** @var array<string, string> $filters */
/** @var string $base_url */
/** @var object $detail */

$back_args = array();
foreach ( $filters as $key => $value ) {
	if ( '' !== $value ) {
		$back_args[ 'mss_' . $key ] = $value;
	}
}
$back_url = add_query_arg( $back_args, $base_url );
?>
<article class="mss-detail">
	<a class="mss-back-link" href="<?php echo esc_url( $back_url ); ?>">検索結果へ戻る</a>
	<h2><?php echo esc_html( $detail->title ); ?></h2>

	<?php if ( $detail->summary ) : ?>
		<p class="mss-summary"><?php echo esc_html( $detail->summary ); ?></p>
	<?php endif; ?>

	<?php if ( $detail->description ) : ?>
		<div class="mss-description"><?php echo wp_kses_post( wpautop( esc_html( $detail->description ) ) ); ?></div>
	<?php endif; ?>

	<dl class="mss-detail-meta">
		<?php if ( $detail->category ) : ?>
			<div><dt>カテゴリ</dt><dd><?php echo esc_html( $detail->category ); ?></dd></div>
		<?php endif; ?>
		<?php if ( $detail->industry ) : ?>
			<div><dt>業種</dt><dd><?php echo esc_html( $detail->industry ); ?></dd></div>
		<?php endif; ?>
		<?php if ( $detail->area ) : ?>
			<div><dt>地域</dt><dd><?php echo esc_html( $detail->area ); ?></dd></div>
		<?php endif; ?>
		<?php if ( $detail->target_business ) : ?>
			<div><dt>対象事業者</dt><dd><?php echo esc_html( $detail->target_business ); ?></dd></div>
		<?php endif; ?>
		<?php if ( $detail->related_url ) : ?>
			<div><dt>関連URL</dt><dd><a href="<?php echo esc_url( $detail->related_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $detail->related_url ); ?></a></dd></div>
		<?php endif; ?>
	</dl>
</article>
