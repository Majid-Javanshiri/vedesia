<?php
defined( 'ABSPATH' ) || exit;
fqt_page_head( fqt_t( 'kicker' ), fqt_t( 'title' ), fqt_t( 'lead' ) );
$areas    = fq_pairs( fqt_t( 'areas' ) );
$evidence = fq_evidence( fqt_lang() );
?>
<section class="section section-top-0">
	<div class="wrap">
		<ul class="areas">
			<?php foreach ( $areas as $i => $a ) : ?>
				<li class="area reveal">
					<span class="area-num mono"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
					<h2 class="h3"><?php echo esc_html( $a[0] ); ?></h2>
					<p><?php echo esc_html( $a[1] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<?php fqt_photo( 'measure', 'de' === fqt_lang() ? 'Weißer Porzellanteller, dessen Fahne mit einem Messschieber gemessen wird' : 'White porcelain plate with its rim measured by a vernier calliper', 'photo-band' ); ?>

<section class="section section-dark">
	<div class="wrap split">
		<div class="split-head">
			<?php fqt_kicker( fqt_t( 'assurance_title' ) ); ?>
		</div>
		<?php fqt_rows( fq_pairs( fqt_t( 'assurance' ) ), 'rows-dark' ); ?>
	</div>
</section>

<?php if ( $evidence ) : ?>
<section class="section">
	<div class="wrap">
		<div class="section-head">
			<?php fqt_kicker( fqt_t( 'evidence_title' ) ); ?>
			<p class="section-lead"><?php fqt_e( 'evidence_lead' ); ?></p>
		</div>
		<div class="table-wrap">
			<table class="table">
				<thead><tr><th scope="col"><?php fqt_uie( 'evidence.test' ); ?></th><th scope="col"><?php fqt_uie( 'evidence.method' ); ?></th><th scope="col"><?php fqt_uie( 'evidence.result' ); ?></th><th scope="col"><?php fqt_uie( 'evidence.date' ); ?></th><th scope="col"><?php fqt_uie( 'evidence.file' ); ?></th></tr></thead>
				<tbody>
				<?php foreach ( $evidence as $r ) : ?>
					<tr><td><?php echo esc_html( $r['test'] ); ?></td><td class="mono"><?php echo esc_html( $r['method'] ); ?></td><td><?php echo esc_html( $r['result'] ); ?></td><td class="mono"><?php echo esc_html( $r['date'] ); ?></td><td><?php if ( $r['file'] ) : ?><a href="<?php echo esc_url( $r['file'] ); ?>" target="_blank" rel="noopener">PDF</a><?php endif; ?></td></tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</section>
<?php endif; ?>

<?php get_template_part( 'parts/cta' ); ?>
