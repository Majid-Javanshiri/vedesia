<?php
defined( 'ABSPATH' ) || exit;
fqt_page_head( fqt_t( 'kicker' ), fqt_t( 'title' ), fqt_t( 'lead' ) );
?>
<?php if ( fq_partner_public() ) : ?>
<section class="section section-top-0">
	<div class="wrap"><?php fqt_partner_card(); ?></div>
</section>
<?php endif; ?>

<section class="section<?php echo fq_partner_public() ? ' section-tint' : ' section-top-0'; ?>">
	<div class="wrap split">
		<div class="split-head">
			<?php fqt_kicker( fqt_t( 'become_title' ) ); ?>
		</div>
		<?php fqt_rows( fq_pairs( fqt_t( 'become' ) ) ); ?>
	</div>
</section>

<?php get_template_part( 'parts/cta' ); ?>
