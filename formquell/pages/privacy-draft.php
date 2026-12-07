<?php
defined( 'ABSPATH' ) || exit;
$lang   = fqt_lang();
$de     = 'de' === $lang;
$custom = trim( (string) fq_setting( 'privacy_' . $lang ) );
$s      = function ( $k ) {
	return trim( (string) fq_setting( $k ) );
};
$ctrl   = fq_operator() ? array_filter( array( fq_operator(), $s( 'street' ), $s( 'postcode_city' ), $s( 'country_' . ( $de ? 'de' : 'en' ) ) ) ) : array();
$host   = $s( 'hosting_provider' );
$loc    = $s( 'hosting_location' );
$in_eu  = fq_setting( 'hosting_in_eu' );
fqt_page_head( $de ? 'Rechtliches' : ( 'fa' === $lang ? 'حقوقی' : 'Legal' ), $de ? 'Datenschutzerklärung' : ( 'fa' === $lang ? 'سیاست حریم خصوصی' : 'Privacy policy' ) );
?>
<div class="wrap"><div class="draft-banner"><strong><?php echo $de ? 'ENTWURF – nur für Administratoren sichtbar, nicht veröffentlicht.' : 'DRAFT – visible to administrators only, not published.'; ?></strong> <?php echo $de ? 'Überarbeitete Fassung; sie ersetzt die öffentliche Seite erst, wenn die Angaben zum Anbieter belegt sind.' : 'Revised version; it replaces the public page only once the provider details are evidenced.'; ?></div></div>
<?php if ( 'fa' === fqt_lang() ) : ?><div class="wrap"><p class="fa-note">متن حقوقی معتبر این صفحه به آلمانی و انگلیسی است؛ متن زیر نسخهٔ انگلیسی است.</p></div><?php endif; ?>
<section class="section section-top-0">
	<div class="wrap legal">
<?php if ( $custom ) : ?>
		<?php echo wp_kses_post( wpautop( $custom ) ); ?>
<?php elseif ( $de ) : ?>
		<h2 class="h3">1. Verantwortlicher</h2>
		<p><?php echo $ctrl ? implode( '<br>', array_map( 'esc_html', $ctrl ) ) : '<span class="draft-gap">[Verantwortlicher: Anbieter der Website laut Nachweis, ladungsfähige Anschrift – ausstehend]</span>'; // phpcs:ignore ?><?php if ( $s( 'email' ) ) : ?><br>E-Mail: <?php echo esc_html( antispambot( $s( 'email' ) ) ); ?><?php endif; ?></p>

		<h2 class="h3">2. Das Wichtigste in Kürze</h2>
		<p>Diese Website setzt keine Cookies, verwendet keine Analyse- oder Werbedienste und bindet keine Inhalte externer Anbieter ein. Schriften und alle übrigen Dateien werden von unserem eigenen Server geladen. Personenbezogene Daten verarbeiten wir nur beim Aufruf der Website (Server-Protokolle) und wenn Sie uns eine Anfrage senden.</p>

		<h2 class="h3">3. Hosting und Server-Protokolle</h2>
		<p>Die Website wird <?php echo $host ? 'bei ' . esc_html( $host ) : 'bei einem externen Dienstleister'; ?> betrieben<?php echo $loc ? ' (Serverstandort: ' . esc_html( $loc ) . ')' : ''; ?>. Beim Aufruf jeder Seite werden technisch notwendige Daten verarbeitet: IP-Adresse, Datum und Uhrzeit, aufgerufene Adresse, zuvor besuchte Seite (Referrer) sowie Browser und Betriebssystem. Dies dient der Auslieferung der Website und ihrer Sicherheit, etwa zur Abwehr von Angriffen. Rechtsgrundlage ist Art. 6 Abs. 1 lit. f DSGVO; unser berechtigtes Interesse liegt im sicheren und stabilen Betrieb. Die Protokolle werden gelöscht, sobald sie für diese Zwecke nicht mehr erforderlich sind.</p>
		<?php if ( 'no' === $in_eu ) : ?>
		<p>Der Server befindet sich außerhalb der Europäischen Union und des Europäischen Wirtschaftsraums. Beim Aufruf der Website werden die genannten Daten daher in ein Drittland übermittelt, für das kein Angemessenheitsbeschluss der Europäischen Kommission besteht. Dadurch kann das Datenschutzniveau geringer sein als in der EU.</p>
		<?php endif; ?>

		<h2 class="h3">4. Anfragen über das Formular und per E-Mail</h2>
		<p>Wenn Sie uns über das Formular oder per E-Mail kontaktieren, verarbeiten wir Ihre Angaben (Unternehmen, Name, E-Mail-Adresse, Land, Nachricht sowie den Zeitpunkt Ihrer Einwilligung), um Ihre Anfrage zu beantworten. Rechtsgrundlage ist Art. 6 Abs. 1 lit. b DSGVO, soweit Ihre Anfrage auf einen Vertrag gerichtet ist, im Übrigen Art. 6 Abs. 1 lit. f DSGVO. Formularanfragen werden in unserem Website-System gespeichert und per E-Mail an uns weitergeleitet. Wir löschen die Daten, sobald die Anfrage abschließend bearbeitet ist und keine gesetzlichen Aufbewahrungspflichten bestehen.</p>

		<h2 class="h3">5. Verschlüsselung</h2>
		<p>Die Verbindung zu dieser Website ist per TLS verschlüsselt. Sie erkennen dies an „https://“ in der Adresszeile Ihres Browsers.</p>

		<h2 class="h3">6. Ihre Rechte</h2>
		<p>Sie haben das Recht auf Auskunft (Art. 15 DSGVO), Berichtigung (Art. 16), Löschung (Art. 17), Einschränkung der Verarbeitung (Art. 18), Datenübertragbarkeit (Art. 20) und Widerspruch gegen Verarbeitungen auf Grundlage von Art. 6 Abs. 1 lit. f (Art. 21). Eine erteilte Einwilligung können Sie jederzeit mit Wirkung für die Zukunft widerrufen (Art. 7 Abs. 3). Sie können sich zudem bei einer Datenschutz-Aufsichtsbehörde beschweren (Art. 77 DSGVO). Für Anliegen zum Datenschutz genügt eine Nachricht an die oben genannte Adresse.</p>

		<p class="note">Stand: <?php echo esc_html( wp_date( 'F Y', null, null ) ); ?></p>
<?php else : ?>
		<h2 class="h3">1. Controller</h2>
		<p><?php echo $ctrl ? implode( '<br>', array_map( 'esc_html', $ctrl ) ) : '<span class="draft-gap">[Controller: website provider as evidenced, address for service – pending]</span>'; // phpcs:ignore ?><?php if ( $s( 'email' ) ) : ?><br>Email: <?php echo esc_html( antispambot( $s( 'email' ) ) ); ?><?php endif; ?></p>

		<h2 class="h3">2. In brief</h2>
		<p>This website sets no cookies, uses no analytics or advertising services and embeds no content from external providers. Fonts and all other files are loaded from our own server. We process personal data only when the website is accessed (server logs) and when you send us an enquiry.</p>

		<h2 class="h3">3. Hosting and server logs</h2>
		<p>The website is hosted <?php echo $host ? 'by ' . esc_html( $host ) : 'by an external provider'; ?><?php echo $loc ? ' (server location: ' . esc_html( $loc ) . ')' : ''; ?>. Each page request involves technically necessary data: IP address, date and time, requested address, previously visited page (referrer), and browser and operating system. This serves to deliver the website and keep it secure, for example against attacks. The legal basis is Art. 6 (1) (f) GDPR; our legitimate interest is secure and stable operation. Logs are deleted once they are no longer needed for these purposes.</p>
		<?php if ( 'no' === $in_eu ) : ?>
		<p>The server is located outside the European Union and the European Economic Area. When you access the website, the data above is therefore transferred to a third country for which there is no adequacy decision of the European Commission. The level of data protection may be lower than in the EU.</p>
		<?php endif; ?>

		<h2 class="h3">4. Enquiries via the form and by email</h2>
		<p>When you contact us via the form or by email, we process your details (company, name, email address, country, message and the time of your consent) to answer your enquiry. The legal basis is Art. 6 (1) (b) GDPR where your enquiry concerns a contract, otherwise Art. 6 (1) (f) GDPR. Form enquiries are stored in our website system and forwarded to us by email. We delete the data once the enquiry has been fully handled and no statutory retention obligations apply.</p>

		<h2 class="h3">5. Encryption</h2>
		<p>The connection to this website is encrypted with TLS, shown by “https://” in your browser's address bar.</p>

		<h2 class="h3">6. Your rights</h2>
		<p>You have the right of access (Art. 15 GDPR), rectification (Art. 16), erasure (Art. 17), restriction of processing (Art. 18), data portability (Art. 20) and to object to processing based on Art. 6 (1) (f) (Art. 21). You may withdraw consent at any time with effect for the future (Art. 7 (3)). You may also lodge a complaint with a data protection supervisory authority (Art. 77 GDPR). For any data protection matter, a message to the address above is sufficient.</p>

		<p class="note">Last updated: <?php echo esc_html( wp_date( 'F Y' ) ); ?></p>
<?php endif; ?>
	</div>
</section>
