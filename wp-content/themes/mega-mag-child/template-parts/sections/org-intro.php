<?php
/**
 * Qom Cemeteries & Organization Introduction homepage section template.
 *
 * Keeps a clean single wide card (without tab switcher or highlight chips),
 * dynamically controlled from the «معرفی سازمان» (`qomaram_org`) CPT in WP Admin.
 *
 * @package mega-mag-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title_light   = isset( $args['title_light'] ) ? $args['title_light'] : 'معرفی';
$title_bold    = isset( $args['title_bold'] ) ? $args['title_bold'] : 'آرامستان‌های قم';
$logo          = isset( $args['logo'] ) ? $args['logo'] : QOMARAM_DEFAULT_ORG_LOGO;
$directory_url = function_exists( 'qomaram_get_org_directory_url' ) ? qomaram_get_org_directory_url() : home_url( '/cemeteries/' );

$items = function_exists( 'qomaram_get_org_home_items' ) ? qomaram_get_org_home_items( 1 ) : array();
$item  = ! empty( $items ) ? $items[0] : array(
	'id'        => 0,
	'title'     => isset( $args['subtitle'] ) ? $args['subtitle'] : 'سازمان آرامستان‌های بهشت معصومه (س) شهرداری قم',
	'eyebrow'   => isset( $args['subtitle'] ) ? $args['subtitle'] : 'سازمان آرامستان‌های بهشت معصومه (س) شهرداری قم',
	'text'      => isset( $args['text'] ) ? $args['text'] : '',
	'image_url' => isset( $args['image'] ) ? $args['image'] : '',
	'cta_label' => isset( $args['cta_label'] ) ? $args['cta_label'] : 'مشاهده معرفی کامل',
	'cta_url'   => isset( $args['cta_url'] ) ? $args['cta_url'] : $directory_url,
);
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
			<?php if ( '' !== trim( $item['eyebrow'] ) ) : ?>
				<div class="qomaram-org-intro__eyebrow">
					<?php if ( '' !== trim( $logo ) ) : ?>
						<img class="qomaram-org-intro__emblem" src="<?php echo esc_url( $logo ); ?>" alt="" loading="lazy" />
					<?php endif; ?>
					<span><?php echo esc_html( $item['eyebrow'] ); ?></span>
				</div>
			<?php endif; ?>

			<p class="qomaram-org-intro__text"><?php echo wp_kses_post( $item['text'] ); ?></p>

			<div class="qomaram-org-intro__actions">
				<?php if ( '' !== trim( $item['cta_label'] ) && '' !== trim( $item['cta_url'] ) ) : ?>
					<a class="qomaram-btn qomaram-btn--primary" href="<?php echo esc_url( $item['cta_url'] ); ?>">
						<?php echo esc_html( $item['cta_label'] ); ?>
					</a>
				<?php endif; ?>
				<a class="qomaram-btn qomaram-btn--ghost" href="<?php echo esc_url( $directory_url ); ?>">
					فهرست آرامستان‌های قم
				</a>
			</div>
		</div>

		<?php if ( '' !== trim( $item['image_url'] ) ) : ?>
			<div class="qomaram-org-intro__media">
				<img src="<?php echo esc_url( $item['image_url'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" loading="lazy" />
			</div>
		<?php endif; ?>
	</div>
</section>
