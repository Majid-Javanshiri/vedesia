<?php
defined( 'ABSPATH' ) || exit;

/**
 * Hero drawing: technical half section of a plate with a cup.
 * Right of the axis the section (hatched material), left the outline only –
 * the same idea as the FORMQUELL mark. Lines draw in on load (CSS).
 */
function fqt_drawing( $label ) {
	$plate_r = 'M360 452 H500 C560 452 610 440 652 420 Q658 418 657 425 C612 448 560 461 506 461 H470 V474 H455 V461 H360 Z';
	$cup_r   = 'M360 432 H396 C440 424 450 330 446 260 H452 C458 330 450 428 406 444 L404 452 H394 L392 446 H360 Z';
	ob_start();
	?>
<svg class="drawing" viewBox="0 0 720 560" role="img" aria-label="<?php echo esc_attr( $label ); ?>">
	<defs>
		<pattern id="fq-hatch" width="7" height="7" patternUnits="userSpaceOnUse" patternTransform="rotate(45)">
			<line x1="0" y1="0" x2="0" y2="7" stroke="currentColor" stroke-width="1"/>
		</pattern>
		<marker id="fq-arr" viewBox="0 0 10 10" refX="9" refY="5" markerWidth="8" markerHeight="8" orient="auto-start-reverse"><path d="M0 1 L9 5 L0 9" fill="none" stroke="currentColor" stroke-width="1.2"/></marker>
	</defs>
	<g class="dr-grid" stroke="currentColor" stroke-width=".5">
		<?php for ( $x = 40; $x <= 680; $x += 40 ) : ?><line x1="<?php echo (int) $x; ?>" y1="20" x2="<?php echo (int) $x; ?>" y2="540"/><?php endfor; ?>
		<?php for ( $y = 20; $y <= 540; $y += 40 ) : ?><line x1="40" y1="<?php echo (int) $y; ?>" x2="680" y2="<?php echo (int) $y; ?>"/><?php endfor; ?>
	</g>
	<!-- section (right): hatched material -->
	<g class="dr-section">
		<path d="<?php echo esc_attr( $plate_r ); ?>" fill="url(#fq-hatch)"/>
		<path d="<?php echo esc_attr( $cup_r ); ?>" fill="url(#fq-hatch)"/>
	</g>
	<g class="dr-lines" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round">
		<path class="draw" pathLength="1" d="<?php echo esc_attr( $plate_r ); ?>"/>
		<path class="draw" pathLength="1" d="<?php echo esc_attr( $cup_r ); ?>"/>
		<!-- outline (left): mirrored silhouette only -->
		<g transform="translate(720 0) scale(-1 1)">
			<path class="draw" pathLength="1" d="M360 452 H500 C560 452 610 440 652 420 Q658 418 657 425 C612 448 560 461 506 461 H470 V474 H455 V461 H360"/>
			<path class="draw" pathLength="1" d="M360 260 H452 C458 330 450 428 406 444 L404 452 H394 L392 446 H360"/>
		</g>
		<path class="draw" pathLength="1" d="M268 296 C214 300 214 398 286 404" stroke-width="1.6"/>
		<path class="draw" pathLength="1" d="M270 312 C232 318 232 386 280 390" stroke-width="1"/>
	</g>
	<!-- axis -->
	<line class="dr-axis" x1="360" y1="200" x2="360" y2="500" stroke="currentColor" stroke-width="1" stroke-dasharray="18 4 3 4"/>
	<!-- dimensions -->
	<g class="dr-dim" stroke="currentColor" stroke-width=".9" fill="none">
		<path d="M63 478 V522 M657 432 V522"/>
		<line x1="66" y1="512" x2="654" y2="512" marker-start="url(#fq-arr)" marker-end="url(#fq-arr)"/>
		<path d="M456 258 H520 M412 452 H520"/>
		<line x1="508" y1="262" x2="508" y2="448" marker-start="url(#fq-arr)" marker-end="url(#fq-arr)"/>
		<path d="M449 330 L560 296 H600"/>
	</g>
	<g class="dr-text" fill="currentColor">
		<text x="360" y="505" text-anchor="middle">Ø D</text>
		<text x="518" y="360">h</text>
		<text x="566" y="290">t</text>
		<text x="352" y="192" text-anchor="end">A</text>
		<text x="368" y="192">A</text>
	</g>
	<g class="dr-block" fill="none" stroke="currentColor" stroke-width=".9">
		<rect x="420" y="40" width="260" height="64"/>
		<line x1="420" y1="72" x2="680" y2="72"/>
		<line x1="612" y1="40" x2="612" y2="72"/>
	</g>
	<g class="dr-text dr-block-text" fill="currentColor">
		<text x="432" y="62">FORMQUELL</text>
		<text x="432" y="93"><?php echo esc_html( $label ); ?></text>
		<text x="624" y="62">A–A</text>
	</g>
</svg>
	<?php
	return ob_get_clean();
}
