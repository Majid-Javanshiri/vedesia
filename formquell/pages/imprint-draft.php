<?php
defined( 'ABSPATH' ) || exit;
$lang    = fqt_lang();
$de      = 'de' === $lang;
$s       = function ( $k ) {
	return trim( (string) fq_setting( $k ) );
};
$status  = fq_setting( 'legal_status' );
$preview = fq_draft_preview();
$pending = function ( $label ) use ( $de ) {
	return '<span class="draft-gap">[' . esc_html( $label . ( $de ? ' – ausstehend' : ' – pending' ) ) . ']</span>';
};
$street  = $s( 'street' );
$city    = $s( 'postcode_city' );
fqt_page_head( $de ? 'Rechtliches' : ( 'fa' === $lang ? 'حقوقی' : 'Legal' ), fqt_ui( 'nav.imprint' ) );
?>
<?php if ( 'fa' === $lang ) : ?><div class="wrap"><p class="fa-note">متن حقوقی معتبر این صفحه به آلمانی و انگلیسی است؛ متن زیر نسخهٔ انگلیسی است.</p></div><?php endif; ?>
<?php if ( $preview ) : ?>
<div class="wrap"><div class="draft-banner"><?php if ( 'fa' === $lang ) : ?><strong>پیش‌نویس – فقط برای مدیران سایت قابل مشاهده است و منتشر نشده.</strong> موارد رنگی هنوز ناقص یا تأییدنشده‌اند. نشانی پیشنهادی نه خریداری و نه تأیید شده و نشانی فعلی یا ثبتی شرکت نیست.<?php else : ?><strong><?php echo $de ? 'ENTWURF – nur für Administratoren sichtbar, nicht veröffentlicht.' : 'DRAFT – visible to administrators only, not published.'; ?></strong> <?php echo $de ? 'Farbig markierte Angaben fehlen noch oder sind nicht bestätigt. Die vorgeschlagene Anschrift ist weder gebucht noch geprüft und ist nicht die aktuelle oder eingetragene Anschrift der Gesellschaft.' : 'Highlighted items are missing or unconfirmed. The proposed address is neither booked nor verified and is not the current or registered address of the company.'; ?><?php endif; ?></div></div>
<?php endif; ?>
<section class="section section-top-0">
	<div class="wrap legal">
		<h2 class="h3"><?php echo $de ? 'Angaben gemäß § 5 DDG' : 'Information pursuant to § 5 DDG (German Digital Services Act)'; ?></h2>
		<?php if ( fq_operator() ) : ?>
			<p>
				<?php echo esc_html( fq_operator() ); ?><br>
				<?php if ( $street && $city ) : ?><?php echo esc_html( $street ); ?><br><?php echo esc_html( $city ); ?><br><?php endif; ?>
				<?php echo esc_html( $s( 'country_' . ( $de ? 'de' : 'en' ) ) ); ?>
			</p>
		<?php elseif ( $preview ) : ?>
			<p>
				<?php echo $pending( $de ? 'Anbieter der Website: Name laut Nachweis' : 'Website provider: name as evidenced' ); // phpcs:ignore ?><br>
				<?php echo $pending( $de ? 'ladungsfähige Anschrift des Anbieters' : 'Provider\'s address for service' ); // phpcs:ignore ?>
			</p>
		<?php else : ?>
			<p><?php echo $de ? 'Die Angaben zum Anbieter dieser Website werden ergänzt.' : 'Details of the provider of this website will be added.'; ?></p>
		<?php endif; ?>
		<?php if ( $preview ) : ?>
			<div class="draft-banner">
				<strong><?php echo $de ? 'Entwurfsnotizen (nicht öffentlich)' : 'Draft notes (not public)'; ?></strong><br>
				<?php echo $de ? 'Geplante deutsche Gesellschaft:' : 'Planned German company:'; ?> <?php echo trim( (string) fq_setting( 'company_name' ) ) ? '<span class="draft-gap">' . esc_html( fq_setting( 'company_name' ) ) . '</span> (' . ( $de ? 'Name und Rechtsform nicht bestätigt, nicht gegründet/eingetragen' : 'name and legal form unconfirmed, not formed/registered' ) . ')' : $pending( $de ? 'Name und Rechtsform' : 'Name and legal form' ); // phpcs:ignore ?><br>
				<?php echo $de ? 'Vorgeschlagene Anschrift:' : 'Proposed address:'; ?> <?php echo $s( 'draft_street' ) ? '<span class="draft-gap">' . esc_html( $s( 'draft_street' ) . ', ' . $s( 'draft_postcode_city' ) ) . '</span> (' . ( $de ? 'nicht gebucht, nicht aktiviert, Eignung ungeprüft' : 'not booked, not activated, suitability unverified' ) . ')' : $pending( $de ? 'Anschrift' : 'Address' ); // phpcs:ignore ?>
			</div>
		<?php endif; ?>

		<?php if ( $s( 'directors' ) || $preview ) : ?>
			<h2 class="h3"><?php echo $de ? 'Vertreten durch' : 'Represented by'; ?></h2>
			<p><?php echo $s( 'directors' ) ? esc_html( $s( 'directors' ) ) . ( $de ? '' : '' ) : $pending( $de ? 'nur falls der Anbieter ein Unternehmen ist: vertretungsberechtigte Person' : 'only if the provider is a company: authorised representative' ); // phpcs:ignore ?></p>
		<?php endif; ?>

		<?php if ( $s( 'email' ) || $s( 'phone' ) || $preview ) : ?>
			<h2 class="h3"><?php echo $de ? 'Kontakt' : 'Contact'; ?></h2>
			<p>
				<?php if ( $s( 'phone' ) ) : ?><?php echo $de ? 'Telefon' : 'Phone'; ?>: <?php echo esc_html( $s( 'phone' ) ); ?><br><?php endif; ?>
				<?php if ( $s( 'email' ) ) : ?><?php echo $de ? 'E-Mail' : 'Email'; ?>: <a href="mailto:<?php echo esc_attr( antispambot( $s( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( $s( 'email' ) ) ); ?></a>
				<?php elseif ( $preview ) : ?><?php echo $de ? 'E-Mail' : 'Email'; ?>: <?php echo $pending( $de ? 'E-Mail-Adresse' : 'Email address' ); // phpcs:ignore ?><?php endif; ?>
			</p>
		<?php endif; ?>

		<?php if ( 'registered' === $status && $s( 'register_number' ) ) : ?>
			<h2 class="h3"><?php echo $de ? 'Registereintrag' : 'Register entry'; ?></h2>
			<p><?php echo $de ? 'Registergericht' : 'Register court'; ?>: <?php echo esc_html( $s( 'register_court' ) ); ?><br><?php echo $de ? 'Registernummer' : 'Register number'; ?>: <?php echo esc_html( $s( 'register_number' ) ); ?></p>
		<?php elseif ( $preview ) : ?>
			<h2 class="h3"><?php echo $de ? 'Registereintrag' : 'Register entry'; ?></h2>
			<p><?php echo $de ? 'Registergericht' : 'Register court'; ?>: <?php echo $pending( $de ? 'nur falls der Anbieter eingetragen ist' : 'only if the provider is registered' ); // phpcs:ignore ?><br><?php echo $de ? 'Registernummer' : 'Register number'; ?>: <?php echo $pending( 'HRB' ); // phpcs:ignore ?></p>
		<?php endif; ?>

		<?php if ( $s( 'vat_id' ) ) : ?>
			<h2 class="h3"><?php echo $de ? 'Umsatzsteuer-ID' : 'VAT ID'; ?></h2>
			<p><?php echo $de ? 'Umsatzsteuer-Identifikationsnummer gemäß § 27 a UStG' : 'VAT identification number pursuant to § 27 a UStG'; ?>: <?php echo esc_html( $s( 'vat_id' ) ); ?></p>
		<?php elseif ( $preview ) : ?>
			<h2 class="h3"><?php echo $de ? 'Umsatzsteuer-ID' : 'VAT ID'; ?></h2>
			<p><?php echo $pending( $de ? 'falls erteilt' : 'if issued' ); // phpcs:ignore ?></p>
		<?php endif; ?>

		<?php if ( $s( 'content_responsible' ) || $preview ) : ?>
			<h2 class="h3"><?php echo $de ? 'Verantwortlich für den Inhalt nach § 18 Abs. 2 MStV' : 'Responsible for content pursuant to § 18 (2) MStV'; ?></h2>
			<p><?php echo $s( 'content_responsible' ) ? nl2br( esc_html( $s( 'content_responsible' ) ) ) : $pending( $de ? 'Name und Anschrift' : 'Name and address' ); // phpcs:ignore ?></p>
		<?php endif; ?>

		<h2 class="h3"><?php echo $de ? 'Verbraucherstreitbeilegung' : 'Consumer dispute resolution'; ?></h2>
		<p><?php echo $de ? 'Wir sind nicht bereit oder verpflichtet, an Streitbeilegungsverfahren vor einer Verbraucherschlichtungsstelle teilzunehmen.' : 'We are neither willing nor obliged to participate in dispute resolution proceedings before a consumer arbitration board.'; ?></p>

		<?php if ( $s( 'trademark_ref' ) ) : ?>
			<h2 class="h3"><?php echo $de ? 'Marken' : 'Trademarks'; ?></h2>
			<p><?php echo $de ? 'FORMQUELL ist eine eingetragene Marke' : 'FORMQUELL is a registered trademark'; ?> (<?php echo esc_html( $s( 'trademark_ref' ) ); ?>).</p>
		<?php elseif ( $preview ) : ?>
			<h2 class="h3"><?php echo $de ? 'Marken' : 'Trademarks'; ?></h2>
			<p><?php echo $pending( $de ? 'Markeninhaber und Registernummer, erst nach Eintragung' : 'Trademark owner and number, only after registration' ); // phpcs:ignore ?></p>
		<?php endif; ?>
	</div>
</section>
