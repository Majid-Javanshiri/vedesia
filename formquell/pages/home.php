<?php
defined( 'ABSPATH' ) || exit;
$pillars = fq_pairs( fqt_t( 'pillars' ) );
$steps   = fq_pairs( fqt_t( 'steps' ) );
$anchors = array( 'standard', 'technology', 'brand' );
?>
<section class="hero">
	<div class="wrap hero-grid">
		<div class="hero-copy">
			<?php fqt_kicker( fqt_t( 'kicker' ) ); ?>
			<h1 class="display">
				<span class="line"><?php fqt_e( 'title_a' ); ?></span>
				<?php if ( fqt_t( 'title_b' ) ) : ?><span class="line"><?php fqt_e( 'title_b' ); ?> <em><?php fqt_e( 'title_c' ); ?></em></span>
				<?php else : ?><span class="line"><em><?php fqt_e( 'title_c' ); ?></em></span><?php endif; ?>
			</h1>
			<p class="lead hero-lead"><?php fqt_e( 'lead' ); ?></p>
			<div class="actions">
				<a class="btn btn-ink" href="<?php echo esc_url( fqt_url( 'licensing' ) ); ?>"><?php fqt_uie( 'cta.model' ); ?><?php echo fqt_arrow(); // phpcs:ignore ?></a>
				<a class="btn btn-line" href="<?php echo esc_url( fqt_url( 'contact' ) ); ?>"><?php fqt_uie( 'cta.request' ); ?></a>
			</div>
		</div>
		<figure class="hero-figure">
			<?php echo fqt_drawing( fqt_t( 'drawing_label' ) ); // phpcs:ignore -- escaped inside ?>
		</figure>
	</div>
</section>

<section class="section" aria-labelledby="pillars-h">
	<div class="wrap">
		<div class="section-head">
			<?php fqt_kicker( fqt_t( 'pillars_kicker' ), '01' ); ?>
			<h2 class="h2 reveal" id="pillars-h"><?php fqt_e( 'pillars_title' ); ?></h2>
			<p class="section-lead reveal"><?php fqt_e( 'pillars_lead' ); ?></p>
		</div>
		<ul class="pillars">
			<?php foreach ( $pillars as $i => $p ) : ?>
				<li class="pillar reveal">
					<a href="<?php echo esc_url( fqt_url( 'licensing', null, '#' . ( $anchors[ $i ] ?? '' ) ) ); ?>" class="pillar-link">
						<span class="pillar-num mono"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
						<span class="pillar-glyph" aria-hidden="true"><?php echo fqt_glyph( $i ); // phpcs:ignore ?></span>
						<h3 class="h3"><?php echo esc_html( $p[0] ); ?></h3>
						<p><?php echo esc_html( $p[1] ); ?></p>
						<span class="pillar-more"><?php echo fqt_arrow(); // phpcs:ignore ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<?php fqt_photo( 'material', 'de' === fqt_lang() ? 'Bruchstück aus Porzellan mit glasierter Oberfläche neben zwei unglasierten Probeplättchen' : 'Porcelain fragment with glazed surface next to two unglazed test tiles', 'photo-band' ); ?>

<section class="section section-dark statement-sec">
	<div class="wrap statement-grid">
		<p class="statement reveal"><?php fqt_e( 'statement' ); ?></p>
		<?php echo fqt_mark( 'mark-xl' ); // phpcs:ignore ?>
	</div>
</section>

<section class="section" aria-labelledby="steps-h">
	<div class="wrap">
		<div class="section-head">
			<?php fqt_kicker( fqt_t( 'steps_kicker' ), '02' ); ?>
			<h2 class="h2 reveal" id="steps-h"><?php fqt_e( 'steps_title' ); ?></h2>
		</div>
		<ol class="steps">
			<?php foreach ( $steps as $i => $s ) : ?>
				<li class="step reveal" style="--i:<?php echo (int) $i; ?>">
					<span class="step-num mono"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
					<h3 class="step-title"><?php echo esc_html( $s[0] ); ?></h3>
					<p><?php echo esc_html( $s[1] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<?php if ( fq_partner_public() ) : ?>
<section class="section section-tint" aria-labelledby="partners-h">
	<div class="wrap">
		<div class="section-head">
			<?php fqt_kicker( fqt_t( 'partners_kicker' ), '03' ); ?>
			<h2 class="h2 reveal" id="partners-h"><?php fqt_e( 'partners_title' ); ?></h2>
		</div>
		<?php fqt_partner_card(); ?>
	</div>
</section>
<?php endif; ?>

<section class="section cta-sec">
	<div class="wrap cta">
		<div>
			<h2 class="h2 reveal"><?php fqt_e( 'cta_title' ); ?></h2>
			<p class="section-lead reveal"><?php fqt_e( 'cta_text' ); ?></p>
		</div>
		<a class="btn btn-ink btn-lg" href="<?php echo esc_url( fqt_url( 'contact' ) ); ?>"><?php fqt_uie( 'cta.request' ); ?><?php echo fqt_arrow(); // phpcs:ignore ?></a>
	</div>
</section>
