<?php
defined( 'ABSPATH' ) || exit;
$lang  = fqt_lang();
$page  = fqt_page();
$other = 'de' === $lang ? 'en' : 'de';
$nav   = array( 'licensing', 'standard', 'partners', 'company' );
$canon = '404' === $page ? '' : fqt_url( $page, $lang );
?><!doctype html>
<html lang="<?php echo esc_attr( $lang ); ?>" dir="<?php echo 'fa' === $lang ? 'rtl' : 'ltr'; ?>" class="no-js">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="<?php echo esc_attr( fqt_meta( 'desc' ) ); ?>">
<?php if ( $canon && 'fa' !== $lang ) : ?>
<link rel="canonical" href="<?php echo esc_url( $canon ); ?>">
<link rel="alternate" hreflang="de" href="<?php echo esc_url( fqt_url( $page, 'de' ) ); ?>">
<link rel="alternate" hreflang="en" href="<?php echo esc_url( fqt_url( $page, 'en' ) ); ?>">
<link rel="alternate" hreflang="x-default" href="<?php echo esc_url( fqt_url( $page, 'de' ) ); ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="FORMQUELL">
<meta property="og:title" content="<?php echo esc_attr( fqt_meta( 'title' ) ); ?>">
<meta property="og:description" content="<?php echo esc_attr( fqt_meta( 'desc' ) ); ?>">
<meta property="og:url" content="<?php echo esc_url( $canon ); ?>">
<?php if ( file_exists( FQT_DIR . '/assets/img/og.png' ) ) : ?><meta property="og:image" content="<?php echo esc_url( FQT_URI . '/assets/img/og.png' ); ?>"><?php endif; ?>
<meta property="og:locale" content="<?php echo 'de' === $lang ? 'de_DE' : 'en_GB'; ?>">
<?php endif; ?>
<link rel="icon" href="<?php echo esc_url( FQT_URI . '/assets/img/favicon.svg' ); ?>" type="image/svg+xml">
<link rel="preload" href="<?php echo esc_url( FQT_URI . '/assets/fonts/' . ( 'fa' === $lang ? 'vazirmatn-arabic-wght-normal.woff2' : 'geist-latin-wght-normal.woff2' ) ); ?>" as="font" type="font/woff2" crossorigin>
<meta name="theme-color" content="#F4F2ED">
<?php wp_head(); ?>
</head>
<body class="<?php echo esc_attr( 'pg-' . $page ); ?>">
<a class="skip" href="#main"><?php fqt_uie( 'skip' ); ?></a>
<header class="site-header" data-header>
	<div class="wrap header-row">
		<a class="brand" href="<?php echo esc_url( fqt_url( 'home' ) ); ?>" aria-label="FORMQUELL – <?php fqt_uie( 'nav.home' ); ?>"><?php echo fqt_logo( 'logo' ); // phpcs:ignore -- static SVG ?></a>
		<nav class="nav" id="nav" aria-label="<?php fqt_uie( 'menu' ); ?>" data-nav>
			<div class="nav-head">
				<span class="nav-head-mark"><?php echo fqt_mark( 'mark' ); // phpcs:ignore ?></span>
				<button class="icon-btn" type="button" data-nav-close aria-label="<?php fqt_uie( 'close' ); ?>"><svg viewBox="0 0 20 20" aria-hidden="true"><path d="M4 4l12 12M16 4L4 16" stroke="currentColor" stroke-width="1.6"/></svg></button>
			</div>
			<ul class="nav-list">
				<?php foreach ( $nav as $i => $k ) : ?>
					<li><a href="<?php echo esc_url( fqt_url( $k ) ); ?>"<?php echo $k === $page ? ' aria-current="page"' : ''; ?>><span class="nav-num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><?php fqt_uie( 'nav.' . $k ); ?></a></li>
				<?php endforeach; ?>
			</ul>
			<div class="nav-foot">
				<?php if ( 'fa' === $lang ) : ?>
					<span class="lang lang-multi"><span class="lang-cur">FA</span><span class="lang-sep">/</span><a href="<?php echo esc_url( '404' === $page ? fqt_url( 'home', 'de' ) : fqt_url( $page, 'de' ) ); ?>" hreflang="de" lang="de">DE</a><span class="lang-sep">/</span><a href="<?php echo esc_url( '404' === $page ? fqt_url( 'home', 'en' ) : fqt_url( $page, 'en' ) ); ?>" hreflang="en" lang="en">EN</a></span>
				<?php else : ?>
				<a class="lang" href="<?php echo esc_url( '404' === $page ? fqt_url( 'home', $other ) : fqt_url( $page, $other ) ); ?>" hreflang="<?php echo esc_attr( $other ); ?>" lang="<?php echo esc_attr( $other ); ?>" aria-label="<?php echo esc_attr( fqt_ui( 'lang.label' ) . ': ' . ( 'de' === $other ? 'Deutsch' : 'English' ) ); ?>"><span class="lang-cur"><?php echo esc_html( strtoupper( $lang ) ); ?></span><span class="lang-sep">/</span><span><?php echo esc_html( strtoupper( $other ) ); ?></span></a>
				<?php endif; ?>
				<a class="btn btn-ink btn-sm" href="<?php echo esc_url( fqt_url( 'contact' ) ); ?>"<?php echo 'contact' === $page ? ' aria-current="page"' : ''; ?>><?php fqt_uie( 'cta.request' ); ?></a>
			</div>
		</nav>
		<button class="menu-btn" type="button" data-nav-open aria-controls="nav" aria-expanded="false"><span><?php fqt_uie( 'menu' ); ?></span><svg viewBox="0 0 20 20" aria-hidden="true"><path d="M3 7h14M3 13h14" stroke="currentColor" stroke-width="1.6"/></svg></button>
	</div>
</header>
<main id="main">
