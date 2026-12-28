<?php
/**
 * Reusable Martyrs Showcase section (poster + descriptive text + posts/martyrs slider).
 *
 * @package mega-mag-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$instance_id    = sanitize_html_class( isset( $args['instance_id'] ) ? $args['instance_id'] : 'martyrs-section' );
$source         = isset( $args['source'] ) ? $args['source'] : 'posts';
$martyr_group   = isset( $args['martyr_group'] ) ? qomaram_normalize_martyr_group( $args['martyr_group'] ) : QOMARAM_GROUP_PLOT;
$title_light    = isset( $args['title_light'] ) ? $args['title_light'] : '';
$title_bold     = isset( $args['title_bold'] ) ? $args['title_bold'] : '';
$category_slug  = isset( $args['category'] ) ? sanitize_title( $args['category'] ) : '';
$posts_per_page = isset( $args['posts_per_page'] ) ? absint( $args['posts_per_page'] ) : 8;
$poster         = isset( $args['poster'] ) ? $args['poster'] : '';
$poster_badge   = isset( $args['poster_badge'] ) ? $args['poster_badge'] : trim( $title_light . ' ' . $title_bold );
$text_title     = isset( $args['text_title'] ) ? $args['text_title'] : trim( $title_light . ' ' . $title_bold );
$text           = isset( $args['text'] ) ? $args['text'] : '';
$more_label     = isset( $args['more_label'] ) ? $args['more_label'] : '';
$more_url       = isset( $args['more_url'] ) ? $args['more_url'] : '';
$fallback_image = isset( $args['fallback_image'] ) ? $args['fallback_image'] : '';

$slides = array();
$limit  = $posts_per_page > 0 ? $posts_per_page : 8;

$target_cpt = qomaram_get_post_type_for_group( $martyr_group );

if ( 'martyrs' === $source && post_type_exists( $target_cpt ) ) {
	$martyr_query = new WP_Query(
		array(
			'post_type'      => $target_cpt,
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'meta_query'     => array(
				array(
					'key'   => '_qomaram_show_on_home',
					'value' => '1',
				),
			),
		)
	);

	if ( $martyr_query->have_posts() ) {
		while ( $martyr_query->have_posts() ) {
			$martyr_query->the_post();
			$teaser   = qomaram_get_martyr_home_teaser_data( get_the_ID() );
			$summary  = '' !== $teaser['summary'] ? wp_trim_words( $teaser['summary'], 22, '...' ) : wp_trim_words( wp_strip_all_tags( get_the_content() ), 18, '...' );
			$slides[] = array(
				'title'     => $teaser['title'],
				'image_url' => $teaser['image_url'],
				'excerpt'   => $summary,
				'date'      => function_exists( 'qomaram_format_jalali_date' ) ? qomaram_format_jalali_date( get_the_ID() ) : get_the_date(),
				'permalink' => $teaser['permalink'],
				'cta'       => 'مشاهده پرونده شهید',
			);
		}
		wp_reset_postdata();
	}
}

if ( empty( $slides ) ) {
	$query_args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $limit,
		'ignore_sticky_posts' => true,
	);

	if ( '' !== $category_slug ) {
		$query_args['category_name'] = $category_slug;
	}

	$section_query = new WP_Query( $query_args );
	if ( $section_query->have_posts() ) {
		while ( $section_query->have_posts() ) {
			$section_query->the_post();
			$thumb_url = get_the_post_thumbnail_url( get_the_ID(), 'medium_large' );
			if ( ! $thumb_url ) {
				$thumb_url = $fallback_image;
			}
			$slides[] = array(
				'title'     => get_the_title(),
				'image_url' => $thumb_url,
				'excerpt'   => wp_trim_words( get_the_excerpt(), 18, '...' ),
				'date'      => function_exists( 'qomaram_format_jalali_date' ) ? qomaram_format_jalali_date( get_the_ID() ) : get_the_date(),
				'permalink' => get_permalink(),
				'cta'       => 'مطالعه مطلب',
			);
		}
		wp_reset_postdata();
	}
}

$swiper_id = 'qomaram-swiper-' . $instance_id;
$prev_id   = 'qomaram-prev-' . $instance_id;
$next_id   = 'qomaram-next-' . $instance_id;
?>
<section class="qomaram-section qomaram-martyrs" id="<?php echo esc_attr( $instance_id ); ?>" aria-label="<?php echo esc_attr( trim( $title_light . ' ' . $title_bold ) ); ?>">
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

	<div class="qomaram-martyrs__grid">
		<aside class="qomaram-martyrs__aside">
			<?php if ( '' !== trim( $poster ) ) : ?>
				<div class="qomaram-martyrs__poster">
					<img src="<?php echo esc_url( $poster ); ?>" alt="<?php echo esc_attr( $poster_badge ); ?>" loading="lazy" />
					<?php if ( '' !== trim( $poster_badge ) ) : ?>
						<span class="qomaram-martyrs__poster-badge"><?php echo esc_html( $poster_badge ); ?></span>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="qomaram-martyrs__text-box">
				<?php if ( '' !== trim( $text_title ) ) : ?>
					<h3 class="qomaram-martyrs__text-title"><?php echo esc_html( $text_title ); ?></h3>
				<?php endif; ?>
				<?php if ( '' !== trim( $text ) ) : ?>
					<p class="qomaram-martyrs__text"><?php echo wp_kses_post( $text ); ?></p>
				<?php endif; ?>
				<?php if ( '' !== trim( $more_label ) && '' !== trim( $more_url ) ) : ?>
					<a class="qomaram-martyrs__more-link" href="<?php echo esc_url( $more_url ); ?>">
						<?php echo esc_html( $more_label ); ?>
					</a>
				<?php endif; ?>
			</div>
		</aside>

		<div class="qomaram-martyrs__slider-col">
			<?php if ( ! empty( $slides ) ) : ?>
				<div
					id="<?php echo esc_attr( $swiper_id ); ?>"
					class="swiper swiper-container qomaram-martyrs-swiper"
					dir="rtl"
					data-prev="#<?php echo esc_attr( $prev_id ); ?>"
					data-next="#<?php echo esc_attr( $next_id ); ?>"
				>
					<div class="swiper-wrapper">
						<?php foreach ( $slides as $slide ) : ?>
							<article class="swiper-slide qomaram-post-card">
								<a class="qomaram-post-card__thumb" href="<?php echo esc_url( $slide['permalink'] ); ?>">
									<?php if ( ! empty( $slide['image_url'] ) ) : ?>
										<img src="<?php echo esc_url( $slide['image_url'] ); ?>" alt="<?php echo esc_attr( $slide['title'] ); ?>" loading="lazy" />
									<?php endif; ?>
								</a>
								<div class="qomaram-post-card__body">
									<h3 class="qomaram-post-card__title">
										<a href="<?php echo esc_url( $slide['permalink'] ); ?>"><?php echo esc_html( $slide['title'] ); ?></a>
									</h3>
									<?php if ( '' !== trim( $slide['excerpt'] ) ) : ?>
										<p class="qomaram-post-card__excerpt"><?php echo esc_html( $slide['excerpt'] ); ?></p>
									<?php endif; ?>
									<div class="qomaram-post-card__meta">
										<span class="qomaram-post-card__date"><?php echo esc_html( $slide['date'] ); ?></span>
										<a class="qomaram-post-card__readmore" href="<?php echo esc_url( $slide['permalink'] ); ?>"><?php echo esc_html( $slide['cta'] ); ?></a>
									</div>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
			<?php else : ?>
				<div class="qomaram-martyrs__empty">
					<div class="qomaram-martyrs__empty-icon" aria-hidden="true">❖</div>
					<h3 class="qomaram-martyrs__empty-title">مطالب بخش <?php echo esc_html( trim( $title_light . ' ' . $title_bold ) ); ?> در حال تکمیل است</h3>
					<p class="qomaram-martyrs__empty-desc">
						مطالبی که در دسته‌بندی «<?php echo esc_html( trim( $title_light . ' ' . $title_bold ) ); ?>» منتشر شوند، به‌صورت خودکار در این اسلایدر نمایش داده خواهند شد.
					</p>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
