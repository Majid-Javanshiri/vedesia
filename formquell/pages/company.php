<?php
defined( 'ABSPATH' ) || exit;
fqt_page_head( fqt_t( 'kicker' ), fqt_t( 'title' ), fqt_t( 'lead' ) );
?>
<section class="section section-top-0">
	<div class="wrap split">
		<div class="split-head">
			<?php fqt_kicker( fqt_t( 'values_title' ) ); ?>
		</div>
		<?php fqt_rows( fq_pairs( fqt_t( 'values' ) ) ); ?>
	</div>
</section>

<section class="section section-dark">
	<div class="wrap company-mark">
		<?php echo fqt_mark( 'mark-xl' ); // phpcs:ignore ?>
		<p class="statement"><?php echo esc_html( fqt_t( 'statement', 'home' ) ); ?></p>
	</div>
</section>

<?php get_template_part( 'parts/cta' ); ?>
