<?php
defined( 'ABSPATH' ) || exit;
$lang = fqt_lang();
$de   = 'de' === $lang;
$s    = function ( $k ) {
	return trim( (string) fq_setting( $k ) );
};
$addr = array_filter( array( fq_company( $lang ), $s( 'street' ), $s( 'postcode_city' ), $s( 'country_' . $lang ) ) );
fqt_page_head( $de ? 'Rechtliches' : ( 'fa' === $lang ? 'حقوقی' : 'Legal' ), fqt_ui( 'nav.imprint' ) );
?>
<?php if ( 'fa' === fqt_lang() ) : ?><div class="wrap"><p class="fa-note">متن حقوقی معتبر این صفحه به آلمانی و انگلیسی است؛ متن زیر نسخهٔ انگلیسی است.</p></div><?php endif; ?>
<section class="section section-top-0">
	<div class="wrap legal">
		<h2 class="h3"><?php echo $de ? 'Angaben gemäß § 5 DDG' : 'Information pursuant to § 5 DDG (German Digital Services Act)'; ?></h2>
		<p><?php echo implode( '<br>', array_map( 'esc_html', $addr ) ); // phpcs:ignore ?></p>
		<?php if ( 'in_registration' === fq_setting( 'legal_status' ) ) : ?>
			<p><?php echo $de ? 'Die Gesellschaft befindet sich in Gründung; die Eintragung in das Handelsregister ist beantragt.' : 'The company is in formation; registration in the commercial register has been applied for.'; ?></p>
		<?php endif; ?>

		<?php if ( $s( 'directors' ) ) : ?>
			<h2 class="h3"><?php echo $de ? 'Vertreten durch' : 'Represented by'; ?></h2>
			<p><?php echo esc_html( $s( 'directors' ) ); ?><?php echo $de ? ' (Geschäftsführung)' : ' (Managing Director)'; ?></p>
		<?php endif; ?>

		<?php if ( $s( 'email' ) || $s( 'phone' ) ) : ?>
			<h2 class="h3"><?php echo $de ? 'Kontakt' : 'Contact'; ?></h2>
			<p>
				<?php if ( $s( 'phone' ) ) : ?><?php echo $de ? 'Telefon' : 'Phone'; ?>: <?php echo esc_html( $s( 'phone' ) ); ?><br><?php endif; ?>
				<?php if ( $s( 'email' ) ) : ?><?php echo $de ? 'E-Mail' : 'Email'; ?>: <a href="mailto:<?php echo esc_attr( antispambot( $s( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( $s( 'email' ) ) ); ?></a><?php endif; ?>
			</p>
		<?php endif; ?>

		<?php if ( 'registered' === fq_setting( 'legal_status' ) && $s( 'register_number' ) ) : ?>
			<h2 class="h3"><?php echo $de ? 'Registereintrag' : 'Register entry'; ?></h2>
			<p><?php echo $de ? 'Registergericht' : 'Register court'; ?>: <?php echo esc_html( $s( 'register_court' ) ); ?><br><?php echo $de ? 'Registernummer' : 'Register number'; ?>: <?php echo esc_html( $s( 'register_number' ) ); ?></p>
		<?php endif; ?>

		<?php if ( $s( 'vat_id' ) ) : ?>
			<h2 class="h3"><?php echo $de ? 'Umsatzsteuer-ID' : 'VAT ID'; ?></h2>
			<p><?php echo $de ? 'Umsatzsteuer-Identifikationsnummer gemäß § 27 a UStG' : 'VAT identification number pursuant to § 27 a UStG'; ?>: <?php echo esc_html( $s( 'vat_id' ) ); ?></p>
		<?php endif; ?>

		<?php if ( $s( 'content_responsible' ) ) : ?>
			<h2 class="h3"><?php echo $de ? 'Verantwortlich für den Inhalt nach § 18 Abs. 2 MStV' : 'Responsible for content pursuant to § 18 (2) MStV'; ?></h2>
			<p><?php echo nl2br( esc_html( $s( 'content_responsible' ) ) ); ?></p>
		<?php endif; ?>

		<h2 class="h3"><?php echo $de ? 'Verbraucherstreitbeilegung' : 'Consumer dispute resolution'; ?></h2>
		<p><?php echo $de ? 'Wir sind nicht bereit oder verpflichtet, an Streitbeilegungsverfahren vor einer Verbraucherschlichtungsstelle teilzunehmen.' : 'We are neither willing nor obliged to participate in dispute resolution proceedings before a consumer arbitration board.'; ?></p>

		<h2 class="h3"><?php echo $de ? 'Marken' : 'Trademarks'; ?></h2>
		<p><?php echo $de ? 'FORMQUELL sowie das FORMQUELL-Zeichen sind Kennzeichen der ' : 'FORMQUELL and the FORMQUELL mark are identifiers of '; ?><?php echo esc_html( fq_company( $lang ) ); ?>.</p>
	</div>
</section>
