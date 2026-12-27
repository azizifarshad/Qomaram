<?php
/**
 * Organization introduction section template.
 *
 * @package mega-mag-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title_light = isset( $args['title_light'] ) ? $args['title_light'] : '';
$title_bold  = isset( $args['title_bold'] ) ? $args['title_bold'] : '';
$subtitle    = isset( $args['subtitle'] ) ? $args['subtitle'] : '';
$text        = isset( $args['text'] ) ? $args['text'] : '';
$image       = isset( $args['image'] ) ? $args['image'] : '';
$logo        = isset( $args['logo'] ) ? $args['logo'] : '';
$cta_label   = isset( $args['cta_label'] ) ? $args['cta_label'] : '';
$cta_url     = isset( $args['cta_url'] ) ? $args['cta_url'] : '';
?>
<section class="qomaram-section qomaram-org-intro" aria-label="<?php echo esc_attr( trim( $title_light . ' ' . $title_bold ) ); ?>">
	<div class="qomaram-section-header">
		<h2 class="qomaram-pill-heading">
			<span class="qomaram-pill-heading__badge">
				<span class="qomaram-pill-heading__light"><?php echo esc_html( $title_light ); ?></span>
				<span class="qomaram-pill-heading__bold"><?php echo esc_html( $title_bold ); ?></span>
			</span>
		</h2>
		<span class="qomaram-section-header__line" aria-hidden="true"></span>
	</div>

	<div class="qomaram-org-intro__card">
		<div class="qomaram-org-intro__content">
			<?php if ( '' !== trim( $subtitle ) ) : ?>
				<div class="qomaram-org-intro__eyebrow">
					<?php if ( '' !== trim( $logo ) ) : ?>
						<img class="qomaram-org-intro__emblem" src="<?php echo esc_url( $logo ); ?>" alt="" loading="lazy" />
					<?php endif; ?>
					<span><?php echo esc_html( $subtitle ); ?></span>
				</div>
			<?php endif; ?>

			<p class="qomaram-org-intro__text"><?php echo wp_kses_post( $text ); ?></p>

			<div class="qomaram-org-intro__highlights">
				<div class="qomaram-org-intro__chip">جستجو و راهنمایی الکترونیکی قبور</div>
				<div class="qomaram-org-intro__chip">تکریم خانواده شهدا و مفاخر</div>
				<div class="qomaram-org-intro__chip">خدمات تدفین و ساماندهی قطعات</div>
			</div>

			<?php if ( '' !== trim( $cta_label ) && '' !== trim( $cta_url ) ) : ?>
				<div class="qomaram-org-intro__actions">
					<a class="qomaram-btn qomaram-btn--primary" href="<?php echo esc_url( $cta_url ); ?>">
						<?php echo esc_html( $cta_label ); ?>
					</a>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( '' !== trim( $image ) ) : ?>
			<div class="qomaram-org-intro__media">
				<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( trim( $title_light . ' ' . $title_bold ) ); ?>" loading="lazy" />
			</div>
		<?php endif; ?>
	</div>
</section>
