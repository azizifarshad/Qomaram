<?php
/**
 * Virtual Pilgrimage Coming Soon blurred showcase template.
 *
 * @package mega-mag-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$badge      = isset( $args['badge'] ) ? $args['badge'] : 'به‌زودی';
$title      = isset( $args['title'] ) ? $args['title'] : '';
$text       = isset( $args['text'] ) ? $args['text'] : '';
$image      = isset( $args['image'] ) ? $args['image'] : '';
$cta_label  = isset( $args['cta_label'] ) ? $args['cta_label'] : '';
$cta_url    = isset( $args['cta_url'] ) ? $args['cta_url'] : '';
$home_label = isset( $args['home_label'] ) ? $args['home_label'] : '';
$home_url   = isset( $args['home_url'] ) ? $args['home_url'] : '';
?>
<section class="qomaram-section qomaram-virtual-ziyarat" aria-label="<?php echo esc_attr( $title ); ?>">
	<div class="qomaram-virtual-ziyarat__stage">
		<?php if ( '' !== trim( $image ) ) : ?>
			<img class="qomaram-virtual-ziyarat__bg" src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $title ); ?>" />
		<?php endif; ?>
		<div class="qomaram-virtual-ziyarat__veil" aria-hidden="true"></div>

		<div class="qomaram-virtual-ziyarat__overlay">
			<span class="qomaram-virtual-ziyarat__badge">
				<span class="qomaram-virtual-ziyarat__dot" aria-hidden="true"></span>
				<?php echo esc_html( $badge ); ?>
			</span>

			<?php if ( '' !== trim( $title ) ) : ?>
				<h1 class="qomaram-virtual-ziyarat__title"><?php echo esc_html( $title ); ?></h1>
			<?php endif; ?>

			<?php if ( '' !== trim( $text ) ) : ?>
				<p class="qomaram-virtual-ziyarat__text"><?php echo wp_kses_post( $text ); ?></p>
			<?php endif; ?>

			<div class="qomaram-virtual-ziyarat__actions">
				<?php if ( '' !== trim( $cta_label ) && '' !== trim( $cta_url ) ) : ?>
					<a class="qomaram-btn qomaram-btn--primary" href="<?php echo esc_url( $cta_url ); ?>" target="_blank" rel="noopener noreferrer">
						<?php echo esc_html( $cta_label ); ?>
					</a>
				<?php endif; ?>
				<?php if ( '' !== trim( $home_label ) && '' !== trim( $home_url ) ) : ?>
					<a class="qomaram-btn qomaram-btn--ghost" href="<?php echo esc_url( $home_url ); ?>">
						<?php echo esc_html( $home_label ); ?>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
