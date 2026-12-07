<?php
defined( 'ABSPATH' ) || exit;
$lang    = fqt_lang();
$de      = 'de' === $lang;
$public  = fq_partner_public();
$preview = fq_draft_preview();
fqt_page_head( fqt_t( 'kicker' ), fqt_t( 'title' ), fqt_t( 'lead' ) );
?>
<?php if ( $preview && ! $public ) : ?>
<div class="wrap"><div class="draft-banner"><?php if ( 'fa' === $lang ) : ?><strong>پیش‌نویس – فقط برای مدیران سایت قابل مشاهده است و منتشر نشده.</strong> متن پیشنهادی (پیوست ۵ پیش‌نویس قرارداد). فقط وقتی عمومی می‌شود که قرارداد امضا شده، حقوق تأیید شده، هر دو طرف متن را تأیید کرده‌اند و نام حقوقی هر دو طرف وارد شده باشد.<?php else : ?><strong><?php echo $de ? 'ENTWURF – nur für Administratoren sichtbar, nicht veröffentlicht.' : 'DRAFT – visible to administrators only, not published.'; ?></strong> <?php echo $de ? 'Vorgeschlagener Wortlaut (Anlage 5 des Vertragsentwurfs). Er erscheint öffentlich erst, wenn der Vertrag unterzeichnet ist, die Rechte geprüft sind, beide Parteien den Wortlaut freigegeben haben und beide rechtlichen Namen eingetragen sind.' : 'Proposed wording (Annex 5 of the draft agreement). It appears publicly only once the agreement is signed, the rights are verified, both parties have approved the wording and both legal names are entered.'; ?><?php endif; ?></div></div>
<?php endif; ?>
<?php if ( $public || $preview ) : ?>
<section class="section section-top-0">
	<div class="wrap">
		<?php if ( $public ) : ?><?php fqt_partner_card(); ?><?php endif; ?>
		<div class="coop reveal<?php echo $public ? '' : ' is-draft'; ?>">
			<p class="kicker"><?php fqt_e( 'coop_title' ); ?></p>
			<blockquote class="coop-text"><?php echo fqt_coop_statement( ! $public ); // phpcs:ignore -- escaped inside ?></blockquote>
		</div>
	</div>
</section>
<?php endif; ?>
<?php if ( ! $public ) : ?>
<section class="section section-top-0">
	<div class="wrap"><p class="note listing-note"><?php fqt_e( 'listing_note' ); ?></p></div>
</section>
<?php endif; ?>

<section class="section<?php echo $public ? ' section-tint' : ''; ?>">
	<div class="wrap split">
		<div class="split-head">
			<?php fqt_kicker( fqt_t( 'become_title' ) ); ?>
		</div>
		<?php fqt_rows( fq_pairs( fqt_t( 'become' ) ) ); ?>
	</div>
</section>

<?php get_template_part( 'parts/cta' ); ?>
