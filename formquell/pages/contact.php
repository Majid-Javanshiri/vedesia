<?php
defined( 'ABSPATH' ) || exit;
$lang  = fqt_lang();
$email = trim( (string) fq_setting( 'email' ) );
$phone = trim( (string) fq_setting( 'phone' ) );
$addr  = fq_operator() ? array_filter( array( fq_operator(), fq_setting( 'street' ), fq_setting( 'postcode_city' ), fq_setting( 'country_' . ( 'de' === $lang ? 'de' : 'en' ) ) ) ) : array();
$kind  = isset( $_GET['kind'] ) ? sanitize_key( wp_unslash( $_GET['kind'] ) ) : 'manufacturer'; // phpcs:ignore
fqt_page_head( fqt_t( 'kicker' ), fqt_t( 'title' ), fqt_t( 'lead' ) );
?>
<section class="section section-top-0">
	<div class="wrap contact-grid">
		<form class="form" data-form novalidate data-endpoint="<?php echo esc_url( rest_url( 'formquell/v1/enquiry' ) ); ?>" data-nonce="<?php echo esc_attr( wp_create_nonce( 'wp_rest' ) ); ?>" data-lang="<?php echo esc_attr( $lang ); ?>" data-msg-required="<?php echo esc_attr( fqt_ui( 'form.required' ) ); ?>" data-msg-email="<?php echo esc_attr( fqt_ui( 'form.invalid.email' ) ); ?>" data-msg-sending="<?php echo esc_attr( fqt_ui( 'form.sending' ) ); ?>" data-msg-net="<?php echo esc_attr( fqt_ui( 'form.err.net' ) ); ?>">
			<fieldset class="kinds">
				<legend class="label"><?php fqt_uie( 'form.kind' ); ?></legend>
				<?php foreach ( fq_enquiry_kinds() as $k ) : ?>
					<label class="kind"><input type="radio" name="kind" value="<?php echo esc_attr( $k ); ?>"<?php checked( $kind, $k ); ?>><span><?php fqt_uie( 'form.kind.' . $k ); ?></span></label>
				<?php endforeach; ?>
			</fieldset>
			<div class="fields">
				<?php
				$fields = array(
					array( 'company', 'text', true, 'organization' ),
					array( 'name', 'text', true, 'name' ),
					array( 'email', 'email', true, 'email' ),
					array( 'country', 'text', false, 'country-name' ),
				);
				foreach ( $fields as $f ) :
					?>
					<div class="field" data-field="<?php echo esc_attr( $f[0] ); ?>">
						<label for="f-<?php echo esc_attr( $f[0] ); ?>" class="label"><?php fqt_uie( 'form.' . $f[0] ); ?><?php echo $f[2] ? ' <span class="req" aria-hidden="true">*</span>' : ''; ?></label>
						<input id="f-<?php echo esc_attr( $f[0] ); ?>" name="<?php echo esc_attr( $f[0] ); ?>" type="<?php echo esc_attr( $f[1] ); ?>" autocomplete="<?php echo esc_attr( $f[3] ); ?>"<?php echo $f[2] ? ' required' : ''; ?> maxlength="200">
						<p class="field-err" aria-live="polite"></p>
					</div>
				<?php endforeach; ?>
				<div class="field field-full" data-field="message">
					<label for="f-message" class="label"><?php fqt_uie( 'form.message' ); ?> <span class="req" aria-hidden="true">*</span></label>
					<textarea id="f-message" name="message" rows="6" required maxlength="5000" aria-describedby="f-message-hint"></textarea>
					<p class="hint" id="f-message-hint"><?php fqt_uie( 'form.message.hint' ); ?></p>
					<p class="field-err" aria-live="polite"></p>
				</div>
				<div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
				<div class="field field-full" data-field="consent">
					<label class="check"><input type="checkbox" name="consent" value="1" required><span><?php fqt_uie( 'form.consent' ); ?> <a href="<?php echo esc_url( fqt_url( 'privacy' ) ); ?>"><?php fqt_uie( 'nav.privacy' ); ?></a></span></label>
					<p class="field-err" aria-live="polite"></p>
				</div>
			</div>
			<div class="form-error" role="alert" hidden><p><?php fqt_uie( 'form.err' ); ?></p></div>
			<button class="btn btn-ink btn-lg" type="submit" data-submit><?php fqt_uie( 'form.submit' ); ?><?php echo fqt_arrow(); // phpcs:ignore ?></button>
		</form>
		<div class="form-done" data-done hidden tabindex="-1">
			<?php echo fqt_mark( 'mark-md' ); // phpcs:ignore ?>
			<h2 class="h2"><?php fqt_uie( 'form.ok.title' ); ?></h2>
			<p class="lead"><?php fqt_uie( 'form.ok' ); ?></p>
		</div>
		<aside class="contact-side">
			<?php if ( $email || $phone ) : ?>
				<p class="label"><?php fqt_uie( 'contact.direct' ); ?></p>
				<?php if ( $email ) : ?><p><a class="big-link" href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a></p><?php endif; ?>
				<?php if ( $phone ) : ?><p><a class="big-link" href="tel:<?php echo esc_attr( preg_replace( '/[^+\d]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></p><?php endif; ?>
			<?php endif; ?>
			<?php if ( $addr ) : ?><address class="addr"><?php echo implode( '<br>', array_map( 'esc_html', $addr ) ); // phpcs:ignore ?></address><?php endif; ?>
		</aside>
	</div>
</section>
