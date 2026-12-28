<?php
/**
 * Custom Homepage Latest News (آخرین مطالب) carousel section.
 *
 * Driven by the `qomaram_news` CPT in WP Admin, allowing dedicated control over
 * image, title, short card excerpt, full news text, source link, and click mode.
 *
 * @package mega-mag-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$instance_id    = sanitize_html_class( isset( $args['instance_id'] ) ? $args['instance_id'] : 'akharin-mataleb' );
$title_light    = isset( $args['title_light'] ) ? $args['title_light'] : 'آخرین';
$title_bold     = isset( $args['title_bold'] ) ? $args['title_bold'] : 'مطالب';
$posts_per_page = isset( $args['posts_per_page'] ) ? max( 1, absint( $args['posts_per_page'] ) ) : 8;
$more_label     = isset( $args['more_label'] ) ? $args['more_label'] : 'ادامه مطالب';
$more_url       = isset( $args['more_url'] ) ? $args['more_url'] : '';

$news_query = new WP_Query(
	array(
		'post_type'      => QOMARAM_NEWS_CPT,
		'post_status'    => 'publish',
		'posts_per_page' => $posts_per_page,
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);

$items = array();
if ( $news_query->have_posts() ) {
	while ( $news_query->have_posts() ) {
		$news_query->the_post();
		$items[] = qomaram_get_news_item_data( get_the_ID() );
	}
	wp_reset_postdata();
}

$item_count   = count( $items );
$desktop_cols = $item_count > 0 ? min( 4, $item_count ) : 4;
$tablet_cols  = $item_count > 0 ? min( 2, $item_count ) : 2;
$swiper_id    = 'qomaram-swiper-' . $instance_id;
$prev_id      = 'qomaram-prev-' . $instance_id;
$next_id      = 'qomaram-next-' . $instance_id;
?>
<section class="qomaram-section qomaram-latest-news" id="<?php echo esc_attr( $instance_id ); ?>" aria-label="<?php echo esc_attr( trim( $title_light . ' ' . $title_bold ) ); ?>">
	<div class="qomaram-section-header">
		<h2 class="qomaram-pill-heading">
			<span class="qomaram-pill-heading__badge">
				<span class="qomaram-pill-heading__light"><?php echo esc_html( $title_light ); ?></span>
				<span class="qomaram-pill-heading__bold"><?php echo esc_html( $title_bold ); ?></span>
			</span>
		</h2>
		<span class="qomaram-section-header__line" aria-hidden="true"></span>
		<div class="qomaram-section-header__nav">
			<button type="button" id="<?php echo esc_attr( $prev_id ); ?>" class="qomaram-nav-btn qomaram-nav-btn--prev" aria-label="قبلی">
				<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
			</button>
			<button type="button" id="<?php echo esc_attr( $next_id ); ?>" class="qomaram-nav-btn qomaram-nav-btn--next" aria-label="بعدی">
				<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"></polyline></svg>
			</button>
		</div>
	</div>

	<?php if ( ! empty( $items ) ) : ?>
		<div
			id="<?php echo esc_attr( $swiper_id ); ?>"
			class="swiper swiper-container qomaram-martyrs-swiper qomaram-latest-news__swiper"
			dir="rtl"
			data-prev="#<?php echo esc_attr( $prev_id ); ?>"
			data-next="#<?php echo esc_attr( $next_id ); ?>"
			data-desktop-cols="<?php echo esc_attr( (string) $desktop_cols ); ?>"
			data-tablet-cols="<?php echo esc_attr( (string) $tablet_cols ); ?>"
		>
			<div class="swiper-wrapper">
				<?php foreach ( $items as $item ) : ?>
					<article class="swiper-slide qomaram-post-card qomaram-post-card--color qomaram-news-card">
						<a
							class="qomaram-post-card__thumb qomaram-news-card__thumb"
							href="<?php echo esc_url( $item['card_href'] ); ?>"
							<?php echo $item['card_external'] ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
						>
							<img src="<?php echo esc_url( $item['thumb_url'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" loading="lazy" />
							<?php if ( '' !== $item['source_name'] ) : ?>
								<span class="qomaram-news-card__source-badge"><?php echo esc_html( $item['source_name'] ); ?></span>
							<?php endif; ?>
						</a>

						<div class="qomaram-post-card__body">
							<h3 class="qomaram-post-card__title">
								<a
									href="<?php echo esc_url( $item['card_href'] ); ?>"
									<?php echo $item['card_external'] ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
								>
									<?php echo esc_html( $item['title'] ); ?>
								</a>
							</h3>

							<?php if ( '' !== $item['excerpt'] ) : ?>
								<p class="qomaram-post-card__excerpt qomaram-news-card__excerpt"><?php echo esc_html( $item['excerpt'] ); ?></p>
							<?php endif; ?>

							<div class="qomaram-post-card__meta">
								<span class="qomaram-post-card__date"><?php echo esc_html( $item['date'] ); ?></span>
								<div class="qomaram-news-card__links">
									<?php if ( $item['card_external'] ) : ?>
										<a class="qomaram-post-card__readmore" href="<?php echo esc_url( $item['card_href'] ); ?>" target="_blank" rel="noopener noreferrer">مشاهده در منبع ↗</a>
									<?php else : ?>
										<a class="qomaram-post-card__readmore" href="<?php echo esc_url( $item['permalink'] ); ?>">مشاهده خبر</a>
										<?php if ( '' !== $item['source_url'] ) : ?>
											<a class="qomaram-news-card__source-link" href="<?php echo esc_url( $item['source_url'] ); ?>" target="_blank" rel="noopener noreferrer" title="مشاهده در منبع اصلی">منبع ↗</a>
										<?php endif; ?>
									<?php endif; ?>
								</div>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>

		<?php if ( '' !== trim( $more_label ) && '' !== trim( $more_url ) ) : ?>
			<div class="qomaram-latest-news__footer">
				<a class="qomaram-btn qomaram-btn--primary" href="<?php echo esc_url( $more_url ); ?>">
					<?php echo esc_html( $more_label ); ?>
				</a>
			</div>
		<?php endif; ?>
	<?php else : ?>
		<div class="qomaram-martyrs__empty">
			<div class="qomaram-martyrs__empty-icon" aria-hidden="true">❖</div>
			<h3 class="qomaram-martyrs__empty-title">هنوز خبری در بخش «آخرین مطالب» ثبت نشده است</h3>
			<p class="qomaram-martyrs__empty-desc">
				اخبار و مطالبی که از منوی «آخرین مطالب» در پیشخوان وردپرس منتشر شوند، به‌صورت خودکار در این بخش نمایش داده می‌شوند.
			</p>
		</div>
	<?php endif; ?>
</section>
