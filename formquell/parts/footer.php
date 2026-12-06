<?php
defined( 'ABSPATH' ) || exit;
$lang = fqt_lang();
$city = trim( (string) fq_setting( 'postcode_city' ) );
?>
</main>
<footer class="site-footer">
	<div class="wrap footer-grid">
		<div class="footer-brand">
			<a href="<?php echo esc_url( fqt_url( 'home' ) ); ?>" class="footer-logo" aria-label="FORMQUELL"><?php echo fqt_logo( 'logo' ); // phpcs:ignore ?></a>
			<p class="footer-claim"><?php fqt_uie( 'footer.claim' ); ?></p>
		</div>
		<nav class="footer-col" aria-label="<?php fqt_uie( 'footer.site' ); ?>">
			<p class="footer-h"><?php fqt_uie( 'footer.site' ); ?></p>
			<ul>
				<?php foreach ( array( 'licensing', 'standard', 'partners', 'company', 'contact' ) as $k ) : ?>
					<li><a href="<?php echo esc_url( fqt_url( $k ) ); ?>"><?php fqt_uie( 'nav.' . $k ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>
		<nav class="footer-col" aria-label="<?php fqt_uie( 'footer.legal' ); ?>">
			<p class="footer-h"><?php fqt_uie( 'footer.legal' ); ?></p>
			<ul>
				<li><a href="<?php echo esc_url( fqt_url( 'imprint' ) ); ?>"><?php fqt_uie( 'nav.imprint' ); ?></a></li>
				<li><a href="<?php echo esc_url( fqt_url( 'privacy' ) ); ?>"><?php fqt_uie( 'nav.privacy' ); ?></a></li>
			</ul>
		</nav>
	</div>
	<div class="wrap footer-base">
		<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( fq_company( $lang ) ); ?><?php echo $city ? ' · ' . esc_html( $city ) : ''; ?></p>
		<p class="mono">FORMQUELL</p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
