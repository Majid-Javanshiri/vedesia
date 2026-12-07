<?php
/**
 * Company, legal, partner and publishing settings (option fq_settings).
 */
defined( 'ABSPATH' ) || exit;

/** Field definitions: key => [label, type, default, help, group]. */
function fq_setting_fields() {
	return array(
		// Unternehmen / Impressum
		'company_name'        => array( 'Firmenname', 'text', 'Formquell Keramik GmbH', '', 'legal' ),
		'legal_status'        => array( 'Rechtlicher Status', 'select:in_registration=In Gründung (i. G.)|registered=Eingetragen', 'in_registration', 'Solange „In Gründung“ gewählt ist, erscheint der Firmenname mit dem Zusatz „i. G.“.', 'legal' ),
		'directors'           => array( 'Geschäftsführung', 'text', '', 'Vertretungsberechtigte Person(en), Pflicht im Impressum.', 'legal' ),
		'street'              => array( 'Straße und Hausnummer', 'text', '', '', 'legal' ),
		'postcode_city'       => array( 'PLZ und Ort', 'text', '', '', 'legal' ),
		'country_de'          => array( 'Land (deutsch)', 'text', 'Deutschland', '', 'legal' ),
		'country_en'          => array( 'Land (englisch)', 'text', 'Germany', '', 'legal' ),
		'email'               => array( 'E-Mail (öffentlich)', 'text', '', 'Pflicht im Impressum.', 'legal' ),
		'phone'               => array( 'Telefon (öffentlich)', 'text', '', '', 'legal' ),
		'register_court'      => array( 'Registergericht', 'text', '', 'Erst nach Eintragung, z. B. „Amtsgericht München“.', 'legal' ),
		'register_number'     => array( 'Registernummer', 'text', '', 'z. B. „HRB 123456“.', 'legal' ),
		'vat_id'              => array( 'USt-IdNr.', 'text', '', 'Falls vorhanden.', 'legal' ),
		'content_responsible' => array( 'Verantwortlich für den Inhalt (§ 18 Abs. 2 MStV)', 'textarea', '', 'Name und Anschrift.', 'legal' ),
		// Hosting (für die Datenschutzerklärung)
		'hosting_provider'    => array( 'Hosting-Anbieter', 'text', 'Bertina', 'Name des Anbieters, auf dessen Servern die Website liegt.', 'privacy' ),
		'hosting_location'    => array( 'Serverstandort', 'text', '', 'Land des Rechenzentrums.', 'privacy' ),
		'hosting_in_eu'       => array( 'Server in der EU / im EWR?', 'select:unknown=Unbekannt|yes=Ja|no=Nein', 'unknown', 'Bei „Nein“ ergänzt die Datenschutzerklärung einen Hinweis zur Übermittlung in ein Drittland.', 'privacy' ),
		'privacy_de'          => array( 'Eigene Datenschutzerklärung (deutsch)', 'textarea-lg', '', 'Leer lassen, um die automatisch erzeugte Fassung zu verwenden. HTML-Absätze erlaubt.', 'privacy' ),
		'privacy_en'          => array( 'Eigene Datenschutzerklärung (englisch)', 'textarea-lg', '', '', 'privacy' ),
		// Partner
		'partner_status'      => array( 'Lizenzpartner Millennium: Status', 'select:negotiation=In Verhandlung (nicht öffentlich)|signed=Vertrag unterzeichnet (öffentlich)|active=Aktiv (öffentlich)', 'negotiation', 'Erst bei „unterzeichnet“ oder „aktiv“ erscheint der Partner auf der Website.', 'partner' ),
		'partner_name'        => array( 'Name des Partners', 'text', 'Millennium International Ceramic Group', '', 'partner' ),
		'partner_country_de'  => array( 'Land des Partners (deutsch)', 'text', 'Iran', '', 'partner' ),
		'partner_country_en'  => array( 'Land des Partners (englisch)', 'text', 'Iran', '', 'partner' ),
		'partner_url'         => array( 'Website des Partners', 'text', '', 'z. B. https://… (die .ir-Domain von Millennium).', 'partner' ),
		'partner_scope_de'    => array( 'Umfang der Lizenz (deutsch)', 'textarea', 'Porzellan für Tisch, Dekoration und Sanitär. Lizenz für Standard, Technologie und Marke.', '', 'partner' ),
		'partner_scope_en'    => array( 'Umfang der Lizenz (englisch)', 'textarea', 'Porcelain for table, decoration and sanitary use. Licence for standard, technology and brand.', '', 'partner' ),
		// Nachweise
		'evidence'            => array( 'Prüfnachweise', 'textarea-lg', '', 'Eine Zeile je Nachweis: Prüfung (de) | Prüfung (en) | Norm/Methode | Ergebnis | Datum | Link zum PDF. Erscheint auf der Seite „Standard & Qualität“, sobald mindestens eine Zeile eingetragen ist.', 'evidence' ),
		// Veröffentlichung
		'noindex'             => array( 'Suchmaschinen ausschließen (noindex)', 'checkbox', '1', 'Aktiv lassen, bis Impressum und Datenschutz vollständig sind.', 'site' ),
		'fa_preview'          => array( 'Persische Vorschau unter /fa/', 'checkbox', '1', 'Interne Lesefassung auf Persisch: nirgends verlinkt, für Suchmaschinen gesperrt. Deaktivieren, um sie vollständig abzuschalten.', 'site' ),
		'notify_email'        => array( 'Empfänger für Anfragen', 'text', '', 'Leer = Administrator-E-Mail.', 'site' ),
	);
}

function fq_setting_groups() {
	return array(
		'legal'    => 'Unternehmen und Impressum',
		'privacy'  => 'Hosting und Datenschutz',
		'partner'  => 'Lizenzpartner',
		'evidence' => 'Prüfnachweise',
		'site'     => 'Veröffentlichung',
	);
}

function fq_setting( $key ) {
	$s = get_option( 'fq_settings', array() );
	$f = fq_setting_fields();
	if ( is_array( $s ) && array_key_exists( $key, $s ) ) {
		return $s[ $key ];
	}
	return isset( $f[ $key ] ) ? $f[ $key ][2] : '';
}

/** Firm name with "i. G." while in formation. */
function fq_company( $lang = 'de' ) {
	$name = trim( (string) fq_setting( 'company_name' ) );
	if ( 'in_registration' === fq_setting( 'legal_status' ) ) {
		$name .= ' ' . fq_ui( 'status.in_registration', $lang );
	}
	return $name;
}

/** Is the licence partner public? */
function fq_partner_public() {
	return in_array( fq_setting( 'partner_status' ), array( 'signed', 'active' ), true );
}

/** Parsed evidence rows. */
function fq_evidence( $lang ) {
	$rows = array();
	foreach ( preg_split( '/\R/u', (string) fq_setting( 'evidence' ) ) as $line ) {
		$c = array_map( 'trim', explode( '|', $line ) );
		if ( count( $c ) < 4 || '' === $c[0] ) {
			continue;
		}
		$rows[] = array(
			'test'   => 'en' === $lang && ! empty( $c[1] ) ? $c[1] : $c[0],
			'method' => $c[2],
			'result' => $c[3],
			'date'   => isset( $c[4] ) ? $c[4] : '',
			'file'   => isset( $c[5] ) ? esc_url_raw( $c[5] ) : '',
		);
	}
	return $rows;
}

/** Missing items for the status page. */
function fq_missing() {
	$m = array();
	foreach ( array( 'directors', 'street', 'postcode_city', 'email' ) as $k ) {
		if ( '' === trim( (string) fq_setting( $k ) ) ) {
			$m[] = 'Impressum: ' . fq_setting_fields()[ $k ][0];
		}
	}
	if ( 'registered' === fq_setting( 'legal_status' ) && ( '' === fq_setting( 'register_court' ) || '' === fq_setting( 'register_number' ) ) ) {
		$m[] = 'Impressum: Registergericht und Registernummer (Status ist „eingetragen“)';
	}
	if ( '' === trim( (string) fq_setting( 'hosting_location' ) ) || 'unknown' === fq_setting( 'hosting_in_eu' ) ) {
		$m[] = 'Datenschutz: Serverstandort des Hostings';
	}
	if ( fq_partner_public() && '' === trim( (string) fq_setting( 'partner_url' ) ) ) {
		$m[] = 'Partner: Website von Millennium';
	}
	return $m;
}

/** Search-engine control. */
add_filter( 'wp_robots', function ( $robots ) {
	if ( fq_setting( 'noindex' ) || ( function_exists( 'fqt_lang' ) && 'fa' === fqt_lang() ) ) {
		$robots['noindex']  = true;
		$robots['nofollow'] = true;
	}
	return $robots;
} );
add_filter( 'robots_txt', function ( $out ) {
	return fq_setting( 'noindex' ) ? "User-agent: *\nDisallow: /\n" : $out . "\nSitemap: " . home_url( '/sitemap.xml' ) . "\n";
}, 20 );
add_action( 'send_headers', function () {
	if ( fq_setting( 'noindex' ) ) {
		header( 'X-Robots-Tag: noindex, nofollow' );
	}
} );
