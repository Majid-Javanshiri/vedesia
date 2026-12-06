<?php defined( 'ABSPATH' ) || exit; ?>
<section class="section notfound">
	<div class="wrap">
		<?php echo fqt_mark( 'mark-md' ); // phpcs:ignore ?>
		<p class="kicker"><span class="kicker-num">404</span></p>
		<h1 class="h1"><?php fqt_uie( '404.title' ); ?></h1>
		<p class="lead"><?php fqt_uie( '404.text' ); ?></p>
		<a class="btn btn-ink" href="<?php echo esc_url( fqt_url( 'home' ) ); ?>"><?php fqt_uie( '404.back' ); ?><?php echo fqt_arrow(); // phpcs:ignore ?></a>
	</div>
</section>
