<?php
/**
 * Modern Homepage Hero Section (کلام نور + اسلایدر تازه‌ترین اخبار).
 *
 * Replaces the legacy `6539` raster-cutout Hero & `6157` loop template with a clean,
 * responsive glassmorphic architectural hero matching Qomaram's green/charcoal visual language,
 * displaying the Hadith beside an interactive Latest News (`qomaram_news`) slider.
 *
 * @package mega-mag-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$instance_id  = sanitize_html_class( isset( $args['instance_id'] ) ? $args['instance_id'] : 'qomaram-hero' );
$posts_limit  = isset( $args['posts_per_page'] ) ? max( 1, min( 5, absint( $args['posts_per_page'] ) ) ) : 5;
$hadith_title = isset( $args['hadith_title'] ) ? $args['hadith_title'] : 'امام جعفر صادق (علیه‌السلام):';
$hadith_ar    = isset( $args['hadith_ar'] ) ? $args['hadith_ar'] : 'اَكثِرِالزّادَ فَإنَّ السَّفَر بَعیدٌ!';
$hadith_fa    = isset( $args['hadith_fa'] ) ? $args['hadith_fa'] : 'همراه خود توشه و ساز و برگ را زیاد بردار که سفر، طولانی و دور و دراز است!';

$hero_query = new WP_Query(
	array(
		'post_type'      => QOMARAM_NEWS_CPT,
		'post_status'    => 'publish',
		'posts_per_page' => $posts_limit,
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);

$items = array();
if ( $hero_query->have_posts() ) {
	while ( $hero_query->have_posts() ) {
		$hero_query->the_post();
		$items[] = qomaram_get_news_item_data( get_the_ID() );
	}
	wp_reset_postdata();
}

$prev_id = $instance_id . '-prev';
$next_id = $instance_id . '-next';
$dots_id = $instance_id . '-dots';
?>
<section class="qomaram-section qomaram-hero" id="<?php echo esc_attr( $instance_id ); ?>" aria-label="معرفی و تازه‌ترین اخبار سازمان آرامستان‌های قم">
	<div class="qomaram-hero__shell">
		<div class="qomaram-hero__bg-orb qomaram-hero__bg-orb--one" aria-hidden="true"></div>
		<div class="qomaram-hero__bg-orb qomaram-hero__bg-orb--two" aria-hidden="true"></div>

		<div class="qomaram-hero__grid">
			<div class="qomaram-hero__editorial">
				<h1 class="qomaram-hero__hadith-title"><?php echo esc_html( $hadith_title ); ?></h1>
				<p class="qomaram-hero__hadith-ar" lang="ar"><?php echo esc_html( $hadith_ar ); ?></p>
				<p class="qomaram-hero__hadith-fa"><?php echo esc_html( $hadith_fa ); ?></p>
			</div>

			<div class="qomaram-hero__news-panel">
				<div class="qomaram-hero__panel-head">
					<div class="qomaram-hero__panel-title-wrap">
						<span class="qomaram-hero__live-dot" aria-hidden="true"></span>
						<h2 class="qomaram-hero__panel-title">تازه‌ترین اخبار</h2>
					</div>

					<?php if ( count( $items ) > 1 ) : ?>
						<div class="qomaram-hero__panel-controls">
							<button type="button" id="<?php echo esc_attr( $prev_id ); ?>" class="qomaram-nav-btn qomaram-hero__nav-btn" aria-label="خبر قبلی">
								<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
							</button>
							<button type="button" id="<?php echo esc_attr( $next_id ); ?>" class="qomaram-nav-btn qomaram-hero__nav-btn" aria-label="خبر بعدی">
								<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"></polyline></svg>
							</button>
						</div>
					<?php endif; ?>
				</div>

				<?php if ( ! empty( $items ) ) : ?>
					<div
						class="swiper swiper-container qomaram-hero-swiper"
						dir="rtl"
						data-prev="#<?php echo esc_attr( $prev_id ); ?>"
						data-next="#<?php echo esc_attr( $next_id ); ?>"
						data-pagination="#<?php echo esc_attr( $dots_id ); ?>"
					>
						<div class="swiper-wrapper">
							<?php foreach ( $items as $item ) : ?>
								<article class="swiper-slide qomaram-hero-slide">
									<div class="qomaram-hero-card">
										<a
											class="qomaram-hero-card__media"
											href="<?php echo esc_url( $item['card_href'] ); ?>"
											<?php echo $item['card_external'] ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
										>
											<img src="<?php echo esc_url( $item['thumb_url'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" />
										</a>

										<div class="qomaram-hero-card__body">
											<div class="qomaram-hero-card__meta">
												<span class="qomaram-hero-card__date"><?php echo esc_html( $item['date'] ); ?></span>
											</div>

											<h3 class="qomaram-hero-card__title">
												<a
													href="<?php echo esc_url( $item['card_href'] ); ?>"
													<?php echo $item['card_external'] ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
												>
													<?php echo esc_html( $item['title'] ); ?>
												</a>
											</h3>

											<?php if ( '' !== $item['excerpt'] ) : ?>
												<p class="qomaram-hero-card__excerpt"><?php echo esc_html( $item['excerpt'] ); ?></p>
											<?php endif; ?>

											<div class="qomaram-hero-card__footer">
												<a
													class="qomaram-hero-card__link"
													href="<?php echo esc_url( $item['card_href'] ); ?>"
													<?php echo $item['card_external'] ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
												>
													مطالعه بیشتر
												</a>
											</div>
										</div>
									</div>
								</article>
							<?php endforeach; ?>
						</div>
					</div>

					<?php if ( count( $items ) > 1 ) : ?>
						<div class="qomaram-hero__panel-foot">
							<div id="<?php echo esc_attr( $dots_id ); ?>" class="qomaram-hero__dots"></div>
						</div>
					<?php endif; ?>
				<?php else : ?>
					<div class="qomaram-hero__empty">
						<p>هنوز خبری در بخش «آخرین مطالب» منتشر نشده است.</p>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
