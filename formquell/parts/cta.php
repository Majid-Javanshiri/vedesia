<?php defined( 'ABSPATH' ) || exit; ?>
<section class="section cta-sec">
	<div class="wrap cta">
		<div>
			<h2 class="h2 reveal"><?php echo esc_html( fqt_t( 'cta_title', 'home' ) ); ?></h2>
			<p class="section-lead reveal"><?php echo esc_html( fqt_t( 'cta_text', 'home' ) ); ?></p>
		</div>
		<a class="btn btn-ink btn-lg" href="<?php echo esc_url( fqt_url( 'contact' ) ); ?>"><?php fqt_uie( 'cta.request' ); ?><?php echo fqt_arrow(); // phpcs:ignore ?></a>
	</div>
</section>
