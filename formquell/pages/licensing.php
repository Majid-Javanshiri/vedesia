<?php
defined( 'ABSPATH' ) || exit;
fqt_page_head( fqt_t( 'kicker' ), fqt_t( 'title' ), fqt_t( 'lead' ) );
$blocks = array( 'standard', 'technology', 'brand' );
?>
<section class="section section-top-0">
	<div class="wrap">
		<?php foreach ( $blocks as $i => $b ) : ?>
			<article class="block reveal" id="<?php echo esc_attr( $b ); ?>">
				<div class="block-side">
					<span class="block-num mono"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
					<span class="block-glyph" aria-hidden="true"><?php echo fqt_glyph( $i ); // phpcs:ignore ?></span>
				</div>
				<div class="block-main">
					<h2 class="h2"><?php fqt_e( $b . '_title' ); ?></h2>
					<p class="block-text"><?php fqt_e( $b . '_text' ); ?></p>
				</div>
				<ul class="checks">
					<?php foreach ( fq_lines( fqt_t( $b . '_items' ) ) as $it ) : ?>
						<li><?php echo esc_html( $it ); ?></li>
					<?php endforeach; ?>
				</ul>
			</article>
		<?php endforeach; ?>
	</div>
</section>

<section class="section section-tint">
	<div class="wrap split">
		<div class="split-head">
			<?php fqt_kicker( fqt_t( 'who_title' ), '04' ); ?>
		</div>
		<div class="cards-2">
			<?php foreach ( fq_pairs( fqt_t( 'who' ) ) as $w ) : ?>
				<div class="card reveal"><h3 class="h3"><?php echo esc_html( $w[0] ); ?></h3><p><?php echo esc_html( $w[1] ); ?></p></div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section">
	<div class="wrap split">
		<div class="split-head">
			<?php fqt_kicker( fqt_t( 'terms_title' ), '05' ); ?>
			<p class="note"><?php fqt_e( 'terms_note' ); ?></p>
		</div>
		<?php fqt_rows( fq_pairs( fqt_t( 'terms' ) ) ); ?>
	</div>
</section>

<?php get_template_part( 'parts/cta' ); ?>
